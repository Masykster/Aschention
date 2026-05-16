<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Badge from '@/Components/Badge.vue';
import AvatarInitials from '@/Components/AvatarInitials.vue';
import Pagination from '@/Components/Pagination.vue';
import EmptyState from '@/Components/EmptyState.vue';
import { UsersIcon } from '@heroicons/vue/24/outline';
import { debounce } from 'lodash';

const props = defineProps({
    contacts: Object,
    filters: Object,
    owners: { type: Array, default: () => [] },
});

const search = ref(props.filters?.search ?? '');
const stage = ref(props.filters?.stage ?? '');
const ownerId = ref(props.filters?.owner_id ?? '');

const lifecycleStages = ['subscriber','lead','mql','sql','opportunity','customer','evangelist'];

const doSearch = debounce(() => {
    router.get(route('app.contacts.index'), {
        search: search.value || undefined,
        stage: stage.value || undefined,
        owner_id: ownerId.value || undefined,
    }, { preserveState: true, replace: true });
}, 300);

watch([search, stage, ownerId], doSearch);

// Bulk selection
const selected = ref([]);
const toggleAll = (e) => {
    selected.value = e.target.checked ? props.contacts.data.map(c => c.id) : [];
};

function bulkDelete() {
    if (!confirm(`Delete ${selected.value.length} contacts?`)) return;
    router.delete(route('app.contacts.destroy', selected.value[0]), {
        data: { ids: selected.value },
        onSuccess: () => { selected.value = []; },
    });
}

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
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Contacts</h1>
                <p class="text-sm text-gray-500 mt-1">{{ contacts.total }} total contacts</p>
            </div>
            <Link :href="route('app.contacts.create')" class="inline-flex items-center px-4 py-2 bg-primary text-white text-sm font-medium rounded-md hover:bg-orange-600 transition-colors">
                + New Contact
            </Link>
        </div>

        <!-- Lifecycle Stage Tabs -->
        <div class="flex flex-wrap gap-2 mb-4">
            <button
                @click="stage = ''"
                :class="['px-3 py-1.5 text-xs rounded-full font-medium transition-colors', !stage ? 'bg-sidebar text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200']"
            >All</button>
            <button
                v-for="s in lifecycleStages" :key="s"
                @click="stage = s"
                :class="['px-3 py-1.5 text-xs rounded-full font-medium capitalize transition-colors', stage === s ? 'bg-sidebar text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200']"
            >{{ s }}</button>
        </div>

        <!-- Filters -->
        <div class="bg-white shadow rounded-lg p-4 mb-6 flex flex-wrap gap-3 items-center">
            <input
                v-model="search"
                type="text"
                placeholder="Search name, email…"
                class="border border-gray-300 rounded-md px-3 py-2 text-sm flex-1 min-w-48 focus:ring-primary focus:border-primary"
            />
            <select v-if="owners.length" v-model="ownerId" class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                <option value="">All Owners</option>
                <option v-for="o in owners" :key="o.id" :value="o.id">{{ o.name }}</option>
            </select>
            <button v-if="selected.length" @click="bulkDelete" class="ml-auto bg-red-500 text-white text-sm px-3 py-2 rounded-md hover:bg-red-600 transition-colors">
                Delete ({{ selected.length }})
            </button>
        </div>

        <!-- Table -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 w-10">
                            <input type="checkbox" @change="toggleAll" class="rounded border-gray-300 text-primary focus:ring-primary" />
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stage</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Owner</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                        <th class="relative px-6 py-3"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="contact in contacts.data" :key="contact.id" class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <input type="checkbox" :value="contact.id" v-model="selected" class="rounded border-gray-300 text-primary focus:ring-primary" />
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <Link :href="route('app.contacts.show', contact.id)" class="flex items-center">
                                <AvatarInitials :name="contact.first_name + ' ' + (contact.last_name || '')" size="sm" />
                                <div class="ml-3 text-sm font-medium text-gray-900">{{ contact.first_name }} {{ contact.last_name }}</div>
                            </Link>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ contact.email || '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <Link v-if="contact.company" :href="route('app.companies.show', contact.company.id)" class="text-primary hover:underline">{{ contact.company.name }}</Link>
                            <span v-else>—</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <Badge v-if="contact.lifecycle_stage" variant="lifecycle" :value="contact.lifecycle_stage" />
                            <span v-else class="text-sm text-gray-400">—</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ contact.owner?.name || '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ new Date(contact.created_at).toLocaleDateString() }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                            <Link :href="route('app.contacts.edit', contact.id)" class="text-primary hover:text-orange-700">Edit</Link>
                            <button @click="destroy(contact.id)" class="text-red-500 hover:text-red-700">Delete</button>
                        </td>
                    </tr>
                    <tr v-if="contacts.data.length === 0">
                        <td colspan="8" class="px-6 py-12">
                            <EmptyState :icon="UsersIcon" title="No contacts found" description="Try adjusting your search or filters." />
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                <div class="text-sm text-gray-700">
                    Showing {{ contacts.from || 0 }} to {{ contacts.to || 0 }} of {{ contacts.total }} results
                </div>
                <Pagination :links="contacts.links" />
            </div>
        </div>
    </AppLayout>
</template>
