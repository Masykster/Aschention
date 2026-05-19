<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DatePicker from '@/Components/DatePicker.vue';
import { ArrowTopRightOnSquareIcon, TrashIcon } from '@heroicons/vue/20/solid';
import { watch } from 'vue';

const props = defineProps({
  show: Boolean,
  task: Object,
  users: Array,
});

const emit = defineEmits(['close', 'delete']);

const form = useForm({
  title: '',
  status: 'todo',
  priority: 'medium',
  assigned_to: null,
  due_date: null,
});

watch(() => props.task, (newTask) => {
  if (newTask) {
    form.title = newTask.title || '';
    form.status = newTask.status || 'todo';
    form.priority = newTask.priority || 'medium';
    form.assigned_to = newTask.assigned_to?.id || null;
    form.due_date = newTask.due_date || null;
  }
}, { immediate: true });

const update = () => {
  if (!props.task) return;
  
  form.patch(route('app.tasks.update', props.task.id), {
    preserveScroll: true,
    onSuccess: () => {
      emit('close');
    },
  });
};

const close = () => {
  form.clearErrors();
  emit('close');
};
</script>

<template>
  <Modal :show="show" @close="close" maxWidth="md">
    <div class="p-6">
      <div class="flex justify-between items-center mb-5">
        <div class="flex items-center space-x-2">
          <h2 class="text-lg font-semibold text-orange-600">Edit Task</h2>
        </div>
        <button @click="close" class="text-gray-400 hover:text-gray-500 transition-colors">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <form @submit.prevent="update" class="space-y-5">
        <div>
          <InputLabel for="edit_title" value="Title *" />
          <TextInput
            id="edit_title"
            v-model="form.title"
            type="text"
            class="mt-1 block w-full"
            required
            autofocus
          />
          <InputError :message="form.errors.title" class="mt-2" />
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <InputLabel for="edit_status" value="Status *" />
            <select
              id="edit_status"
              v-model="form.status"
              class="mt-1 block w-full border-gray-300 focus:border-orange-500 focus:ring-orange-500 rounded-md shadow-sm sm:text-sm"
              required
            >
              <option value="todo">Todo</option>
              <option value="backlog">Backlog</option>
              <option value="in_progress">In Progress</option>
              <option value="done">Done</option>
            </select>
            <InputError :message="form.errors.status" class="mt-2" />
          </div>

          <div>
            <InputLabel for="edit_priority" value="Priority *" />
            <select
              id="edit_priority"
              v-model="form.priority"
              class="mt-1 block w-full border-gray-300 focus:border-orange-500 focus:ring-orange-500 rounded-md shadow-sm sm:text-sm"
              required
            >
              <option value="low">Low</option>
              <option value="medium">Medium</option>
              <option value="high">High</option>
            </select>
            <InputError :message="form.errors.priority" class="mt-2" />
          </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <InputLabel for="edit_assigned_to" value="Assign To" />
            <select
              id="edit_assigned_to"
              v-model="form.assigned_to"
              class="mt-1 block w-full border-gray-300 focus:border-orange-500 focus:ring-orange-500 rounded-md shadow-sm sm:text-sm"
            >
              <option :value="null">Unassigned</option>
              <option v-for="user in users" :key="user.id" :value="user.id">
                {{ user.name }}
              </option>
            </select>
            <InputError :message="form.errors.assigned_to" class="mt-2" />
          </div>

          <div>
            <InputLabel for="edit_due_date" value="Due Date" />
            <DatePicker 
              v-model="form.due_date" 
              placeholder="Select date" 
              class="mt-1"
            />
            <InputError :message="form.errors.due_date" class="mt-2" />
          </div>
        </div>

        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
          <button type="button" @click="$emit('delete', task)" class="text-sm text-red-600 hover:text-red-700 flex items-center transition-colors">
            <TrashIcon class="h-4 w-4 mr-1" />
            Delete
          </button>
          
          <div class="flex space-x-3">
            <SecondaryButton @click="close">Cancel</SecondaryButton>
            <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
              Update Task
            </PrimaryButton>
          </div>
        </div>
      </form>
    </div>
  </Modal>
</template>
