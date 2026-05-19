<script setup>
import { ref, watch, computed } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import CreateTaskModal from '@/Components/Tasks/CreateTaskModal.vue';
import EditTaskModal from '@/Components/Tasks/EditTaskModal.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import Pagination from '@/Components/Pagination.vue';
import EmptyState from '@/Components/EmptyState.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import Badge from '@/Components/Badge.vue';
import AvatarInitials from '@/Components/AvatarInitials.vue';
import DatePicker from '@/Components/DatePicker.vue';
import { PlusIcon, ArrowPathIcon, CheckIcon, FunnelIcon } from '@heroicons/vue/20/solid';
import { useDebounceFn, useTimeAgo } from '@vueuse/core';

defineOptions({ layout: AppLayout });

const props = defineProps({
  tasks: Object,
  filters: Object,
  users: Array,
});

const searchTitle = ref(props.filters?.title || '');
const filterStatus = ref(props.filters?.status || '');
const filterPriority = ref(props.filters?.priority || '');
const filterAssignedTo = ref(props.filters?.assigned_to || '');
const filterDueDateFrom = ref(props.filters?.due_date_from || '');
const filterDueDateTo = ref(props.filters?.due_date_to || '');

const showCreateModal = ref(false);
const showEditModal = ref(false);
const showDeleteDialog = ref(false);

const selectedTask = ref(null);
const taskToDelete = ref(null);
const selectedRowIds = ref([]);

const performSearch = useDebounceFn(() => {
  router.get(
    route('app.tasks.index'),
    { 
      title: searchTitle.value, 
      status: filterStatus.value,
      priority: filterPriority.value,
      assigned_to: filterAssignedTo.value,
      due_date_from: filterDueDateFrom.value,
      due_date_to: filterDueDateTo.value,
    },
    { preserveState: true, preserveScroll: true, replace: true }
  );
}, 300);

watch([
  searchTitle, filterStatus, filterPriority, 
  filterAssignedTo, filterDueDateFrom, filterDueDateTo
], () => {
  performSearch();
});

const resetFilters = () => {
  searchTitle.value = '';
  filterStatus.value = '';
  filterPriority.value = '';
  filterAssignedTo.value = '';
  filterDueDateFrom.value = '';
  filterDueDateTo.value = '';
};

const openEditModal = (task) => {
  selectedTask.value = task;
  showEditModal.value = true;
};

const openDeleteConfirm = (task) => {
  showEditModal.value = false;
  taskToDelete.value = task;
  showDeleteDialog.value = true;
};

const deleteTask = () => {
  if (!taskToDelete.value) return;
  router.delete(route('app.tasks.destroy', taskToDelete.value.id), {
    preserveScroll: true,
    onSuccess: () => {
      showDeleteDialog.value = false;
      taskToDelete.value = null;
    },
  });
};

const selectAll = computed({
  get: () => {
    return props.tasks.data.length > 0 && selectedRowIds.value.length === props.tasks.data.length;
  },
  set: (val) => {
    if (val) {
      selectedRowIds.value = props.tasks.data.map(t => t.id);
    } else {
      selectedRowIds.value = [];
    }
  }
});

const handleBulkDelete = () => {
  alert('Bulk actions require a dedicated backend endpoint in the next phase.');
};

const formatTimeAgo = (dateStr) => {
  if (!dateStr) return '';
  return useTimeAgo(new Date(dateStr)).value;
};
</script>

<template>
  <Head title="Tasks" />

  <div>
    <!-- Page Header -->
    <div class="mb-6 md:flex md:items-center md:justify-between">
      <div class="flex-1 min-w-0">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate flex items-center space-x-2">
          <span class="text-gray-400 font-normal">Tasks /</span>
          <span>≡ List View</span>
        </h2>
      </div>
      <div class="mt-4 flex md:mt-0 md:ml-4">
        <PrimaryButton @click="showCreateModal = true">
          <PlusIcon class="-ml-1 mr-2 h-5 w-5" aria-hidden="true" />
          Create Task
        </PrimaryButton>
      </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 mb-6 flex flex-col space-y-4 sm:space-y-0 sm:flex-row sm:space-x-4 items-end">
      <div class="flex-1 w-full">
        <label class="block text-xs font-medium text-gray-500 mb-1">Title</label>
        <TextInput v-model="searchTitle" type="text" class="block w-full sm:text-sm" placeholder="Search tasks..." />
      </div>
      <div class="w-full sm:w-32">
        <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
        <select v-model="filterStatus" class="block w-full border-gray-300 focus:border-orange-500 focus:ring-orange-500 rounded-md shadow-sm sm:text-sm">
          <option value="">All</option>
          <option value="todo">Todo</option>
          <option value="backlog">Backlog</option>
          <option value="in_progress">In Progress</option>
          <option value="done">Done</option>
        </select>
      </div>
      <div class="w-full sm:w-32">
        <label class="block text-xs font-medium text-gray-500 mb-1">Priority</label>
        <select v-model="filterPriority" class="block w-full border-gray-300 focus:border-orange-500 focus:ring-orange-500 rounded-md shadow-sm sm:text-sm">
          <option value="">All</option>
          <option value="low">Low</option>
          <option value="medium">Medium</option>
          <option value="high">High</option>
        </select>
      </div>
      <div class="w-full sm:w-48">
        <label class="block text-xs font-medium text-gray-500 mb-1">Assigned To</label>
        <select v-model="filterAssignedTo" class="block w-full border-gray-300 focus:border-orange-500 focus:ring-orange-500 rounded-md shadow-sm sm:text-sm">
          <option value="">All</option>
          <option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }}</option>
        </select>
      </div>
      <div class="w-full sm:w-32">
        <label class="block text-xs font-medium text-gray-500 mb-1">Due After</label>
        <DatePicker v-model="filterDueDateFrom" placeholder="Start date" />
      </div>
      <div class="w-full sm:w-32">
        <label class="block text-xs font-medium text-gray-500 mb-1">Due Before</label>
        <DatePicker v-model="filterDueDateTo" placeholder="End date" />
      </div>
      <button 
        @click="resetFilters" 
        class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition-colors"
        title="Refresh filters"
      >
        <ArrowPathIcon class="h-5 w-5 text-gray-400" />
      </button>
    </div>

    <!-- Bulk Actions (visible when items selected) -->
    <div v-if="selectedRowIds.length > 0" class="bg-indigo-50 border border-indigo-100 rounded-xl p-3 mb-6 flex items-center justify-between">
      <span class="text-sm text-indigo-700 font-medium">{{ selectedRowIds.length }} tasks selected</span>
      <div class="flex space-x-3">
        <button @click="handleBulkDelete" class="text-sm text-red-600 hover:text-red-700 font-medium">Bulk Delete</button>
      </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
      <div v-if="tasks.data.length > 0" class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th scope="col" class="px-6 py-3 text-left w-12">
                <input type="checkbox" v-model="selectAll" class="focus:ring-orange-500 h-4 w-4 text-orange-600 border-gray-300 rounded" />
              </th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Priority</th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assigned To</th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Modified</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="task in tasks.data" :key="task.id" @click="openEditModal(task)" class="hover:bg-gray-50 cursor-pointer transition-colors">
              <td class="px-6 py-4 whitespace-nowrap" @click.stop>
                <input type="checkbox" :value="task.id" v-model="selectedRowIds" class="focus:ring-orange-500 h-4 w-4 text-orange-600 border-gray-300 rounded" />
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-semibold text-gray-900">{{ task.title }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <Badge variant="task_status" :value="task.status" />
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <Badge variant="task_priority" :value="task.priority" />
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ task.due_date ? new Date(task.due_date).toLocaleDateString() : '-' }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div v-if="task.assigned_to" class="flex items-center">
                  <AvatarInitials :name="task.assigned_to.name" size="xs" class="mr-2" />
                  <span class="text-sm text-gray-900">{{ task.assigned_to.name }}</span>
                </div>
                <span v-else class="text-sm text-gray-400 italic">Unassigned</span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ formatTimeAgo(task.updated_at) }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Empty State -->
      <div v-else class="p-10">
        <EmptyState
          icon="CheckIcon"
          title="No tasks yet"
          description="Get started by creating a new task or adjusting your filters."
          actionLabel="New Task"
          @action="showCreateModal = true"
        />
      </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6" v-if="tasks.meta && tasks.meta.last_page > 1">
      <Pagination :links="tasks.meta.links" />
    </div>

    <!-- Modals -->
    <CreateTaskModal 
      :show="showCreateModal" 
      :users="users"
      @close="showCreateModal = false" 
    />
    
    <EditTaskModal 
      :show="showEditModal" 
      :task="selectedTask"
      :users="users"
      @close="showEditModal = false; selectedTask = null" 
      @delete="openDeleteConfirm"
    />

    <ConfirmDialog
      :show="showDeleteDialog"
      title="Delete Task"
      content="Are you sure you want to delete this task? This action cannot be undone."
      confirmText="Delete Task"
      type="danger"
      @close="showDeleteDialog = false; taskToDelete = null"
      @confirm="deleteTask"
    />
  </div>
</template>
