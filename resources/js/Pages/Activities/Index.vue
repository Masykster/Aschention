<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { debounce } from 'lodash';

const props = defineProps({
    activities: Object,
    filters: Object,
});

const type = ref(props.filters?.type ?? '');
const status = ref(props.filters?.status ?? '');

const doSearch = debounce(() => {
    router.get(route('app.activities.index'), { type: type.value, status: status.value }, { preserveState: true, replace: true });
}, 300);

watch([type, status], doSearch);

const activityIcon = { call: '📞', email: '✉️', task: '✅', note: '📝', meeting: '📅' };
const activityTypes = ['call', 'email', 'task', 'note', 'meeting'];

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
    <AppLayout>
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Activities</h1>
                <p class="text-sm text-gray-500 mt-1">Manage your tasks, calls, and meetings.</p>
            </div>
        </div>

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
                        <span v-if="activity.contact" class="flex items-center text-xs font-medium text-gray-600 bg-gray-100 px-2.5 py-1 rounded-md">
                            <span class="mr-1.5">👤</span> {{ activity.contact.first_name }} {{ activity.contact.last_name }}
                        </span>
                        <span v-if="activity.due_date" :class="['flex items-center text-xs font-medium px-2.5 py-1 rounded-md', isOverdue(activity) ? 'bg-red-50 text-red-600' : 'bg-orange-50 text-orange-600']">
                            <span class="mr-1.5">📅</span> Due: {{ new Date(activity.due_date).toLocaleString([], { dateStyle: 'medium', timeStyle: 'short' }) }}
                        </span>
                        <span class="flex items-center text-xs font-medium text-gray-400">
                            Created: {{ new Date(activity.created_at).toLocaleDateString() }}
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

        <div v-if="activities.links && activities.links.length > 3" class="mt-8 flex justify-center gap-2">
            <Link v-for="link in activities.links" :key="link.label" :href="link.url || '#'" v-html="link.label"
                :class="['px-4 py-2 text-sm font-medium rounded-lg transition-colors', link.active ? 'bg-orange-600 text-white shadow-sm' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50', !link.url ? 'opacity-50 cursor-not-allowed bg-gray-50' : '']"
            />
        </div>
    </AppLayout>
</template>