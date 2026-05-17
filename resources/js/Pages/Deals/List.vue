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

const statusBadge = { open: 'bg-blue-50 text-blue-700 ring-1 ring-blue-600/20', won: 'bg-green-50 text-green-700 ring-1 ring-green-600/20', lost: 'bg-red-50 text-red-700 ring-1 ring-red-600/20' };

function destroy(id) {
    if (confirm('Delete deal?')) router.delete(route('app.deals.destroy', id));
}
</script>

<template>
    <Head title="Deals" />
    <AppLayout>
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Deals</h1>
            <div class="flex gap-3">
                <Link :href="route('app.pipelines.board', 1)" class="inline-flex items-center px-4 py-2.5 bg-white border border-gray-200 shadow-sm text-sm font-semibold rounded-lg text-gray-700 hover:bg-gray-50 hover:border-gray-300 transition-all duration-200">
                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2" /></svg>
                    Board View
                </Link>
                <Link :href="route('app.deals.create')" class="inline-flex items-center px-4 py-2.5 bg-orange-600 text-white text-sm font-semibold rounded-lg shadow-sm hover:bg-orange-700 hover:shadow transition-all duration-200">
                    + New Deal
                </Link>
            </div>
        </div>

        <div class="bg-white shadow-sm border border-gray-100 rounded-xl p-5 mb-6 flex flex-wrap gap-4 items-center">
            <input v-model="search" type="text" placeholder="Search deals…" class="border-gray-300 rounded-lg px-4 py-2.5 text-sm flex-1 min-w-48 focus:ring-orange-500 focus:border-orange-500 transition-shadow" />
            <select v-model="status" class="border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-shadow">
                <option value="">All Status</option>
                <option value="open">Open</option>
                <option value="won">Won</option>
                <option value="lost">Lost</option>
            </select>
        </div>

        <div class="bg-white shadow-sm border border-gray-100 rounded-xl overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Deal Name</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Stage</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Close Date</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Probability</th>
                        <th class="relative px-6 py-4"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    <tr v-for="deal in deals.data" :key="deal.id" class="hover:bg-gray-50/80 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <Link :href="route('app.deals.show', deal.id)" class="text-sm font-semibold text-gray-900 hover:text-orange-600 transition-colors">{{ deal.name }}</Link>
                            <p v-if="deal.company" class="text-xs font-medium text-gray-500 mt-0.5 flex items-center gap-1">
                                <svg class="w-3 h-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                                {{ deal.company.name }}
                            </p>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-800">${{ parseFloat(deal.amount || 0).toLocaleString() }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-600">{{ deal.stage?.name || '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ deal.close_date ? new Date(deal.close_date).toLocaleDateString() : '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span :class="['px-2.5 py-1 rounded-md text-xs font-bold capitalize shadow-sm', statusBadge[deal.status] || 'bg-gray-100 text-gray-700 ring-1 ring-gray-200']">{{ deal.status }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-medium">{{ deal.probability != null ? deal.probability + '%' : '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                            <Link :href="route('app.deals.edit', deal.id)" class="text-gray-400 hover:text-orange-600 transition-colors">Edit</Link>
                            <button @click="destroy(deal.id)" class="text-gray-400 hover:text-red-600 transition-colors">Delete</button>
                        </td>
                    </tr>
                    <tr v-if="deals.data.length === 0">
                        <td colspan="7" class="px-6 py-16 text-center text-gray-400 text-sm">
                            <svg class="mx-auto h-12 w-12 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            No deals found. Try adjusting your filters.
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="bg-white px-6 py-4 flex items-center justify-between border-t border-gray-100">
                <div class="text-sm text-gray-500">
                    Showing <span class="font-medium text-gray-900">{{ deals.from || 0 }}</span> to <span class="font-medium text-gray-900">{{ deals.to || 0 }}</span> of <span class="font-medium text-gray-900">{{ deals.total }}</span>
                </div>
                <div class="flex gap-2">
                    <Link v-for="link in deals.links" :key="link.label" :href="link.url || '#'" v-html="link.label"
                        :class="['px-3 py-1.5 text-sm font-medium rounded-lg transition-all', link.active ? 'bg-orange-600 text-white shadow-sm' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 hover:border-gray-300', !link.url ? 'opacity-50 cursor-not-allowed bg-gray-50' : '']"
                    />
                </div>
            </div>
        </div>
    </AppLayout>
</template>