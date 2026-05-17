<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { debounce } from 'lodash';

const props = defineProps({ companies: Object, filters: Object });
const search = ref(props.filters?.search ?? '');

const doSearch = debounce(() => {
    router.get(route('app.companies.index'), { search: search.value }, { preserveState: true, replace: true });
}, 400);

watch(search, doSearch);

function destroy(id) {
    if (confirm('Delete company?')) router.delete(route('app.companies.destroy', id));
}
</script>

<template>
    <Head title="Companies" />
    <AppLayout>
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Companies</h1>
            <Link :href="route('app.companies.create')" class="inline-flex items-center px-4 py-2.5 bg-orange-600 text-white text-sm font-semibold rounded-lg shadow-sm hover:bg-orange-700 hover:shadow transition-all duration-200">
                + New Company
            </Link>
        </div>

        <div class="bg-white shadow-sm border border-gray-100 rounded-xl p-5 mb-6">
            <input v-model="search" type="text" placeholder="Search companies…" class="border-gray-300 rounded-lg px-4 py-2.5 text-sm w-full max-w-md focus:ring-orange-500 focus:border-orange-500 transition-shadow" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <div v-for="company in companies.data" :key="company.id" class="bg-white shadow-sm border border-gray-100 rounded-xl p-6 hover:shadow-md transition-shadow duration-300">
                <div class="flex items-start justify-between mb-4">
                    <div class="h-12 w-12 rounded-xl bg-gray-900 flex items-center justify-center text-white font-bold text-lg mr-3 flex-shrink-0 shadow-sm border border-gray-800">
                        {{ company.name.charAt(0).toUpperCase() }}
                    </div>
                    <div class="flex gap-3">
                        <Link :href="route('app.companies.edit', company.id)" class="text-sm font-medium text-orange-600 hover:text-orange-700 transition-colors">Edit</Link>
                        <button @click="destroy(company.id)" class="text-sm font-medium text-red-500 hover:text-red-700 transition-colors">Delete</button>
                    </div>
                </div>
                <Link :href="route('app.companies.show', company.id)" class="block group">
                    <h3 class="text-base font-semibold text-gray-900 group-hover:text-orange-600 transition-colors">{{ company.name }}</h3>
                    <p v-if="company.industry" class="text-sm text-gray-500 mt-1">{{ company.industry }}</p>
                    <p v-if="company.city || company.country" class="text-sm text-gray-400 mt-0.5">{{ [company.city, company.country].filter(Boolean).join(', ') }}</p>
                    <div class="mt-4 pt-4 border-t border-gray-50 flex items-center gap-4 text-sm text-gray-600 font-medium">
                        <span v-if="company.employee_count" class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                            {{ company.employee_count.toLocaleString() }}
                        </span>
                        <span v-if="company.annual_revenue" class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            ${{ parseFloat(company.annual_revenue).toLocaleString() }}
                        </span>
                    </div>
                </Link>
            </div>

            <div v-if="companies.data.length === 0" class="col-span-full text-center py-20 bg-white shadow-sm border border-gray-100 rounded-xl">
                <svg class="mx-auto h-12 w-12 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                <h3 class="text-sm font-medium text-gray-900">No companies found</h3>
                <p class="mt-1 text-sm text-gray-500">Try adjusting your search criteria or add a new one.</p>
            </div>
        </div>

        <div v-if="companies.links && companies.links.length > 3" class="mt-8 flex justify-center gap-2">
            <Link v-for="link in companies.links" :key="link.label" :href="link.url || '#'" v-html="link.label"
                :class="['px-4 py-2 text-sm font-medium rounded-lg transition-colors', link.active ? 'bg-orange-600 text-white shadow-sm' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50', !link.url ? 'opacity-50 cursor-not-allowed bg-gray-50' : '']"
            />
        </div>
    </AppLayout>
</template>