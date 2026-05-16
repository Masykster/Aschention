<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useToast } from '@/Composables/useToast.js';
import AvatarInitials from '@/Components/AvatarInitials.vue';
import { 
  HomeIcon, 
  UsersIcon, 
  BriefcaseIcon, 
  CurrencyDollarIcon, 
  CalendarIcon, 
  ChartBarIcon, 
  Cog6ToothIcon,
  MagnifyingGlassIcon,
  BellIcon
} from '@heroicons/vue/24/outline';

import { usePage } from '@inertiajs/vue3';

const isSidebarOpen = ref(true);
const page = usePage();

const hasPermission = (permission) => {
  return page.props.auth.user?.permissions?.includes(permission);
};

const navigation = [
  { name: 'Dashboard', href: route('app.dashboard'), icon: HomeIcon, show: true },
  { name: 'Contacts', href: route('app.contacts.index'), icon: UsersIcon, show: true },
  { name: 'Companies', href: route('app.companies.index'), icon: BriefcaseIcon, show: true },
  { name: 'Deals', href: route('app.deals.index'), icon: CurrencyDollarIcon, show: true },
  { name: 'Activities', href: route('app.activities.index'), icon: CalendarIcon, show: true },
  { name: 'Pipelines', href: route('app.pipelines.index'), icon: ChartBarIcon, show: hasPermission('settings.access') },
  { name: 'Settings', href: route('app.teams.index'), icon: Cog6ToothIcon, show: hasPermission('settings.access') },
];

const { visible: toastVisible, message: toastMessage, type: toastType, dismiss: dismissToast } = useToast();
</script>

<template>
  <div class="h-screen flex overflow-hidden bg-gray-100">
    <!-- Sidebar -->
    <div class="flex flex-col w-64 bg-sidebar text-white transition-all duration-300" :class="{ '-ml-64': !isSidebarOpen }">
      <div class="flex items-center justify-center h-16 bg-sidebar-darker font-bold text-2xl text-primary border-b border-gray-700">
        Aschention
      </div>
      <div class="flex-1 overflow-y-auto py-4">
        <nav class="px-2 space-y-1">
          <template v-for="item in navigation" :key="item.name">
            <Link
              v-if="item.show"
              :href="item.href"
              :class="[route().current(item.href + '*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white', 'group flex items-center px-2 py-2 text-sm font-medium rounded-md']"
            >
              <component :is="item.icon" class="mr-3 flex-shrink-0 h-6 w-6 text-gray-400 group-hover:text-gray-300" aria-hidden="true" />
              {{ item.name }}
            </Link>
          </template>
        </nav>
      </div>
      <div class="p-4 border-t border-gray-700">
        <div class="flex items-center">
          <AvatarInitials :name="$page.props.auth.user.name" size="sm" />
          <div class="ml-3">
            <p class="text-sm font-medium text-white">{{ $page.props.auth.user.name }}</p>
            <p class="text-xs text-gray-400 capitalize">{{ $page.props.auth.user.role }}</p>
            <Link :href="route('logout')" method="post" as="button" class="text-xs font-medium text-gray-300 hover:text-gray-200">Logout</Link>
          </div>
        </div>
      </div>
    </div>

    <!-- Main column -->
    <div class="flex flex-col w-0 flex-1 overflow-hidden">
      <!-- Top header -->
      <div class="relative z-10 flex-shrink-0 flex h-16 bg-white shadow">
        <button type="button" class="px-4 border-r border-gray-200 text-gray-500 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary md:hidden" @click="isSidebarOpen = true">
          <span class="sr-only">Open sidebar</span>
          <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
          </svg>
        </button>
        <div class="flex-1 px-4 flex justify-between">
          <div class="flex-1 flex">
            <form class="w-full flex md:ml-0" action="#" method="GET">
              <label for="search-field" class="sr-only">Search</label>
              <div class="relative w-full text-gray-400 focus-within:text-gray-600">
                <div class="absolute inset-y-0 left-0 flex items-center pointer-events-none">
                  <MagnifyingGlassIcon class="h-5 w-5" aria-hidden="true" />
                </div>
                <input id="search-field" class="block w-full h-full pl-8 pr-3 py-2 border-transparent text-gray-900 placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-0 focus:border-transparent sm:text-sm" placeholder="Search contacts, deals, companies..." type="search" name="search" />
              </div>
            </form>
          </div>
          <div class="ml-4 flex items-center md:ml-6">
            <button type="button" class="relative bg-white p-1 rounded-full text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
              <span class="sr-only">View notifications</span>
              <BellIcon class="h-6 w-6" aria-hidden="true" />
              <span v-if="$page.props.notifications?.unread_count" class="absolute -top-1 -right-1 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold text-white bg-red-500 rounded-full">{{ $page.props.notifications.unread_count }}</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Main content -->
      <main class="flex-1 relative z-0 overflow-y-auto focus:outline-none">
        <div class="py-6">
          <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
            <!-- Slot for page content -->
            <slot />
          </div>
        </div>
      </main>
    </div>

    <!-- Toast -->
    <Transition
      enter-active-class="transform ease-out duration-300 transition"
      enter-from-class="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
      enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
      leave-active-class="transition ease-in duration-200"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div v-if="toastVisible" class="fixed bottom-4 right-4 z-50 max-w-sm w-full">
        <div :class="[toastType === 'success' ? 'bg-green-50 border-green-400 text-green-800' : 'bg-red-50 border-red-400 text-red-800', 'rounded-lg border p-4 shadow-lg']">
          <div class="flex items-center justify-between">
            <p class="text-sm font-medium">{{ toastMessage }}</p>
            <button @click="dismissToast" class="ml-3 inline-flex rounded-md p-1.5 focus:outline-none">
              <span class="sr-only">Dismiss</span>
              <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
            </button>
          </div>
        </div>
      </div>
    </Transition>
  </div>
</template>
