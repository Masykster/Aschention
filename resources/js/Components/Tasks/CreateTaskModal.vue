<script setup>
import { useForm } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DatePicker from '@/Components/DatePicker.vue';

const props = defineProps({
  show: Boolean,
  users: Array,
  contactId: { type: Number, default: null },
  dealId: { type: Number, default: null },
});

const emit = defineEmits(['close']);

const form = useForm({
  title: '',
  status: 'todo',
  priority: 'medium',
  assigned_to: null,
  due_date: null,
  contact_id: null,
  deal_id: null,
});

const create = () => {
  form.contact_id = props.contactId;
  form.deal_id = props.dealId;
  
  form.post(route('app.tasks.store'), {
    preserveScroll: true,
    onSuccess: () => {
      form.reset();
      emit('close');
    },
  });
};

const close = () => {
  form.clearErrors();
  form.reset();
  emit('close');
};
</script>

<template>
  <Modal :show="show" @close="close" maxWidth="md">
    <div class="p-6">
      <div class="flex justify-between items-center mb-5">
        <h2 class="text-lg font-semibold text-orange-600">Create Task</h2>
        <button @click="close" class="text-gray-400 hover:text-gray-500 transition-colors">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <form @submit.prevent="create" class="space-y-5">
        <div>
          <InputLabel for="title" value="Title *" />
          <TextInput
            id="title"
            v-model="form.title"
            type="text"
            class="mt-1 block w-full"
            placeholder="e.g. Call client about contract"
            required
            autofocus
          />
          <InputError :message="form.errors.title" class="mt-2" />
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <InputLabel for="status" value="Status *" />
            <select
              id="status"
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
            <InputLabel for="priority" value="Priority *" />
            <select
              id="priority"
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
            <InputLabel for="assigned_to" value="Assign To" />
            <select
              id="assigned_to"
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
            <InputLabel for="due_date" value="Due Date" />
            <DatePicker 
              v-model="form.due_date" 
              placeholder="Select date" 
              class="mt-1"
            />
            <InputError :message="form.errors.due_date" class="mt-2" />
          </div>
        </div>

        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
          <SecondaryButton @click="close">Cancel</SecondaryButton>
          <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
            Create Task
          </PrimaryButton>
        </div>
      </form>
    </div>
  </Modal>
</template>
