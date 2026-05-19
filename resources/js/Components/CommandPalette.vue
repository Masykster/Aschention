<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { 
  MagnifyingGlassIcon,
  XMarkIcon,
  UsersIcon,
  BriefcaseIcon,
  CurrencyDollarIcon,
  DocumentTextIcon,
  CheckCircleIcon
} from '@heroicons/vue/24/outline';
import axios from 'axios';

const isOpen = ref(false);
const query = ref('');
const results = ref([]);
const isLoading = ref(false);
const selectedIndex = ref(0);
const searchInput = ref(null);

const toggleModal = () => {
    isOpen.value = !isOpen.value;
    if (isOpen.value) {
        query.value = '';
        results.value = [];
        selectedIndex.value = 0;
        setTimeout(() => searchInput.value?.focus(), 100);
    }
};

const handleKeydown = (e) => {
    if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
        e.preventDefault();
        toggleModal();
    }
    
    if (!isOpen.value) return;

    if (e.key === 'Escape') {
        isOpen.value = false;
    } else if (e.key === 'ArrowDown') {
        e.preventDefault();
        if (selectedIndex.value < results.value.length - 1) {
            selectedIndex.value++;
        }
    } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        if (selectedIndex.value > 0) {
            selectedIndex.value--;
        }
    } else if (e.key === 'Enter') {
        e.preventDefault();
        if (results.value.length > 0) {
            goTo(results.value[selectedIndex.value]);
        }
    }
};

onMounted(() => {
    window.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
    window.removeEventListener('keydown', handleKeydown);
});

let debounceTimer = null;
watch(query, (newVal) => {
    clearTimeout(debounceTimer);
    
    if (!newVal || newVal.length < 2) {
        results.value = [];
        return;
    }

    isLoading.value = true;
    debounceTimer = setTimeout(async () => {
        try {
            const response = await axios.get(route('app.search'), { params: { q: newVal } });
            results.value = response.data.results || [];
            selectedIndex.value = 0;
        } catch (error) {
            console.error(error);
        } finally {
            isLoading.value = false;
        }
    }, 300);
});

const getIcon = (type) => {
    switch(type) {
        case 'Contact': return UsersIcon;
        case 'Company': return BriefcaseIcon;
        case 'Deal': return CurrencyDollarIcon;
        case 'Note': return DocumentTextIcon;
        case 'Task': return CheckCircleIcon;
        default: return MagnifyingGlassIcon;
    }
};

const goTo = (result) => {
    isOpen.value = false;
    router.get(result.url);
};

// Expose the open method so it can be called from outside
defineExpose({ open: toggleModal });
</script>

<template>
    <div v-if="isOpen" class="fixed inset-0 z-50 overflow-y-auto pt-16 sm:pt-24" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" @click="isOpen = false"></div>

        <div class="relative mx-auto max-w-xl transform divide-y divide-gray-100 overflow-hidden rounded-xl bg-white shadow-2xl ring-1 ring-black ring-opacity-5 transition-all">
            <div class="relative">
                <MagnifyingGlassIcon class="pointer-events-none absolute left-4 top-3.5 h-5 w-5 text-gray-400" aria-hidden="true" />
                <input 
                    ref="searchInput"
                    v-model="query"
                    type="text" 
                    class="h-12 w-full border-0 bg-transparent pl-11 pr-4 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm" 
                    placeholder="Search contacts, deals, notes, tasks..." 
                />
            </div>

            <ul v-if="results.length > 0" class="max-h-96 scroll-py-3 overflow-y-auto p-3 space-y-1">
                <li 
                    v-for="(result, index) in results" 
                    :key="result.id + result.type"
                    @click="goTo(result)"
                    @mouseover="selectedIndex = index"
                    :class="['group flex cursor-pointer select-none rounded-xl p-3', selectedIndex === index ? 'bg-orange-50' : 'hover:bg-gray-50']"
                >
                    <div :class="['flex h-10 w-10 flex-none items-center justify-center rounded-lg', selectedIndex === index ? 'bg-orange-100' : 'bg-gray-100 group-hover:bg-gray-200']">
                        <component :is="getIcon(result.type)" :class="['h-5 w-5', selectedIndex === index ? 'text-orange-600' : 'text-gray-500']" aria-hidden="true" />
                    </div>
                    <div class="ml-4 flex-auto">
                        <p :class="['text-sm font-medium', selectedIndex === index ? 'text-orange-900' : 'text-gray-900']">{{ result.title }}</p>
                        <p :class="['text-sm', selectedIndex === index ? 'text-orange-700' : 'text-gray-500']">{{ result.subtitle }}</p>
                    </div>
                    <div class="flex items-center text-xs text-gray-400" v-if="selectedIndex === index">
                        Press Enter to select
                    </div>
                </li>
            </ul>

            <div v-else-if="query && query.length >= 2 && !isLoading" class="px-6 py-14 text-center text-sm sm:px-14">
                <MagnifyingGlassIcon class="mx-auto h-6 w-6 text-gray-400" aria-hidden="true" />
                <p class="mt-4 font-semibold text-gray-900">No results found</p>
                <p class="mt-2 text-gray-500">We couldn't find anything with that term. Please try again.</p>
            </div>
            
            <div v-else-if="isLoading" class="px-6 py-14 text-center text-sm sm:px-14">
                <div class="inline-block animate-spin rounded-full h-6 w-6 border-b-2 border-orange-500"></div>
                <p class="mt-4 text-gray-500">Searching...</p>
            </div>
            
            <div v-else class="px-6 py-8 text-center text-sm sm:px-14">
                <p class="text-gray-500">Type at least 2 characters to search.</p>
            </div>
        </div>
    </div>
</template>
