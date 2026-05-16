<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { debounce } from 'lodash';

const props = defineProps({
    contacts: Object,
    filters: Object,
});

const search = ref(props.filters?.search ?? '');
const stage = ref(props.filters?.stage ?? '');

const lifecycleStages = ['subscriber','lead','mql','sql','opportunity','customer','evangelist'];

const stageBadgeColor = {
    subscriber: 'bg-gray-100 text-gray-700',
    lead: 'bg-blue-100 text-blue-700',
    mql: 'bg-yellow-100 text-yellow-700',
    sql: 'bg-orange-100 text-orange-700',
    opportunity: 'bg-purple-100 text-purple-700',
    customer: 'bg-green-100 text-green-700',
    evangelist: 'bg-pink-100 text-pink-700',
};

const doSearch = debounce(() => {
    router.get(route('app.contacts.index'), { search: search.value, stage: stage.value }, { preserveState: true, replace: true });
}, 400);

watch([search, stage], doSearch);

function destroy(id) {
    if (confirm('Delete contact?')) {
        router.delete(route('app.contacts.destroy', id));
    }
}
</script>

<template>
    <Head title="Contacts" />
    <AppLayout>
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Contacts</h1>
            <Link :href="route('app.contacts.create')" class="inline-flex items-center px-4 py-2 bg-primary text-white text-sm font-medium rounded-md hover:bg-orange-600 transition-colors">
                + New Contact
            </Link>
        </div>

        <!-- Filters -->
        <div class="bg-white shadow rounded-lg p-4 mb-6 flex flex-wrap gap-3">
            <input
                v-model="search"
                type="text"
                placeholder="Search name, email…"
                class="border border-gray-300 rounded-md px-3 py-2 text-sm flex-1 min-w-48 focus:ring-primary focus:border-primary"
            />
            <select v-model="stage" class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                <option value="">All Stages</option>
                <option v-for="s in lifecycleStages" :key="s" :value="s">{{ s }}</option>
            </select>
        </div>

        <!-- Table -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stage</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                        <th class="relative px-6 py-3"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="contact in contacts.data" :key="contact.id" class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <Link :href="route('app.contacts.show', contact.id)" class="flex items-center">
                                <div class="h-8 w-8 rounded-full bg-primary flex items-center justify-center text-white text-xs font-bold mr-3">
                                    {{ contact.first_name.charAt(0) }}{{ (contact.last_name || '').charAt(0) }}
                                </div>
                                <div class="text-sm font-medium text-gray-900">{{ contact.first_name }} {{ contact.last_name }}</div>
                            </Link>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ contact.email || '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ contact.company?.name || '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span :class="['inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium capitalize', stageBadgeColor[contact.lifecycle_stage] || 'bg-gray-100 text-gray-700']">
                                {{ contact.lifecycle_stage }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ new Date(contact.created_at).toLocaleDateString() }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                            <Link :href="route('app.contacts.edit', contact.id)" class="text-primary hover:text-orange-700">Edit</Link>
                            <button @click="destroy(contact.id)" class="text-red-500 hover:text-red-700">Delete</button>
                        </td>
                    </tr>
                    <tr v-if="contacts.data.length === 0">
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400 text-sm">No contacts found.</td>
                    </tr>
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                <div class="text-sm text-gray-700">
                    Showing {{ contacts.from }} to {{ contacts.to }} of {{ contacts.total }} results
                </div>
                <div class="flex gap-2">
                    <Link
                        v-for="link in contacts.links"
                        :key="link.label"
                        :href="link.url || '#'"
                        v-html="link.label"
                        :class="['px-3 py-1 text-sm border rounded', link.active ? 'bg-primary text-white border-primary' : 'border-gray-300 text-gray-600 hover:bg-gray-50', !link.url ? 'opacity-50 cursor-not-allowed' : '']"
                    />
                </div>
            </div>
        </div>
    </AppLayout>
</template>
