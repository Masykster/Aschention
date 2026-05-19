<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { ArrowLeftIcon, CalendarIcon } from '@heroicons/vue/20/solid';
import AvatarInitials from '@/Components/AvatarInitials.vue';
import { useTimeAgo } from '@vueuse/core';

defineOptions({ layout: AppLayout });

const props = defineProps({
  note: Object,
});

const timeAgo = useTimeAgo(() => new Date(props.note.data.updated_at || props.note.data.created_at));
</script>

<template>
  <Head :title="note.data.title" />

  <div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
      <Link :href="route('app.notes.index')" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 mb-4 transition-colors">
        <ArrowLeftIcon class="mr-1 h-4 w-4" />
        Back to Notes
      </Link>
      <h1 class="text-3xl font-bold text-gray-900 break-words">{{ note.data.title }}</h1>
      
      <div class="mt-4 flex items-center space-x-4">
        <div class="flex items-center text-sm text-gray-500">
          <AvatarInitials :name="note.data.owner?.name || 'Unknown'" size="sm" class="mr-2" />
          {{ note.data.owner?.name || 'Unknown User' }}
        </div>
        <div class="flex items-center text-sm text-gray-500">
          <CalendarIcon class="flex-shrink-0 mr-1.5 h-4 w-4 text-gray-400" />
          Last updated {{ timeAgo }}
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-xl overflow-hidden">
      <div class="p-8">
        <div 
          class="prose prose-orange max-w-none prose-img:rounded-xl prose-headings:font-semibold"
          v-html="note.data.content || '<p class=\'text-gray-400 italic\'>No content</p>'"
        ></div>
      </div>
    </div>
  </div>
</template>

<style>
/* Add base table styles for the v-html rendered content */
.prose table {
  border-collapse: collapse;
  width: 100%;
}
.prose table th, .prose table td {
  border: 1px solid #e5e7eb;
  padding: 0.5rem;
}
.prose table th {
  background-color: #f9fafb;
}
</style>
