<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    company: Object,
});

const form = useForm({
    name: props.company.name,
    domain: props.company.domain || '',
    industry: props.company.industry || '',
    phone: props.company.phone || '',
    country: props.company.country || '',
    city: props.company.city || '',
    employee_count: props.company.employee_count || '',
    annual_revenue: props.company.annual_revenue || '',
    description: props.company.description || '',
});

function submit() {
    form.put(route('app.companies.update', props.company.id));
}
</script>

<template>
    <Head :title="`Edit ${company.name}`" />
    <AppLayout>
        <div class="max-w-2xl mx-auto pb-10">
            <div class="flex items-center gap-2 text-sm font-medium mb-6">
                <Link :href="route('app.companies.index')" class="text-orange-600 hover:text-orange-700 transition-colors">Companies</Link>
                <span class="text-gray-400">/</span>
                <Link :href="route('app.companies.show', company.id)" class="text-orange-600 hover:text-orange-700 transition-colors">{{ company.name }}</Link>
                <span class="text-gray-400">/</span>
                <span class="text-gray-800">Edit</span>
            </div>

            <div class="bg-white shadow-sm border border-gray-100 rounded-xl p-6 lg:p-8">
                <h1 class="text-xl font-bold text-gray-900 mb-6 pb-4 border-b border-gray-100">Edit Company Information</h1>
                
                <form @submit.prevent="submit" class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Company Name <span class="text-red-500">*</span></label>
                        <input v-model="form.name" required class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" placeholder="Enter company name" />
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Domain</label>
                            <input v-model="form.domain" placeholder="example.com" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" />
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Industry</label>
                            <input v-model="form.industry" placeholder="e.g. Technology, Retail" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" />
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Phone</label>
                            <input v-model="form.phone" placeholder="+1 234 567 8900" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" />
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Country</label>
                            <input v-model="form.country" placeholder="Country name" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" />
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Employees</label>
                            <input v-model="form.employee_count" type="number" placeholder="Number of employees" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" />
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Annual Revenue ($)</label>
                            <input v-model="form.annual_revenue" type="number" step="0.01" placeholder="0.00" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" />
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Description</label>
                        <textarea v-model="form.description" rows="4" placeholder="Brief description of the company..." class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm resize-none"></textarea>
                    </div>
                    
                    <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                        <button type="submit" :disabled="form.processing" class="inline-flex justify-center items-center bg-orange-600 text-white px-6 py-2.5 rounded-lg text-sm font-bold shadow-sm hover:bg-orange-700 hover:shadow disabled:opacity-50 transition-all duration-200">
                            {{ form.processing ? 'Saving…' : 'Save Changes' }}
                        </button>
                        <Link :href="route('app.companies.show', company.id)" class="inline-flex justify-center items-center px-6 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-bold text-gray-700 shadow-sm hover:bg-gray-50 transition-all duration-200">
                            Cancel
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>