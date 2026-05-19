<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    companies: Array,
});

const form = useForm({
    first_name: '',
    last_name: '',
    email: '',
    phone: '',
    mobile: '',
    job_title: '',
    company_id: null,
    lifecycle_stage: 'lead',
    source: '',
    country: '',
    city: '',
    address: '',
    website: '',
});

function submit() {
    form.post(route('app.contacts.store'));
}
</script>

<template>
    <Head title="New Contact" />
    <AppLayout>
        <div class="max-w-2xl mx-auto pb-10">
            <div class="flex items-center gap-2 text-sm font-medium mb-6">
                <Link :href="route('app.contacts.index')" class="text-orange-600 hover:text-orange-700 transition-colors">Contacts</Link>
                <span class="text-gray-400">/</span>
                <span class="text-gray-800">New Contact</span>
            </div>

            <div class="bg-white shadow-sm border border-gray-100 rounded-xl p-6 lg:p-8">
                <h1 class="text-xl font-bold text-gray-900 mb-6 pb-4 border-b border-gray-100">Create New Contact</h1>
                
                <form @submit.prevent="submit" class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">First Name <span class="text-red-500">*</span></label>
                            <input v-model="form.first_name" required class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" placeholder="John" />
                            <p v-if="form.errors.first_name" class="text-red-500 text-xs font-medium mt-1.5">{{ form.errors.first_name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Last Name</label>
                            <input v-model="form.last_name" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" placeholder="Doe" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Email</label>
                            <input v-model="form.email" type="email" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" placeholder="john@example.com" />
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Phone</label>
                            <input v-model="form.phone" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" placeholder="+1 234 567 890" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Job Title</label>
                            <input v-model="form.job_title" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" placeholder="e.g. Marketing Manager" />
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Company</label>
                            <select v-model="form.company_id" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm bg-white">
                                <option :value="null">None</option>
                                <option v-for="c in companies" :key="c.id" :value="c.id">{{ c.name }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Lifecycle Stage</label>
                            <select v-model="form.lifecycle_stage" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm bg-white capitalize">
                                <option v-for="s in ['subscriber','lead','mql','sql','opportunity','customer','evangelist']" :key="s" :value="s">{{ s }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Source</label>
                            <input v-model="form.source" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" placeholder="e.g. Organic, Referral" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Country</label>
                            <input v-model="form.country" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" placeholder="Country name" />
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">City</label>
                            <input v-model="form.city" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" placeholder="City name" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Address</label>
                        <textarea v-model="form.address" rows="3" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm resize-none" placeholder="Full address"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Website</label>
                        <input v-model="form.website" type="url" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" placeholder="https://example.com" />
                    </div>

                    <div class="flex items-center gap-3 pt-4 border-t border-gray-100 mt-6">
                        <button type="submit" :disabled="form.processing" class="inline-flex justify-center items-center bg-orange-600 text-white px-6 py-2.5 rounded-lg text-sm font-bold shadow-sm hover:bg-orange-700 hover:shadow disabled:opacity-50 transition-all duration-200">
                            {{ form.processing ? 'Creating…' : 'Create Contact' }}
                        </button>
                        <Link :href="route('app.contacts.index')" class="inline-flex justify-center items-center px-6 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-bold text-gray-700 shadow-sm hover:bg-gray-50 transition-all duration-200">
                            Cancel
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>