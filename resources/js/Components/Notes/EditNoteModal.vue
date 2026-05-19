<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';
import { ArrowTopRightOnSquareIcon } from '@heroicons/vue/20/solid';
import { watch } from 'vue';

const props = defineProps({
  show: Boolean,
  note: Object,
});

const emit = defineEmits(['close']);

const form = useForm({
  title: '',
  content: '',
});

watch(() => props.note, (newNote) => {
  if (newNote) {
    form.title = newNote.title || '';
    form.content = newNote.content || '';
  }
}, { immediate: true });

const update = () => {
  if (!props.note) return;
  
  form.patch(route('app.notes.update', props.note.id), {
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
  <Modal :show="show" @close="close" maxWidth="3xl">
    <div class="p-6">
      <div class="flex justify-between items-center mb-5">
        <div class="flex items-center space-x-2">
          <h2 class="text-lg font-semibold text-gray-900">Edit Note</h2>
          <Link v-if="note" :href="route('app.notes.show', note.id)" class="text-gray-400 hover:text-orange-500 transition-colors" title="Open in full page">
            <ArrowTopRightOnSquareIcon class="h-5 w-5" />
          </Link>
        </div>
        <button @click="close" class="text-gray-400 hover:text-gray-500 transition-colors">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <form @submit.prevent="update" class="space-y-6">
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

        <div>
          <InputLabel for="edit_content" value="Content" class="mb-1" />
          <RichTextEditor
            v-model="form.content"
            placeholder="Start writing your note..."
          />
          <InputError :message="form.errors.content" class="mt-2" />
        </div>

        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
          <SecondaryButton @click="close">Cancel</SecondaryButton>
          <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
            Update Note
          </PrimaryButton>
        </div>
      </form>
    </div>
  </Modal>
</template>
