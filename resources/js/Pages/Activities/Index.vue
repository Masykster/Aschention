<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import { debounce } from 'lodash';

defineOptions({ layout: AppLayout });

const props = defineProps({
    activities: Object,
    filters: Object,
    contacts: Array,
    deals: Array,
});

const type = ref(props.filters?.type ?? '');
const status = ref(props.filters?.status ?? '');

const doSearch = debounce(() => {
    router.get(route('app.activities.index'), { type: type.value, status: status.value }, { preserveState: true, replace: true });
}, 300);

watch([type, status], doSearch);

const activityIcon = { call: '📞', email: '✉️', meeting: '📅' };
const activityTypes = ['call', 'email', 'meeting'];

// Log Activity form
const showLogForm = ref(false);
const logForm = useForm({
    type: 'call',
    subject: '',
    body: '',
    due_date: '',
    contact_id: null,
    deal_id: null,
});

function submitLog() {
    logForm.post(route('app.activities.store'), {
        preserveScroll: true,
        onSuccess: () => {
            logForm.reset();
            showLogForm.value = false;
        },
    });
}

function complete(id) {
    router.patch(route('app.activities.complete', id), {}, { preserveScroll: true });
}

function destroy(id) {
    if (confirm('Delete activity?')) router.delete(route('app.activities.destroy', id), { preserveScroll: true });
}

function isOverdue(activity) {
    return !activity.completed_at && activity.due_date && new Date(activity.due_date) < new Date();
}
</script>

<template>
    <Head title="Activities" />

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Activities</h1>
            <p class="text-sm text-gray-500 mt-1">Manage your calls, emails, and meetings.</p>
        </div>
        <button @click="showLogForm = !showLogForm" class="inline-flex items-center px-4 py-2.5 bg-primary text-white text-sm font-semibold rounded-lg shadow-sm hover:bg-orange-700 hover:shadow transition-all duration-200">
            {{ showLogForm ? 'Cancel' : '+ Log Activity' }}
        </button>
    </div>

    <!-- Log Activity Form -->
    <Transition
        enter-active-class="transition ease-out duration-200"
        enter-from-class="opacity-0 -translate-y-2"
        enter-to-class="opacity-100 translate-y-0"
        leave-active-class="transition ease-in duration-150"
        leave-from-class="opacity-100 translate-y-0"
        leave-to-class="opacity-0 -translate-y-2"
    >
        <div v-if="showLogForm" class="bg-white shadow-sm border border-gray-100 rounded-xl p-5 mb-6">
            <h3 class="font-medium text-gray-800 mb-3">Log Activity</h3>
            <form @submit.prevent="submitLog" class="space-y-4">
                <div class="flex gap-2 flex-wrap">
                    <button v-for="t in activityTypes" :key="t" type="button" @click="logForm.type = t"
                        :class="['px-3 py-1.5 text-xs rounded-full border font-medium capitalize transition-colors flex items-center', logForm.type === t ? 'bg-primary text-white border-primary' : 'border-gray-300 text-gray-600 hover:border-primary']">
                        <span class="mr-1">{{ activityIcon[t] }}</span> {{ t }}
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <input v-model="logForm.subject" placeholder="Subject *" required class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                    <input v-model="logForm.due_date" type="datetime-local" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                </div>

                <textarea v-model="logForm.body" placeholder="Notes…" rows="2" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary" />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <select v-model="logForm.contact_id" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                        <option :value="null">Link to contact (optional)</option>
                        <option v-for="c in contacts" :key="c.id" :value="c.id">{{ c.first_name }} {{ c.last_name }}</option>
                    </select>
                    <select v-model="logForm.deal_id" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                        <option :value="null">Link to deal (optional)</option>
                        <option v-for="d in deals" :key="d.id" :value="d.id">{{ d.name }}</option>
                    </select>
                </div>

                <div class="flex justify-end">
                    <button type="submit" :disabled="logForm.processing || !logForm.subject" class="bg-primary text-white text-sm px-5 py-2 rounded-lg hover:bg-orange-600 disabled:opacity-50 transition-colors font-medium">
                        Log Activity
                    </button>
                </div>
            </form>
        </div>
    </Transition>

    <!-- Filters -->
    <div class="bg-white shadow-sm border border-gray-100 rounded-xl p-5 mb-6 flex flex-wrap gap-4 items-center justify-between">
        <div class="flex flex-wrap gap-2">
            <button @click="type = ''" :class="['px-4 py-2 text-xs rounded-full font-bold capitalize transition-all duration-200', type === '' ? 'bg-orange-600 text-white shadow-md border border-orange-600' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 hover:border-gray-300']">All</button>
            <button v-for="t in activityTypes" :key="t" @click="type = t"
                :class="['px-4 py-2 text-xs rounded-full font-bold capitalize transition-all duration-200 flex items-center', type === t ? 'bg-orange-600 text-white shadow-md border border-orange-600' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 hover:border-gray-300']">
                <span class="mr-1.5">{{ activityIcon[t] }}</span> {{ t }}
            </button>
        </div>
        
        <div class="flex flex-wrap gap-2">
            <button @click="status = ''" :class="['px-4 py-2 text-xs rounded-full font-bold transition-all duration-200', status === '' ? 'bg-gray-800 text-white shadow-md border border-gray-800' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 hover:border-gray-300']">All</button>
            <button @click="status = 'pending'" :class="['px-4 py-2 text-xs rounded-full font-bold transition-all duration-200', status === 'pending' ? 'bg-blue-600 text-white shadow-md border border-blue-600' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 hover:border-gray-300']">Pending</button>
            <button @click="status = 'overdue'" :class="['px-4 py-2 text-xs rounded-full font-bold transition-all duration-200', status === 'overdue' ? 'bg-red-500 text-white shadow-md border border-red-500' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 hover:border-gray-300']">Overdue</button>
            <button @click="status = 'completed'" :class="['px-4 py-2 text-xs rounded-full font-bold transition-all duration-200', status === 'completed' ? 'bg-green-500 text-white shadow-md border border-green-500' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 hover:border-gray-300']">Completed</button>
        </div>
    </div>

    <!-- Activity List -->
    <div class="space-y-4">
        <div v-for="activity in activities.data" :key="activity.id"
            :class="['bg-white shadow-sm rounded-xl p-5 flex items-start gap-5 transition-all duration-300 hover:shadow-md border-l-4 border-y border-r border-y-gray-100 border-r-gray-100', isOverdue(activity) ? 'border-l-red-500' : activity.completed_at ? 'opacity-75 border-l-green-500' : 'border-l-orange-500']">
            
            <div class="h-12 w-12 rounded-full bg-gray-50 border border-gray-100 flex items-center justify-center text-xl flex-shrink-0 shadow-sm">
                {{ activityIcon[activity.type] }}
            </div>
            
            <div class="flex-1 min-w-0 pt-1">
                <div class="flex items-start justify-between">
                    <div>
                        <p :class="['text-base font-bold transition-colors', activity.completed_at ? 'text-gray-500 line-through' : 'text-gray-900']">{{ activity.subject }}</p>
                        <p v-if="activity.body" class="text-sm text-gray-500 mt-1 line-clamp-2">{{ activity.body }}</p>
                    </div>
                    <div class="flex gap-2 ml-4 flex-shrink-0">
                        <span v-if="activity.completed_at" class="text-xs bg-green-50 text-green-700 border border-green-200 px-2.5 py-1 rounded-md font-bold uppercase tracking-wider">Done</span>
                        <span v-else-if="isOverdue(activity)" class="text-xs bg-red-50 text-red-700 border border-red-200 px-2.5 py-1 rounded-md font-bold uppercase tracking-wider animate-pulse">Overdue</span>
                        <span v-else class="text-xs bg-blue-50 text-blue-700 border border-blue-200 px-2.5 py-1 rounded-md font-bold uppercase tracking-wider">Pending</span>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-2 mt-4 pt-4 border-t border-gray-50">
                    <Link v-if="activity.contact" :href="route('app.contacts.show', activity.contact.id)" class="flex items-center text-xs font-medium text-gray-600 bg-gray-100 px-2.5 py-1 rounded-md hover:bg-gray-200 transition-colors">
                        <span class="mr-1.5">👤</span> {{ activity.contact.first_name }} {{ activity.contact.last_name }}
                    </Link>
                    <Link v-if="activity.deal" :href="route('app.deals.show', activity.deal.id)" class="flex items-center text-xs font-medium text-gray-600 bg-gray-100 px-2.5 py-1 rounded-md hover:bg-gray-200 transition-colors">
                        <span class="mr-1.5">💰</span> {{ activity.deal.name }}
                    </Link>
                    <span v-if="activity.company" class="flex items-center text-xs font-medium text-gray-600 bg-gray-100 px-2.5 py-1 rounded-md">
                        <span class="mr-1.5">🏢</span> {{ activity.company.name }}
                    </span>
                    <span v-if="activity.due_date" :class="['flex items-center text-xs font-medium px-2.5 py-1 rounded-md', isOverdue(activity) ? 'bg-red-50 text-red-600' : 'bg-orange-50 text-orange-600']">
                        <span class="mr-1.5">📅</span> Due: {{ new Date(activity.due_date).toLocaleString([], { dateStyle: 'medium', timeStyle: 'short' }) }}
                    </span>
                    <span v-if="activity.owner" class="flex items-center text-xs font-medium text-gray-400">
                        {{ activity.owner.name }} · {{ new Date(activity.created_at).toLocaleDateString() }}
                    </span>
                </div>
            </div>
            
            <div class="flex flex-col gap-2 flex-shrink-0 pt-1">
                <button v-if="!activity.completed_at" @click="complete(activity.id)" class="text-xs font-bold bg-white border border-gray-200 text-gray-700 hover:bg-green-50 hover:text-green-700 hover:border-green-300 px-4 py-2 rounded-lg shadow-sm transition-all duration-200">
                    ✓ Complete
                </button>
                <button @click="destroy(activity.id)" class="text-xs font-bold bg-white border border-gray-200 text-gray-500 hover:bg-red-50 hover:text-red-700 hover:border-red-300 px-4 py-2 rounded-lg shadow-sm transition-all duration-200">
                    Delete
                </button>
            </div>
        </div>

        <div v-if="activities.data.length === 0" class="bg-white shadow-sm border border-gray-100 rounded-xl p-16 text-center">
            <div class="text-4xl mb-4">📭</div>
            <h3 class="text-lg font-semibold text-gray-900">No activities found</h3>
            <p class="text-sm text-gray-500 mt-1">You're all caught up! Or try adjusting your filters.</p>
        </div>
    </div>

    <Pagination v-if="activities.links && activities.links.length > 3" :links="activities.links" class="mt-8" />
</template>