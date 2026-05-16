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
            <Link :href="route('app.companies.create')" class="inline-flex items-center px-4 py-2 bg-primary text-white text-sm font-medium rounded-md hover:bg-orange-600 transition-colors">
                + New Company
            </Link>
        </div>

        <div class="bg-white shadow rounded-lg p-4 mb-6">
            <input v-model="search" type="text" placeholder="Search companies…" class="border border-gray-300 rounded-md px-3 py-2 text-sm w-full max-w-sm focus:ring-primary focus:border-primary" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div v-for="company in companies.data" :key="company.id" class="bg-white shadow rounded-lg p-5 hover:shadow-md transition-shadow">
                <div class="flex items-start justify-between mb-3">
                    <div class="h-10 w-10 rounded-lg bg-sidebar flex items-center justify-center text-white font-bold text-sm mr-3 flex-shrink-0">
                        {{ company.name.charAt(0) }}
                    </div>
                    <div class="flex gap-2">
                        <Link :href="route('app.companies.edit', company.id)" class="text-xs text-primary hover:underline">Edit</Link>
                        <button @click="destroy(company.id)" class="text-xs text-red-500 hover:underline">Delete</button>
                    </div>
                </div>
                <Link :href="route('app.companies.show', company.id)" class="block">
                    <h3 class="text-sm font-semibold text-gray-900 hover:text-primary transition-colors">{{ company.name }}</h3>
                    <p v-if="company.industry" class="text-xs text-gray-500 mt-1">{{ company.industry }}</p>
                    <p v-if="company.city || company.country" class="text-xs text-gray-400 mt-0.5">{{ [company.city, company.country].filter(Boolean).join(', ') }}</p>
                    <div class="mt-3 flex items-center gap-3 text-xs text-gray-500">
                        <span v-if="company.employee_count">👥 {{ company.employee_count.toLocaleString() }} emp</span>
                        <span v-if="company.annual_revenue">💰 ${{ parseFloat(company.annual_revenue).toLocaleString() }}</span>
                    </div>
                </Link>
            </div>

            <div v-if="companies.data.length === 0" class="col-span-full text-center text-gray-400 text-sm py-20 bg-white shadow rounded-lg">
                No companies found.
            </div>
        </div>

        <div class="mt-4 flex justify-center gap-2">
            <Link v-for="link in companies.links" :key="link.label" :href="link.url || '#'" v-html="link.label"
                :class="['px-3 py-1 text-sm border rounded', link.active ? 'bg-primary text-white border-primary' : 'border-gray-300 text-gray-600 hover:bg-gray-50', !link.url ? 'opacity-50 cursor-not-allowed' : '']"
            />
        </div>
    </AppLayout>
</template>
