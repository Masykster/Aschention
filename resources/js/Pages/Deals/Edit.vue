<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({ deal: Object, pipelines: Array });

const form = useForm({
    name: props.deal.name,
    amount: props.deal.amount ?? '',
    currency: props.deal.currency ?? 'USD',
    close_date: props.deal.close_date ?? '',
    pipeline_id: props.deal.pipeline_id ?? null,
    stage_id: props.deal.stage_id ?? null,
    probability: props.deal.probability ?? 20,
    status: props.deal.status ?? 'open',
    lost_reason: props.deal.lost_reason ?? '',
});

const currentStages = () => {
    const pipeline = props.pipelines.find(p => p.id === form.pipeline_id);
    return pipeline?.stages || [];
};

function submit() {
    form.patch(route('app.deals.update', props.deal.id));
}
</script>

<template>
    <Head title="Edit Deal" />
    <AppLayout>
        <div class="max-w-2xl mx-auto">
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-4">
                <Link :href="route('app.deals.index')" class="hover:text-primary">Deals</Link>
                <span>/</span>
                <Link :href="route('app.deals.show', deal.id)" class="hover:text-primary">{{ deal.name }}</Link>
                <span>/</span>
                <span class="text-gray-800">Edit</span>
            </div>
            <div class="bg-white shadow rounded-lg p-6">
                <h1 class="text-xl font-semibold text-gray-900 mb-6">Edit Deal</h1>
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
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select v-model="form.status" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                            <option value="open">Open</option>
                            <option value="won">Won</option>
                            <option value="lost">Lost</option>
                        </select>
                    </div>
                    <div v-if="form.status === 'lost'">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Lost Reason</label>
                        <textarea v-model="form.lost_reason" rows="2" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                    </div>
                    <div class="flex gap-3 pt-2">
                        <button type="submit" :disabled="form.processing" class="bg-primary text-white px-6 py-2 rounded-md text-sm font-medium hover:bg-orange-600 disabled:opacity-50 transition-colors">
                            {{ form.processing ? 'Saving…' : 'Save Changes' }}
                        </button>
                        <Link :href="route('app.deals.show', deal.id)" class="px-6 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">Cancel</Link>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
