<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    pipelines: Array,
    contacts: Array,
    companies: Array,
});

const form = useForm({
    name: '',
    amount: '',
    currency: 'USD',
    close_date: '',
    pipeline_id: props.pipelines[0]?.id ?? null,
    stage_id: props.pipelines[0]?.stages?.[0]?.id ?? null,
    contact_id: null,
    company_id: null,
    probability: 20,
});

const currentStages = () => {
    const pipeline = props.pipelines.find(p => p.id === form.pipeline_id);
    return pipeline?.stages || [];
};

function submit() {
    form.post(route('app.deals.store'));
}
</script>

<template>
    <Head title="New Deal" />
    <AppLayout>
        <div class="max-w-2xl mx-auto pb-10">
            <div class="flex items-center gap-2 text-sm font-medium mb-6">
                <Link :href="route('app.deals.index')" class="text-orange-600 hover:text-orange-700 transition-colors">Deals</Link>
                <span class="text-gray-400">/</span>
                <span class="text-gray-800">New Deal</span>
            </div>

            <div class="bg-white shadow-sm border border-gray-100 rounded-xl p-6 lg:p-8">
                <h1 class="text-xl font-bold text-gray-900 mb-6 pb-4 border-b border-gray-100">Create New Deal</h1>
                
                <form @submit.prevent="submit" class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Deal Name <span class="text-red-500">*</span></label>
                        <input v-model="form.name" required class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" placeholder="Enter deal name" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Amount ($)</label>
                            <input v-model="form.amount" type="number" step="0.01" placeholder="0.00" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" />
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Expected Close Date</label>
                            <input v-model="form.close_date" type="date" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 border-t border-gray-50 pt-4 mt-2">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Pipeline</label>
                            <select v-model="form.pipeline_id" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm bg-white">
                                <option v-for="p in pipelines" :key="p.id" :value="p.id">{{ p.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Stage</label>
                            <select v-model="form.stage_id" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm bg-white">
                                <option :value="null">None</option>
                                <option v-for="s in currentStages()" :key="s.id" :value="s.id">{{ s.name }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Related Contact</label>
                            <select v-model="form.contact_id" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm bg-white">
                                <option :value="null">None</option>
                                <option v-for="c in contacts" :key="c.id" :value="c.id">{{ c.first_name }} {{ c.last_name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Related Company</label>
                            <select v-model="form.company_id" class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm bg-white">
                                <option :value="null">None</option>
                                <option v-for="c in companies" :key="c.id" :value="c.id">{{ c.name }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-100 mt-2">
                        <div class="flex justify-between items-center mb-2">
                            <label class="block text-sm font-bold text-gray-700">Win Probability</label>
                            <span class="text-sm font-bold text-orange-600 bg-orange-100 px-2 py-0.5 rounded">{{ form.probability }}%</span>
                        </div>
                        <input v-model="form.probability" type="range" min="0" max="100" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-orange-600" />
                    </div>

                    <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                        <button type="submit" :disabled="form.processing" class="inline-flex justify-center items-center bg-orange-600 text-white px-6 py-2.5 rounded-lg text-sm font-bold shadow-sm hover:bg-orange-700 hover:shadow disabled:opacity-50 transition-all duration-200">
                            {{ form.processing ? 'Creating…' : 'Create Deal' }}
                        </button>
                        <Link :href="route('app.deals.index')" class="inline-flex justify-center items-center px-6 py-2.5 bg-white border border-gray-300 rounded-lg text-sm font-bold text-gray-700 shadow-sm hover:bg-gray-50 transition-all duration-200">
                            Cancel
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>