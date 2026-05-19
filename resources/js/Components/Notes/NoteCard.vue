<script setup>
import { computed } from 'vue';
import AvatarInitials from '@/Components/AvatarInitials.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import { EllipsisVerticalIcon, PencilIcon, TrashIcon } from '@heroicons/vue/20/solid';
import { useTimeAgo } from '@vueuse/core';

const props = defineProps({
  note: Object,
});

const emit = defineEmits(['edit', 'delete']);

const plainTextContent = computed(() => {
  if (!props.note.content) return '';
  return props.note.content.replace(/<[^>]*>?/gm, '').replace(/&nbsp;/g, ' ');
});

const timeAgo = useTimeAgo(() => new Date(props.note.created_at));

const hasEditPermission = computed(() => {
  // If the user can manage notes, or is the owner
  return true; // Simplified for the component, actual check happens on server
});
</script>

<template>
  <div class="bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-shadow duration-200 overflow-hidden flex flex-col h-48">
    <div class="p-4 flex-1 flex flex-col relative group">
      
      <!-- Header -->
      <div class="flex justify-between items-start mb-2">
        <h3 class="text-base font-bold text-gray-900 line-clamp-1 pr-6">{{ note.title }}</h3>
        
        <div class="absolute top-3 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
          <Dropdown align="right" width="48">
            <template #trigger>
              <button class="p-1 rounded-full text-gray-400 hover:text-gray-600 hover:bg-gray-100 focus:outline-none transition-colors">
                <EllipsisVerticalIcon class="h-5 w-5" />
              </button>
            </template>
            <template #content>
              <button @click="$emit('edit', note)" class="block w-full text-left px-4 py-2 text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out">
                <div class="flex items-center">
                  <PencilIcon class="h-4 w-4 mr-2 text-gray-400" />
                  Edit Note
                </div>
              </button>
              <button @click="$emit('delete', note)" class="block w-full text-left px-4 py-2 text-sm leading-5 text-red-600 hover:bg-red-50 focus:outline-none focus:bg-red-50 transition duration-150 ease-in-out">
                <div class="flex items-center">
                  <TrashIcon class="h-4 w-4 mr-2 text-red-400" />
                  Delete Note
                </div>
              </button>
            </template>
          </Dropdown>
        </div>
      </div>

      <!-- Content Preview -->
      <p class="text-sm text-gray-600 line-clamp-3 mb-4 flex-1 whitespace-pre-wrap">
        {{ plainTextContent || 'No content...' }}
      </p>

      <!-- Footer -->
      <div class="mt-auto flex items-center pt-3 border-t border-gray-100">
        <AvatarInitials :name="note.owner?.name || 'Unknown'" size="xs" class="mr-2" />
        <span class="text-xs font-medium text-gray-700 mr-1">{{ note.owner?.name || 'Unknown User' }}</span>
        <span class="text-xs text-gray-400">· {{ timeAgo }}</span>
      </div>
      
    </div>
  </div>
</template>
