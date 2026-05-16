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
            <h1 class="text-2xl font-semibold text-gray-900">Activities</h1>
        </div>

        <!-- Filters -->
        <div class="bg-white shadow rounded-lg p-4 mb-6 flex flex-wrap gap-3">
            <div class="flex gap-2">
                <button @click="type = ''" :class="['px-3 py-1 text-xs rounded-full border font-medium capitalize transition-colors', type === '' ? 'bg-sidebar text-white border-sidebar' : 'border-gray-300 text-gray-600']">All</button>
                <button v-for="t in activityTypes" :key="t" @click="type = t"
                    :class="['px-3 py-1 text-xs rounded-full border font-medium capitalize transition-colors', type === t ? 'bg-sidebar text-white border-sidebar' : 'border-gray-300 text-gray-600']">
                    {{ activityIcon[t] }} {{ t }}
                </button>
            </div>
            <div class="flex gap-2 ml-auto">
                <button @click="status = ''" :class="['px-3 py-1 text-xs rounded-full border font-medium transition-colors', status === '' ? 'bg-primary text-white border-primary' : 'border-gray-300 text-gray-600']">All</button>
                <button @click="status = 'pending'" :class="['px-3 py-1 text-xs rounded-full border font-medium transition-colors', status === 'pending' ? 'bg-primary text-white border-primary' : 'border-gray-300 text-gray-600']">Pending</button>
                <button @click="status = 'overdue'" :class="['px-3 py-1 text-xs rounded-full border font-medium transition-colors', status === 'overdue' ? 'bg-red-500 text-white border-red-500' : 'border-gray-300 text-gray-600']">Overdue</button>
                <button @click="status = 'completed'" :class="['px-3 py-1 text-xs rounded-full border font-medium transition-colors', status === 'completed' ? 'bg-green-500 text-white border-green-500' : 'border-gray-300 text-gray-600']">Completed</button>
            </div>
        </div>

        <!-- Activity Cards -->
        <div class="space-y-3">
            <div v-for="activity in activities.data" :key="activity.id"
                :class="['bg-white shadow rounded-lg p-4 flex items-start gap-4 transition-all', isOverdue(activity) ? 'border-l-4 border-red-400' : activity.completed_at ? 'opacity-75' : 'border-l-4 border-primary']">
                <div class="text-2xl flex-shrink-0">{{ activityIcon[activity.type] }}</div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ activity.subject }}</p>
                            <p v-if="activity.body" class="text-xs text-gray-500 mt-0.5 line-clamp-2">{{ activity.body }}</p>
                        </div>
                        <div class="flex gap-2 ml-2 flex-shrink-0">
                            <span v-if="activity.completed_at" class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-medium">Done</span>
                            <span v-else-if="isOverdue(activity)" class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded-full font-medium">Overdue</span>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-2">
                        <span v-if="activity.contact" class="text-xs text-gray-400">👤 {{ activity.contact.first_name }} {{ activity.contact.last_name }}</span>
                        <span v-if="activity.due_date" class="text-xs text-gray-400">📅 {{ new Date(activity.due_date).toLocaleString() }}</span>
                        <span class="text-xs text-gray-400">{{ new Date(activity.created_at).toLocaleDateString() }}</span>
                    </div>
                </div>
                <div class="flex flex-col gap-2 flex-shrink-0">
                    <button v-if="!activity.completed_at" @click="complete(activity.id)" class="text-xs bg-green-50 text-green-700 hover:bg-green-100 px-3 py-1.5 rounded-md font-medium transition-colors">Complete</button>
                    <button @click="destroy(activity.id)" class="text-xs bg-red-50 text-red-600 hover:bg-red-100 px-3 py-1.5 rounded-md font-medium transition-colors">Delete</button>
                </div>
            </div>

            <div v-if="activities.data.length === 0" class="bg-white shadow rounded-lg p-12 text-center text-gray-400 text-sm">
                No activities found.
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-4 flex justify-center gap-2">
            <Link v-for="link in activities.links" :key="link.label" :href="link.url || '#'" v-html="link.label"
                :class="['px-3 py-1 text-sm border rounded', link.active ? 'bg-primary text-white border-primary' : 'border-gray-300 text-gray-600 hover:bg-gray-50', !link.url ? 'opacity-50 cursor-not-allowed' : '']"
            />
        </div>
    </AppLayout>
</template>
