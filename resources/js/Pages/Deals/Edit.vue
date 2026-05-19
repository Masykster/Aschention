<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    deal: Object,
    pipelines: Array,
    contacts: Array,
    companies: Array,
});

const form = useForm({
    name: props.deal.name,
    amount: props.deal.amount || '',
    currency: props.deal.currency || 'USD',
    close_date: props.deal.close_date || '',
    pipeline_id: props.deal.pipeline_id,
    stage_id: props.deal.stage_id,
    contact_id: props.deal.contact_id,
    company_id: props.deal.company_id,
    probability: props.deal.probability || 0,
});

function submit() {
    form.put(route('app.deals.update', props.deal.id));
}
</script>

<template>
    <Head :title="`Edit ${deal.name}`" />
    <AppLayout>
        <div class="max-w-2xl mx-auto pb-10">
            <div class="flex items-center gap-2 text-sm font-medium mb-6">
                <Link :href="route('app.deals.index')" class="text-orange-600 hover:text-orange-700 transition-colors">Deals</Link>
                <span class="text-gray-400">/</span>
                <Link :href="route('app.deals.show', deal.id)" class="text-orange-600 hover:text-orange-700 transition-colors">{{ deal.name }}</Link>
                <span class="text-gray-400">/</span>
                <span class="text-gray-800">Edit</span>
            </div>

            <div class="bg-white shadow-sm border border-gray-100 rounded-xl p-6 lg:p-8">
                <h1 class="text-xl font-bold text-gray-900 mb-6 pb-4 border-b border-gray-100">Edit Deal Details</h1>
                
                <form @submit.prevent="submit" class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Deal Name <span class="text-red-500">*</span></label>
                        <input v-model="form.name" required class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Amount ($)</label>
                            <input v-model="form.amount" type="number" step="0.01" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" />
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Expected Close Date</label>
                            <input v-model="form.close_date" type="date" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Pipeline</label>
                            <select v-model="form.pipeline_id" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm bg-white">
                                <option v-for="p in pipelines" :key="p.id" :value="p.id">{{ p.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Stage</label>
                            <select v-model="form.stage_id" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm bg-white">
                                <template v-for="p in pipelines" :key="p.id">
                                    <option v-for="s in p.stages" :key="s.id" :value="s.id">{{ s.name }}</option>
                                </template>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Contact</label>
                            <select v-model="form.contact_id" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm bg-white">
                                <option :value="null">None</option>
                                <option v-for="c in contacts" :key="c.id" :value="c.id">{{ c.first_name }} {{ c.last_name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Company</label>
                            <select v-model="form.company_id" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm bg-white">
                                <option :value="null">None</option>
                                <option v-for="c in companies" :key="c.id" :value="c.id">{{ c.name }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                        <div class="flex justify-between items-center mb-2">
                            <label class="block text-sm font-bold text-gray-700">Win Probability</label>
                            <span class="text-sm font-bold text-orange-600 bg-orange-100 px-2 py-0.5 rounded">{{ form.probability }}%</span>
                        </div>
                        <input v-model="form.probability" type="range" min="0" max="100" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-orange-600" />
                    </div>

                    <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                        <button type="submit" :disabled="form.processing" class="inline-flex justify-center items-center bg-orange-600 text-white px-6 py-2.5 rounded-lg text-sm font-bold shadow-sm hover:bg-orange-700 hover:shadow disabled:opacity-50 transition-all duration-200">
                            {{ form.processing ? 'Saving…' : 'Save Changes' }}
                        </button>
                        <Link :href="route('app.deals.show', deal.id)" class="inline-flex justify-center items-center px-6 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-bold text-gray-700 shadow-sm hover:bg-gray-50 transition-all duration-200">
                            Cancel
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>