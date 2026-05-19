<script setup>
import { useForm } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';

const props = defineProps({
  show: Boolean,
  contactId: { type: Number, default: null },
  dealId: { type: Number, default: null },
});

const emit = defineEmits(['close']);

const form = useForm({
  title: '',
  content: '',
  contact_id: null,
  deal_id: null,
});

const create = () => {
  form.contact_id = props.contactId;
  form.deal_id = props.dealId;
  
  form.post(route('app.notes.store'), {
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
  <Modal :show="show" @close="close" maxWidth="3xl">
    <div class="p-6">
      <div class="flex justify-between items-center mb-5">
        <h2 class="text-lg font-semibold text-gray-900">Create Note</h2>
        <button @click="close" class="text-gray-400 hover:text-gray-500 transition-colors">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <form @submit.prevent="create" class="space-y-6">
        <div>
          <InputLabel for="title" value="Title *" />
          <TextInput
            id="title"
            v-model="form.title"
            type="text"
            class="mt-1 block w-full"
            placeholder="e.g. Q3 Roadmap Planning"
            required
            autofocus
          />
          <InputError :message="form.errors.title" class="mt-2" />
        </div>

        <div>
          <InputLabel for="content" value="Content" class="mb-1" />
          <RichTextEditor
            v-model="form.content"
            placeholder="Start writing your note..."
          />
          <InputError :message="form.errors.content" class="mt-2" />
        </div>

        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
          <SecondaryButton @click="close">Cancel</SecondaryButton>
          <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
            Create Note
          </PrimaryButton>
        </div>
      </form>
    </div>
  </Modal>
</template>
