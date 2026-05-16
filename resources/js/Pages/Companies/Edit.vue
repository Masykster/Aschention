<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({ company: Object });

const form = useForm({
    name: props.company.name,
    domain: props.company.domain ?? '',
    industry: props.company.industry ?? '',
    phone: props.company.phone ?? '',
    country: props.company.country ?? '',
    city: props.company.city ?? '',
    employee_count: props.company.employee_count ?? '',
    annual_revenue: props.company.annual_revenue ?? '',
    description: props.company.description ?? '',
});

function submit() {
    form.patch(route('app.companies.update', props.company.id));
}
</script>

<template>
    <Head title="Edit Company" />
    <AppLayout>
        <div class="max-w-2xl mx-auto">
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-4">
                <Link :href="route('app.companies.index')" class="hover:text-primary">Companies</Link>
                <span>/</span>
                <Link :href="route('app.companies.show', company.id)" class="hover:text-primary">{{ company.name }}</Link>
                <span>/</span>
                <span class="text-gray-800">Edit</span>
            </div>
            <div class="bg-white shadow rounded-lg p-6">
                <h1 class="text-xl font-semibold text-gray-900 mb-6">Edit Company</h1>
                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Company Name *</label>
                        <input v-model="form.name" required class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Domain</label>
                            <input v-model="form.domain" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Industry</label>
                            <input v-model="form.industry" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Employees</label>
                            <input v-model="form.employee_count" type="number" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Annual Revenue</label>
                            <input v-model="form.annual_revenue" type="number" step="0.01" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea v-model="form.description" rows="3" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                    </div>
                    <div class="flex gap-3 pt-2">
                        <button type="submit" :disabled="form.processing" class="bg-primary text-white px-6 py-2 rounded-md text-sm font-medium hover:bg-orange-600 disabled:opacity-50 transition-colors">
                            {{ form.processing ? 'Saving…' : 'Save Changes' }}
                        </button>
                        <Link :href="route('app.companies.show', company.id)" class="px-6 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">Cancel</Link>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
