<script setup>
import { ref } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    deal: Object,
    pipelines: Array,
    contacts: Array,
    companies: Array,
    users: Array,
});

import Badge from '@/Components/Badge.vue';
import AvatarInitials from '@/Components/AvatarInitials.vue';
import CreateNoteModal from '@/Components/Notes/CreateNoteModal.vue';
import CreateTaskModal from '@/Components/Tasks/CreateTaskModal.vue';
import { PhoneIcon, EnvelopeIcon, CheckCircleIcon, DocumentTextIcon, CalendarIcon } from '@heroicons/vue/24/outline';

const activeTab = ref('activities');
const activityTypes = ['all', 'call', 'email', 'meeting'];

const activityIcons = {
    call: PhoneIcon,
    email: EnvelopeIcon,
    task: CheckCircleIcon,
    note: DocumentTextIcon,
    meeting: CalendarIcon,
};

const activityFilter = ref('all');
const showCreateNoteModal = ref(false);
const showCreateTaskModal = ref(false);

const filteredActivities = () => {
    let list = props.deal.activities || [];
    if (activeTab.value !== 'activities') return []; 
    if (activityFilter.value !== 'all') {
        list = list.filter(a => a.type === activityFilter.value);
    }
    return list;
};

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
                            <button v-for="type in ['call','email','meeting']" :key="type" type="button" @click="logForm.type = type"
                                :class="['px-3 py-1 text-xs rounded-full border font-medium capitalize transition-colors', logForm.type === type ? 'bg-primary text-white border-primary' : 'border-gray-300 text-gray-600 hover:border-primary']">
                                {{ type }}
                            </button>
                        </div>
                        <input v-model="logForm.subject" placeholder="Subject" class="w-full border border-gray-200 rounded px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                        <textarea v-model="logForm.body" placeholder="Notes…" rows="2" class="w-full border border-gray-200 rounded px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                        <div class="flex justify-end">
                            <button type="submit" :disabled="logForm.processing || !logForm.subject" class="bg-primary text-white text-sm px-4 py-2 rounded-md hover:bg-orange-600 disabled:opacity-50 transition-colors">Log</button>
                        </div>
                    </form>
                </div>

                <!-- Main Tab Strip -->
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="border-b border-gray-200">
                        <nav class="-mb-px flex space-x-8 px-4" aria-label="Tabs">
                            <button @click="activeTab = 'activities'" :class="[activeTab === 'activities' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300', 'whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm']">
                                Activity
                            </button>
                            <button @click="activeTab = 'notes'" :class="[activeTab === 'notes' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300', 'whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm']">
                                Notes
                            </button>
                            <button @click="activeTab = 'tasks'" :class="[activeTab === 'tasks' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300', 'whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm']">
                                Tasks
                            </button>
                        </nav>
                    </div>

                    <!-- Activities Tab Content -->
                    <div v-show="activeTab === 'activities'" class="p-4">
                        <div class="flex gap-2 mb-4 flex-wrap">
                            <button
                                v-for="filter in activityTypes"
                                :key="filter"
                                @click="activityFilter = filter"
                                :class="['px-3 py-1 text-xs rounded-full capitalize font-medium transition-colors', activityFilter === filter ? 'bg-sidebar text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200']"
                            >
                                {{ filter }}
                            </button>
                        </div>

                        <div class="relative">
                            <div v-if="filteredActivities().length === 0" class="text-center text-gray-400 text-sm py-8">No activities yet</div>
                            <div v-else class="space-y-4">
                                <div v-for="activity in filteredActivities()" :key="activity.id" class="flex gap-3 p-3 rounded-lg hover:bg-gray-50 transition-colors">
                                    <div class="flex-shrink-0 mt-0.5">
                                        <div class="h-8 w-8 rounded-full bg-gray-100 flex items-center justify-center">
                                            <component :is="activityIcons[activity.type] || DocumentTextIcon" class="h-4 w-4 text-gray-500" />
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-start justify-between">
                                            <div>
                                                <p class="text-sm font-medium text-gray-800">{{ activity.subject }}</p>
                                                <Badge variant="activity_type" :value="activity.type" class="mt-1" />
                                            </div>
                                            <div class="flex items-center gap-2 ml-2 flex-shrink-0">
                                                <span v-if="activity.completed_at" class="text-xs text-green-600 font-medium">✓ Done</span>
                                                <button v-else @click="completeActivity(activity.id)" class="text-xs text-primary hover:underline font-medium">Complete</button>
                                            </div>
                                        </div>
                                        <p v-if="activity.body" class="text-xs text-gray-500 mt-1 line-clamp-2">{{ activity.body }}</p>
                                        <p class="text-xs text-gray-400 mt-1">
                                            <span v-if="activity.owner">{{ activity.owner.name }} · </span>
                                            {{ new Date(activity.created_at).toLocaleString() }}
                                            <span v-if="activity.due_date" :class="{'text-red-500': new Date(activity.due_date) < new Date() && !activity.completed_at}">
                                                 · Due: {{ new Date(activity.due_date).toLocaleDateString() }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notes Tab Content -->
                    <div v-show="activeTab === 'notes'" class="p-4">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-sm font-medium text-gray-900">Notes</h3>
                            <button @click="showCreateNoteModal = true" class="text-xs text-primary hover:underline font-medium">+ Add Note</button>
                        </div>
                        <div v-if="!deal.notes || deal.notes.length === 0" class="text-center text-gray-400 text-sm py-8">
                            No notes yet. Create your first note.
                        </div>
                        <div v-else class="space-y-3">
                            <div v-for="note in deal.notes" :key="note.id" class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50 transition-colors group relative">
                                <h4 class="text-sm font-medium text-gray-900 pr-8">{{ note.title }}</h4>
                                <Link :href="route('app.notes.show', note.id)" class="absolute top-3 right-3 text-gray-400 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                </Link>
                                <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ note.content.replace(/<[^>]*>?/gm, '') || 'No content...' }}</p>
                                <div class="mt-2 flex items-center text-xs text-gray-400">
                                    <AvatarInitials v-if="note.owner" :name="note.owner.name" size="xs" class="mr-1.5" />
                                    {{ note.owner ? note.owner.name : 'Unknown' }} · {{ new Date(note.updated_at).toLocaleDateString() }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tasks Tab Content -->
                    <div v-show="activeTab === 'tasks'" class="p-4">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-sm font-medium text-gray-900">Tasks</h3>
                            <button @click="showCreateTaskModal = true" class="text-xs text-primary hover:underline font-medium">+ Add Task</button>
                        </div>
                        <div v-if="!deal.tasks || deal.tasks.length === 0" class="text-center text-gray-400 text-sm py-8">
                            No tasks yet. Create a new task.
                        </div>
                        <div v-else class="space-y-3">
                            <div v-for="task in deal.tasks" :key="task.id" class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50 transition-colors">
                                <div class="flex items-start justify-between">
                                    <div class="flex items-center space-x-2">
                                        <Badge variant="task_priority" :value="task.priority" />
                                        <Badge variant="task_status" :value="task.status" />
                                    </div>
                                    <span v-if="task.due_date" class="text-xs text-gray-500">Due: {{ new Date(task.due_date).toLocaleDateString() }}</span>
                                </div>
                                <h4 class="text-sm font-medium text-gray-900 mt-2">{{ task.title }}</h4>
                                <div class="mt-2 flex items-center text-xs text-gray-500">
                                    <span v-if="task.assigned_to">Assigned to: {{ task.assigned_to.name }}</span>
                                    <span v-else class="italic">Unassigned</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <CreateNoteModal 
            :show="showCreateNoteModal" 
            :dealId="deal.id" 
            @close="showCreateNoteModal = false" 
        />

        <CreateTaskModal 
            :show="showCreateTaskModal" 
            :users="users" 
            :dealId="deal.id" 
            @close="showCreateTaskModal = false" 
        />
    </AppLayout>
</template>
