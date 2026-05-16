<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({ company: Object });
</script>

<template>
    <Head :title="company.name" />
    <AppLayout>
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-4">
            <Link :href="route('app.companies.index')" class="hover:text-primary">Companies</Link>
            <span>/</span>
            <span class="text-gray-800">{{ company.name }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Company Info -->
            <div class="lg:col-span-1 space-y-4">
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="h-12 w-12 rounded-lg bg-sidebar flex items-center justify-center text-white font-bold text-lg">
                                {{ company.name.charAt(0) }}
                            </div>
                            <div>
                                <h1 class="text-xl font-semibold text-gray-900">{{ company.name }}</h1>
                                <p v-if="company.domain" class="text-sm text-gray-500">{{ company.domain }}</p>
                            </div>
                        </div>
                        <Link :href="route('app.companies.edit', company.id)" class="text-sm text-primary hover:underline">Edit</Link>
                    </div>

                    <dl class="space-y-2 text-sm">
                        <div v-if="company.industry">
                            <dt class="text-xs text-gray-400">Industry</dt>
                            <dd class="text-gray-800">{{ company.industry }}</dd>
                        </div>
                        <div v-if="company.phone">
                            <dt class="text-xs text-gray-400">Phone</dt>
                            <dd class="text-gray-800">{{ company.phone }}</dd>
                        </div>
                        <div v-if="company.city || company.country">
                            <dt class="text-xs text-gray-400">Location</dt>
                            <dd class="text-gray-800">{{ [company.city, company.country].filter(Boolean).join(', ') }}</dd>
                        </div>
                        <div v-if="company.employee_count">
                            <dt class="text-xs text-gray-400">Employees</dt>
                            <dd class="text-gray-800">{{ company.employee_count.toLocaleString() }}</dd>
                        </div>
                        <div v-if="company.annual_revenue">
                            <dt class="text-xs text-gray-400">Annual Revenue</dt>
                            <dd class="text-gray-800">${{ parseFloat(company.annual_revenue).toLocaleString() }}</dd>
                        </div>
                        <div v-if="company.description">
                            <dt class="text-xs text-gray-400">Description</dt>
                            <dd class="text-gray-800">{{ company.description }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Contacts + Deals -->
            <div class="lg:col-span-2 space-y-4">
                <div class="bg-white shadow rounded-lg p-4">
                    <h3 class="font-medium text-gray-800 mb-3">Contacts ({{ company.contacts.length }})</h3>
                    <div v-if="company.contacts.length === 0" class="text-sm text-gray-400">No contacts</div>
                    <div class="space-y-2">
                        <Link v-for="contact in company.contacts" :key="contact.id" :href="route('app.contacts.show', contact.id)" class="flex items-center gap-3 p-2 hover:bg-gray-50 rounded transition-colors">
                            <div class="h-8 w-8 rounded-full bg-primary flex items-center justify-center text-white text-xs font-bold">{{ contact.first_name.charAt(0) }}</div>
                            <div>
                                <p class="text-sm font-medium text-gray-800">{{ contact.first_name }} {{ contact.last_name }}</p>
                                <p class="text-xs text-gray-500">{{ contact.email || contact.job_title }}</p>
                            </div>
                        </Link>
                    </div>
                </div>

                <div class="bg-white shadow rounded-lg p-4">
                    <h3 class="font-medium text-gray-800 mb-3">Deals ({{ company.deals.length }})</h3>
                    <div v-if="company.deals.length === 0" class="text-sm text-gray-400">No deals</div>
                    <div class="space-y-2">
                        <Link v-for="deal in company.deals" :key="deal.id" :href="route('app.deals.show', deal.id)" class="flex items-center justify-between p-2 hover:bg-gray-50 rounded transition-colors">
                            <p class="text-sm font-medium text-gray-800 hover:text-primary">{{ deal.name }}</p>
                            <div class="flex items-center gap-3">
                                <span class="text-xs text-gray-500">{{ deal.stage?.name }}</span>
                                <span class="text-sm font-semibold text-gray-800">${{ parseFloat(deal.amount || 0).toLocaleString() }}</span>
                            </div>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
