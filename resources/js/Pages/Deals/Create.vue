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
        <div class="max-w-2xl mx-auto">
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-4">
                <Link :href="route('app.deals.index')" class="hover:text-primary">Deals</Link>
                <span>/</span>
                <span class="text-gray-800">New Deal</span>
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <h1 class="text-xl font-semibold text-gray-900 mb-6">New Deal</h1>
                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deal Name *</label>
                        <input v-model="form.name" required class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Amount</label>
                            <input v-model="form.amount" type="number" step="0.01" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Close Date</label>
                            <input v-model="form.close_date" type="date" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pipeline</label>
                            <select v-model="form.pipeline_id" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                                <option v-for="p in pipelines" :key="p.id" :value="p.id">{{ p.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Stage</label>
                            <select v-model="form.stage_id" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                                <option :value="null">None</option>
                                <option v-for="s in currentStages()" :key="s.id" :value="s.id">{{ s.name }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Contact</label>
                            <select v-model="form.contact_id" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                                <option :value="null">None</option>
                                <option v-for="c in contacts" :key="c.id" :value="c.id">{{ c.first_name }} {{ c.last_name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Company</label>
                            <select v-model="form.company_id" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                                <option :value="null">None</option>
                                <option v-for="c in companies" :key="c.id" :value="c.id">{{ c.name }}</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Probability (%)</label>
                        <input v-model="form.probability" type="range" min="0" max="100" class="w-full" />
                        <span class="text-sm text-gray-500">{{ form.probability }}%</span>
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="submit" :disabled="form.processing" class="bg-primary text-white px-6 py-2 rounded-md text-sm font-medium hover:bg-orange-600 disabled:opacity-50 transition-colors">
                            {{ form.processing ? 'Creating…' : 'Create Deal' }}
                        </button>
                        <Link :href="route('app.deals.index')" class="px-6 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">Cancel</Link>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
