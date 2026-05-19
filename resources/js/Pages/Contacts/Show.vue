<script setup>
import { ref } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Badge from '@/Components/Badge.vue';
import AvatarInitials from '@/Components/AvatarInitials.vue';
import {
  PhoneIcon, EnvelopeIcon, CheckCircleIcon, DocumentTextIcon, CalendarIcon
} from '@heroicons/vue/24/outline';

const props = defineProps({
    contact: Object,
    companies: Array,
    users: Array,
});

const activeTab = ref('activities');
const activityTypes = ['all', 'call', 'email', 'meeting'];

const activityIcons = {
    call: PhoneIcon,
    email: EnvelopeIcon,
    task: CheckCircleIcon,
    note: DocumentTextIcon,
    meeting: CalendarIcon,
};

const filteredActivities = () => {
    let list = props.contact.activities || [];
    if (activeTab.value !== 'activities') return []; // We have separate tabs for notes/tasks now
    if (activityFilter.value !== 'all') {
        list = list.filter(a => a.type === activityFilter.value);
    }
    return list;
};

const activityFilter = ref('all');
const showCreateNoteModal = ref(false);
const showCreateTaskModal = ref(false);

import CreateNoteModal from '@/Components/Notes/CreateNoteModal.vue';
import CreateTaskModal from '@/Components/Tasks/CreateTaskModal.vue';
import { useTimeAgo } from '@vueuse/core';

const logForm = useForm({
    type: 'note',
    subject: '',
    body: '',
    due_date: '',
    contact_id: props.contact.id,
});

function submitLog() {
    logForm.post(route('app.activities.store'), { onSuccess: () => logForm.reset('subject', 'body', 'due_date') });
}

function completeActivity(id) {
    router.patch(route('app.activities.complete', id), {}, { preserveScroll: true });
}

const editForm = useForm({
    first_name: props.contact.first_name,
    last_name: props.contact.last_name,
    email: props.contact.email,
    phone: props.contact.phone,
    mobile: props.contact.mobile,
    job_title: props.contact.job_title,
    company_id: props.contact.company_id,
    lifecycle_stage: props.contact.lifecycle_stage,
    source: props.contact.source,
    website: props.contact.website,
    country: props.contact.country,
    city: props.contact.city,
    address: props.contact.address,
});

function saveContact() {
    editForm.patch(route('app.contacts.update', props.contact.id));
}
</script>

<template>
    <Head :title="`${contact.first_name} ${contact.last_name}`" />
    <AppLayout>
        <!-- Breadcrumb -->
        <div class="flex items-center text-sm text-gray-500 mb-4 gap-2">
            <Link :href="route('app.contacts.index')" class="hover:text-primary">Contacts</Link>
            <span>/</span>
            <span class="text-gray-800">{{ contact.first_name }} {{ contact.last_name }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left: Contact Info -->
            <div class="lg:col-span-1 space-y-4">
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="flex items-center mb-4">
                        <AvatarInitials :name="contact.first_name + ' ' + (contact.last_name || '')" size="lg" />
                        <div class="ml-4">
                            <h1 class="text-xl font-semibold text-gray-900">{{ contact.first_name }} {{ contact.last_name }}</h1>
                            <p class="text-gray-500 text-sm">{{ contact.job_title || 'No title' }}</p>
                            <Badge v-if="contact.lifecycle_stage" variant="lifecycle" :value="contact.lifecycle_stage" class="mt-1" />
                        </div>
                    </div>

                    <form @submit.prevent="saveContact" class="space-y-3">
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="text-xs text-gray-500">First Name</label>
                                <input v-model="editForm.first_name" class="w-full border border-gray-200 rounded px-2 py-1 text-sm focus:ring-primary focus:border-primary" />
                                <p v-if="editForm.errors.first_name" class="text-red-500 text-xs mt-1">{{ editForm.errors.first_name }}</p>
                            </div>
                            <div>
                                <label class="text-xs text-gray-500">Last Name</label>
                                <input v-model="editForm.last_name" class="w-full border border-gray-200 rounded px-2 py-1 text-sm focus:ring-primary focus:border-primary" />
                            </div>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Email</label>
                            <input v-model="editForm.email" type="email" class="w-full border border-gray-200 rounded px-2 py-1 text-sm focus:ring-primary focus:border-primary" />
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="text-xs text-gray-500">Phone</label>
                                <input v-model="editForm.phone" class="w-full border border-gray-200 rounded px-2 py-1 text-sm focus:ring-primary focus:border-primary" />
                            </div>
                            <div>
                                <label class="text-xs text-gray-500">Mobile</label>
                                <input v-model="editForm.mobile" class="w-full border border-gray-200 rounded px-2 py-1 text-sm focus:ring-primary focus:border-primary" />
                            </div>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Lifecycle Stage</label>
                            <select v-model="editForm.lifecycle_stage" class="w-full border border-gray-200 rounded px-2 py-1 text-sm focus:ring-primary focus:border-primary">
                                <option :value="null">None</option>
                                <option v-for="s in ['subscriber','lead','mql','sql','opportunity','customer','evangelist']" :key="s" :value="s" class="capitalize">{{ s }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Company</label>
                            <select v-model="editForm.company_id" class="w-full border border-gray-200 rounded px-2 py-1 text-sm focus:ring-primary focus:border-primary">
                                <option :value="null">None</option>
                                <option v-for="c in companies" :key="c.id" :value="c.id">{{ c.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Source</label>
                            <input v-model="editForm.source" class="w-full border border-gray-200 rounded px-2 py-1 text-sm focus:ring-primary focus:border-primary" />
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Website</label>
                            <input v-model="editForm.website" class="w-full border border-gray-200 rounded px-2 py-1 text-sm focus:ring-primary focus:border-primary" />
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="text-xs text-gray-500">Country</label>
                                <input v-model="editForm.country" class="w-full border border-gray-200 rounded px-2 py-1 text-sm focus:ring-primary focus:border-primary" />
                            </div>
                            <div>
                                <label class="text-xs text-gray-500">City</label>
                                <input v-model="editForm.city" class="w-full border border-gray-200 rounded px-2 py-1 text-sm focus:ring-primary focus:border-primary" />
                            </div>
                        </div>
                        <button type="submit" :disabled="editForm.processing" class="w-full mt-2 bg-primary text-white text-sm py-2 rounded-md hover:bg-orange-600 transition-colors disabled:opacity-50">
                            {{ editForm.processing ? 'Saving…' : 'Save Changes' }}
                        </button>
                    </form>
                </div>

                <!-- Owner -->
                <div v-if="contact.owner" class="bg-white shadow rounded-lg p-4">
                    <h3 class="text-xs font-medium text-gray-500 uppercase mb-2">Owner</h3>
                    <div class="flex items-center gap-2">
                        <AvatarInitials :name="contact.owner.name" size="xs" />
                        <span class="text-sm text-gray-800">{{ contact.owner.name }}</span>
                    </div>
                </div>

                <!-- Associated Deals -->
                <div class="bg-white shadow rounded-lg p-4">
                    <h3 class="font-medium text-gray-800 mb-3">Deals</h3>
                    <div v-if="!contact.deals || contact.deals.length === 0" class="text-sm text-gray-400">No deals</div>
                    <div v-for="deal in contact.deals" :key="deal.id" class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                        <div>
                            <Link :href="route('app.deals.show', deal.id)" class="text-sm text-primary hover:underline">{{ deal.name }}</Link>
                            <p v-if="deal.stage" class="text-xs text-gray-400">{{ deal.stage.name }}</p>
                        </div>
                        <span class="text-xs font-medium text-gray-700">${{ parseFloat(deal.amount || 0).toLocaleString() }}</span>
                    </div>
                </div>
            </div>

            <!-- Right: Activity Timeline -->
            <div class="lg:col-span-2 space-y-4">
                <!-- Log Activity -->
                <div class="bg-white shadow rounded-lg p-4">
                    <h3 class="font-medium text-gray-800 mb-3">Log Activity</h3>
                    <form @submit.prevent="submitLog" class="space-y-3">
                        <div class="flex gap-2 flex-wrap">
                            <button
                                v-for="type in ['call','email','meeting']"
                                :key="type"
                                type="button"
                                @click="logForm.type = type"
                                :class="['px-3 py-1 text-xs rounded-full border font-medium capitalize transition-colors', logForm.type === type ? 'bg-primary text-white border-primary' : 'border-gray-300 text-gray-600 hover:border-primary']"
                            >
                                {{ type }}
                            </button>
                        </div>
                        <input v-model="logForm.subject" placeholder="Subject" class="w-full border border-gray-200 rounded px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                        <textarea v-model="logForm.body" placeholder="Notes…" rows="2" class="w-full border border-gray-200 rounded px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                        <div class="flex justify-between items-center">
                            <input v-if="['call','task','meeting'].includes(logForm.type)" v-model="logForm.due_date" type="datetime-local" class="border border-gray-200 rounded px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                            <button type="submit" :disabled="logForm.processing || !logForm.subject" class="ml-auto bg-primary text-white text-sm px-4 py-2 rounded-md hover:bg-orange-600 disabled:opacity-50 transition-colors">
                                Log
                            </button>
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
                        <div v-if="!contact.notes || contact.notes.length === 0" class="text-center text-gray-400 text-sm py-8">
                            No notes yet. Create your first note.
                        </div>
                        <div v-else class="space-y-3">
                            <div v-for="note in contact.notes" :key="note.id" class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50 transition-colors group relative">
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
                        <div v-if="!contact.tasks || contact.tasks.length === 0" class="text-center text-gray-400 text-sm py-8">
                            No tasks yet. Create a new task.
                        </div>
                        <div v-else class="space-y-3">
                            <div v-for="task in contact.tasks" :key="task.id" class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50 transition-colors">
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
            :contactId="contact.id" 
            @close="showCreateNoteModal = false" 
        />

        <CreateTaskModal 
            :show="showCreateTaskModal" 
            :users="users" 
            :contactId="contact.id" 
            @close="showCreateTaskModal = false" 
        />
    </AppLayout>
</template>
