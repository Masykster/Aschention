<script setup>
import { ref, watch } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import NoteCard from '@/Components/Notes/NoteCard.vue';
import CreateNoteModal from '@/Components/Notes/CreateNoteModal.vue';
import EditNoteModal from '@/Components/Notes/EditNoteModal.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import Pagination from '@/Components/Pagination.vue';
import EmptyState from '@/Components/EmptyState.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { PlusIcon, ArrowPathIcon, DocumentTextIcon, MagnifyingGlassIcon } from '@heroicons/vue/20/solid';
import { useDebounceFn } from '@vueuse/core';

defineOptions({ layout: AppLayout });

const props = defineProps({
  notes: Object,
  filters: Object,
});

const searchTitle = ref(props.filters?.title || '');
const searchContent = ref(props.filters?.content || '');

const showCreateModal = ref(false);
const showEditModal = ref(false);
const showDeleteDialog = ref(false);

const selectedNote = ref(null);
const noteToDelete = ref(null);

const performSearch = useDebounceFn(() => {
  router.get(
    route('app.notes.index'),
    { title: searchTitle.value, content: searchContent.value },
    { preserveState: true, preserveScroll: true, replace: true }
  );
}, 300);

watch([searchTitle, searchContent], () => {
  performSearch();
});

const resetFilters = () => {
  searchTitle.value = '';
  searchContent.value = '';
};

const openEditModal = (note) => {
  selectedNote.value = note;
  showEditModal.value = true;
};

const confirmDelete = (note) => {
  noteToDelete.value = note;
  showDeleteDialog.value = true;
};

const deleteNote = () => {
  if (!noteToDelete.value) return;
  router.delete(route('app.notes.destroy', noteToDelete.value.id), {
    preserveScroll: true,
    onSuccess: () => {
      showDeleteDialog.value = false;
      noteToDelete.value = null;
    },
  });
};
</script>

<template>
  <Head title="Notes" />

  <div>
    <!-- Page Header -->
    <div class="mb-6 md:flex md:items-center md:justify-between">
      <div class="flex-1 min-w-0">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate flex items-center space-x-2">
          <span class="text-gray-400 font-normal">Notes /</span>
          <span>≡ Notes View</span>
        </h2>
      </div>
      <div class="mt-4 flex md:mt-0 md:ml-4">
        <PrimaryButton @click="showCreateModal = true">
          <PlusIcon class="-ml-1 mr-2 h-5 w-5" aria-hidden="true" />
          Create Note
        </PrimaryButton>
      </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 mb-6 flex flex-col sm:flex-row gap-4">
      <div class="relative flex-1">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
          <MagnifyingGlassIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
        </div>
        <TextInput
          v-model="searchTitle"
          type="text"
          class="pl-10 block w-full sm:text-sm"
          placeholder="Filter by title..."
        />
      </div>
      <div class="relative flex-1">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
          <DocumentTextIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
        </div>
        <TextInput
          v-model="searchContent"
          type="text"
          class="pl-10 block w-full sm:text-sm"
          placeholder="Filter by content..."
        />
      </div>
      <button 
        @click="resetFilters" 
        class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors"
        title="Refresh filters"
      >
        <ArrowPathIcon class="h-5 w-5 text-gray-400" />
      </button>
    </div>

    <!-- Notes Grid -->
    <div v-if="notes.data.length > 0" class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <NoteCard 
        v-for="note in notes.data" 
        :key="note.id" 
        :note="note"
        @edit="openEditModal"
        @delete="confirmDelete"
      />
    </div>

    <!-- Empty State -->
    <div v-else class="mt-10">
      <EmptyState
        icon="DocumentTextIcon"
        title="No notes found"
        description="Get started by creating a new note or adjusting your filters."
        actionLabel="New Note"
        @action="showCreateModal = true"
      />
    </div>

    <!-- Pagination -->
    <div class="mt-8" v-if="notes.meta && notes.meta.last_page > 1">
      <Pagination :links="notes.meta.links" />
    </div>

    <!-- Modals -->
    <CreateNoteModal 
      :show="showCreateModal" 
      @close="showCreateModal = false" 
    />
    
    <EditNoteModal 
      :show="showEditModal" 
      :note="selectedNote"
      @close="showEditModal = false; selectedNote = null" 
    />

    <ConfirmDialog
      :show="showDeleteDialog"
      title="Delete Note"
      content="Are you sure you want to delete this note? This action cannot be undone."
      confirmText="Delete Note"
      type="danger"
      @close="showDeleteDialog = false"
      @confirm="deleteNote"
    />

  </div>
</template>
