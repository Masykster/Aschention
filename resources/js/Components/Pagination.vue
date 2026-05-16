<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
  links: { type: Array, required: true },
});
</script>

<template>
  <nav v-if="links.length > 3" class="flex items-center justify-between border-t border-gray-200 px-4 sm:px-0 mt-4">
    <div class="flex flex-1 justify-between sm:hidden">
      <Link
        v-if="links[0].url"
        :href="links[0].url"
        class="inline-flex items-center border-t-2 border-transparent pt-4 pr-1 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700"
      >Previous</Link>
      <Link
        v-if="links[links.length - 1].url"
        :href="links[links.length - 1].url"
        class="inline-flex items-center border-t-2 border-transparent pt-4 pl-1 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700"
      >Next</Link>
    </div>
    <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-center">
      <div class="inline-flex -space-x-px rounded-md shadow-sm">
        <template v-for="(link, i) in links" :key="i">
          <Link
            v-if="link.url"
            :href="link.url"
            v-html="link.label"
            class="relative inline-flex items-center px-4 py-2 text-sm font-medium border border-gray-300"
            :class="link.active ? 'z-10 bg-indigo-50 border-indigo-500 text-indigo-600' : 'bg-white text-gray-500 hover:bg-gray-50'"
          />
          <span
            v-else
            v-html="link.label"
            class="relative inline-flex items-center px-4 py-2 text-sm font-medium border border-gray-300 bg-white text-gray-300 cursor-default"
          />
        </template>
      </div>
    </div>
  </nav>
</template>
