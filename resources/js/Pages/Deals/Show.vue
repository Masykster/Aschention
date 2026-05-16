<script setup>
import { ref } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    deal: Object,
    pipelines: Array,
    contacts: Array,
    companies: Array,
});

const activityIcon = { call: '📞', email: '✉️', task: '✅', note: '📝', meeting: '📅' };

const editForm = useForm({
    name: props.deal.name,
    amount: props.deal.amount,
    currency: props.deal.currency || 'USD',
    close_date: props.deal.close_date,
    pipeline_id: props.deal.pipeline_id,
    stage_id: props.deal.stage_id,
    contact_id: props.deal.contact_id,
    company_id: props.deal.company_id,
    probability: props.deal.probability,
    status: props.deal.status,
    lost_reason: props.deal.lost_reason,
});

const logForm = useForm({
    type: 'note',
    subject: '',
    body: '',
    due_date: '',
    deal_id: props.deal.id,
});

const currentStages = () => {
    const pipeline = props.pipelines.find(p => p.id === editForm.pipeline_id);
    return pipeline?.stages || [];
};

function save() {
    editForm.patch(route('app.deals.update', props.deal.id));
}

function markWon() {
    if (confirm('Mark this deal as Won?')) {
        router.patch(route('app.deals.update', props.deal.id), { ...editForm.data(), status: 'won' });
    }
}

function markLost() {
    const reason = prompt('Reason for losing? (optional)');
    router.patch(route('app.deals.update', props.deal.id), { ...editForm.data(), status: 'lost', lost_reason: reason });
}

function submitLog() {
    logForm.post(route('app.activities.store'), { onSuccess: () => logForm.reset('subject', 'body', 'due_date') });
}

function completeActivity(id) {
    router.patch(route('app.activities.complete', id));
}
</script>

<template>
    <Head :title="deal.name" />
    <AppLayout>
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-4">
            <Link :href="route('app.deals.index')" class="hover:text-primary">Deals</Link>
            <span>/</span>
            <span class="text-gray-800">{{ deal.name }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left: Deal Info -->
            <div class="lg:col-span-1">
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h1 class="text-xl font-semibold text-gray-900">{{ deal.name }}</h1>
                        <span :class="['px-2.5 py-0.5 rounded-full text-xs font-medium capitalize', deal.status === 'won' ? 'bg-green-100 text-green-700' : deal.status === 'lost' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700']">
                            {{ deal.status }}
                        </span>
                    </div>

                    <form @submit.prevent="save" class="space-y-3">
                        <div>
                            <label class="text-xs text-gray-500">Deal Name</label>
                            <input v-model="editForm.name" class="w-full border border-gray-200 rounded px-2 py-1 text-sm focus:ring-primary focus:border-primary" />
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="text-xs text-gray-500">Amount</label>
                                <input v-model="editForm.amount" type="number" step="0.01" class="w-full border border-gray-200 rounded px-2 py-1 text-sm focus:ring-primary focus:border-primary" />
                            </div>
                            <div>
                                <label class="text-xs text-gray-500">Currency</label>
                                <input v-model="editForm.currency" class="w-full border border-gray-200 rounded px-2 py-1 text-sm focus:ring-primary focus:border-primary" />
                            </div>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Close Date</label>
                            <input v-model="editForm.close_date" type="date" class="w-full border border-gray-200 rounded px-2 py-1 text-sm focus:ring-primary focus:border-primary" />
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Pipeline</label>
                            <select v-model="editForm.pipeline_id" class="w-full border border-gray-200 rounded px-2 py-1 text-sm focus:ring-primary focus:border-primary">
                                <option v-for="p in pipelines" :key="p.id" :value="p.id">{{ p.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Stage</label>
                            <select v-model="editForm.stage_id" class="w-full border border-gray-200 rounded px-2 py-1 text-sm focus:ring-primary focus:border-primary">
                                <option :value="null">None</option>
                                <option v-for="s in currentStages()" :key="s.id" :value="s.id">{{ s.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Probability (%)</label>
                            <input v-model="editForm.probability" type="number" min="0" max="100" class="w-full border border-gray-200 rounded px-2 py-1 text-sm focus:ring-primary focus:border-primary" />
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Contact</label>
                            <select v-model="editForm.contact_id" class="w-full border border-gray-200 rounded px-2 py-1 text-sm focus:ring-primary focus:border-primary">
                                <option :value="null">None</option>
                                <option v-for="c in contacts" :key="c.id" :value="c.id">{{ c.first_name }} {{ c.last_name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Company</label>
                            <select v-model="editForm.company_id" class="w-full border border-gray-200 rounded px-2 py-1 text-sm focus:ring-primary focus:border-primary">
                                <option :value="null">None</option>
                                <option v-for="c in companies" :key="c.id" :value="c.id">{{ c.name }}</option>
                            </select>
                        </div>
                        <button type="submit" :disabled="editForm.processing" class="w-full bg-primary text-white text-sm py-2 rounded-md hover:bg-orange-600 transition-colors">
                            Save Changes
                        </button>
                    </form>

                    <div v-if="deal.status === 'open'" class="mt-4 grid grid-cols-2 gap-2">
                        <button @click="markWon" class="w-full bg-green-500 text-white text-sm py-2 rounded-md hover:bg-green-600 transition-colors font-medium">✓ Mark Won</button>
                        <button @click="markLost" class="w-full bg-red-500 text-white text-sm py-2 rounded-md hover:bg-red-600 transition-colors font-medium">✗ Mark Lost</button>
                    </div>
                    <div v-if="deal.lost_reason" class="mt-2 p-2 bg-red-50 rounded text-xs text-red-600">
                        <strong>Lost reason:</strong> {{ deal.lost_reason }}
                    </div>
                </div>
            </div>

            <!-- Right: Activity Timeline -->
            <div class="lg:col-span-2 space-y-4">
                <div class="bg-white shadow rounded-lg p-4">
                    <h3 class="font-medium text-gray-800 mb-3">Log Activity</h3>
                    <form @submit.prevent="submitLog" class="space-y-3">
                        <div class="flex gap-2 flex-wrap">
                            <button v-for="type in ['call','email','task','note','meeting']" :key="type" type="button" @click="logForm.type = type"
                                :class="['px-3 py-1 text-xs rounded-full border font-medium capitalize transition-colors', logForm.type === type ? 'bg-primary text-white border-primary' : 'border-gray-300 text-gray-600 hover:border-primary']">
                                {{ activityIcon[type] }} {{ type }}
                            </button>
                        </div>
                        <input v-model="logForm.subject" placeholder="Subject" class="w-full border border-gray-200 rounded px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                        <textarea v-model="logForm.body" placeholder="Notes…" rows="2" class="w-full border border-gray-200 rounded px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                        <div class="flex justify-end">
                            <button type="submit" :disabled="logForm.processing || !logForm.subject" class="bg-primary text-white text-sm px-4 py-2 rounded-md hover:bg-orange-600 disabled:opacity-50 transition-colors">Log</button>
                        </div>
                    </form>
                </div>

                <div class="bg-white shadow rounded-lg p-4">
                    <h3 class="font-medium text-gray-800 mb-4">Activity Timeline</h3>
                    <div v-if="deal.activities.length === 0" class="text-center text-gray-400 text-sm py-6">No activities yet</div>
                    <div class="space-y-4">
                        <div v-for="activity in deal.activities" :key="activity.id" class="flex gap-3">
                            <span class="text-lg flex-shrink-0 mt-1">{{ activityIcon[activity.type] }}</span>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between">
                                    <p class="text-sm font-medium text-gray-800">{{ activity.subject }}</p>
                                    <div class="ml-2 flex-shrink-0">
                                        <span v-if="activity.completed_at" class="text-xs text-green-500">✓ Done</span>
                                        <button v-else @click="completeActivity(activity.id)" class="text-xs text-primary hover:underline">Complete</button>
                                    </div>
                                </div>
                                <p v-if="activity.body" class="text-xs text-gray-500 mt-1">{{ activity.body }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ activity.owner?.name }} · {{ new Date(activity.created_at).toLocaleString() }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
