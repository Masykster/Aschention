<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { debounce } from 'lodash';

const props = defineProps({
    deals: Object,
    filters: Object,
});

const search = ref(props.filters?.search ?? '');
const status = ref(props.filters?.status ?? '');

const doSearch = debounce(() => {
    router.get(route('app.deals.index'), { search: search.value, status: status.value }, { preserveState: true, replace: true });
}, 400);

watch([search, status], doSearch);

const statusBadge = { open: 'bg-blue-100 text-blue-700', won: 'bg-green-100 text-green-700', lost: 'bg-red-100 text-red-700' };

function destroy(id) {
    if (confirm('Delete deal?')) router.delete(route('app.deals.destroy', id));
}
</script>

<template>
    <Head title="Deals" />
    <AppLayout>
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Deals</h1>
            <div class="flex gap-2">
                <Link :href="pipeline => route('app.pipelines.board', 1)" class="px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                    Board View
                </Link>
                <Link :href="route('app.deals.create')" class="inline-flex items-center px-4 py-2 bg-primary text-white text-sm font-medium rounded-md hover:bg-orange-600 transition-colors">
                    + New Deal
                </Link>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white shadow rounded-lg p-4 mb-6 flex flex-wrap gap-3">
            <input v-model="search" type="text" placeholder="Search deals…" class="border border-gray-300 rounded-md px-3 py-2 text-sm flex-1 min-w-48 focus:ring-primary focus:border-primary" />
            <select v-model="status" class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                <option value="">All Status</option>
                <option value="open">Open</option>
                <option value="won">Won</option>
                <option value="lost">Lost</option>
            </select>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deal Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stage</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Close Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Probability</th>
                        <th class="relative px-6 py-3"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="deal in deals.data" :key="deal.id" class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <Link :href="route('app.deals.show', deal.id)" class="text-sm font-medium text-gray-900 hover:text-primary">{{ deal.name }}</Link>
                            <p v-if="deal.company" class="text-xs text-gray-400">{{ deal.company.name }}</p>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-800">${{ parseFloat(deal.amount || 0).toLocaleString() }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ deal.stage?.name || '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ deal.close_date ? new Date(deal.close_date).toLocaleDateString() : '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span :class="['px-2.5 py-0.5 rounded-full text-xs font-medium capitalize', statusBadge[deal.status] || 'bg-gray-100 text-gray-700']">{{ deal.status }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ deal.probability != null ? deal.probability + '%' : '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                            <Link :href="route('app.deals.edit', deal.id)" class="text-primary hover:text-orange-700">Edit</Link>
                            <button @click="destroy(deal.id)" class="text-red-500 hover:text-red-700">Delete</button>
                        </td>
                    </tr>
                    <tr v-if="deals.data.length === 0">
                        <td colspan="7" class="px-6 py-12 text-center text-gray-400 text-sm">No deals found.</td>
                    </tr>
                </tbody>
            </table>

            <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                <div class="text-sm text-gray-700">Showing {{ deals.from }} to {{ deals.to }} of {{ deals.total }}</div>
                <div class="flex gap-2">
                    <Link v-for="link in deals.links" :key="link.label" :href="link.url || '#'" v-html="link.label"
                        :class="['px-3 py-1 text-sm border rounded', link.active ? 'bg-primary text-white border-primary' : 'border-gray-300 text-gray-600 hover:bg-gray-50', !link.url ? 'opacity-50 cursor-not-allowed' : '']"
                    />
                </div>
            </div>
        </div>
    </AppLayout>
</template>
