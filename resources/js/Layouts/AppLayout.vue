<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import { useToast } from '@/Composables/useToast.js';
import AvatarInitials from '@/Components/AvatarInitials.vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import CommandPalette from '@/Components/CommandPalette.vue';
import { 
  HomeIcon, 
  UsersIcon, 
  BriefcaseIcon, 
  CurrencyDollarIcon, 
  CalendarIcon, 
  ChartBarIcon, 
  Cog6ToothIcon,
  MagnifyingGlassIcon,
  BellIcon,
  ArrowLeftOnRectangleIcon,
  DocumentTextIcon,
  CheckCircleIcon
} from '@heroicons/vue/24/outline';

const isSidebarOpen = ref(true);
const page = usePage();

const hasPermission = (permission) => {
  return page.props.auth.user?.permissions?.includes(permission);
};

const formatRole = (role) => {
  if (!role) return '';
  const roles = {
    'admin': 'Admin',
    'manager': 'Manager',
    'sales_user': 'Sales User'
  };
  return roles[role] || role;
};

const navigation = [
  { name: 'Dashboard', href: route('app.dashboard'), icon: HomeIcon, show: true },
  { name: 'Contacts', href: route('app.contacts.index'), icon: UsersIcon, show: true },
  { name: 'Companies', href: route('app.companies.index'), icon: BriefcaseIcon, show: true },
  { name: 'Deals', href: route('app.deals.index'), icon: CurrencyDollarIcon, show: true },
  { name: 'Activities', href: route('app.activities.index'), icon: CalendarIcon, show: true },
  { name: 'Notes', href: route('app.notes.index'), icon: DocumentTextIcon, show: true },
  { name: 'Tasks', href: route('app.tasks.index'), icon: CheckCircleIcon, show: true },
  { name: 'Pipelines', href: route('app.settings.pipelines'), icon: ChartBarIcon, show: hasPermission('settings.access') },
  { name: 'Settings', href: route('app.settings.team'), icon: Cog6ToothIcon, show: hasPermission('settings.access') },
];

const { visible: toastVisible, message: toastMessage, type: toastType, dismiss: dismissToast } = useToast();

const notifications = ref(page.props.notifications?.latest || []);
const unreadCount = ref(page.props.notifications?.unread_count || 0);

onMounted(() => {
    if (page.props.auth.user) {
        window.Echo.private(`App.Models.User.${page.props.auth.user.id}`)
            .notification((notification) => {
                unreadCount.value++;
                notifications.value.unshift(notification);
                
                if (notifications.value.length > 5) {
                    notifications.value.pop();
                }

                toastMessage.value = notification.message || 'You have a new notification';
                toastType.value = 'success';
                toastVisible.value = true;
                setTimeout(() => toastVisible.value = false, 5000);
            });
    }
});

onUnmounted(() => {
    if (page.props.auth.user) {
        window.Echo.leave(`App.Models.User.${page.props.auth.user.id}`);
    }
});

const markAsRead = () => {
    if (unreadCount.value > 0) {
        axios.post(route('app.notifications.read')).then(() => {
            unreadCount.value = 0;
        });
    }
};
</script>

<template>
  <div class="h-screen flex overflow-hidden bg-gray-50">
    <div class="flex flex-col w-64 bg-gray-900 text-white transition-all duration-300 shadow-xl z-20" :class="{ '-ml-64': !isSidebarOpen }">
      <div class="flex items-center h-16 px-6 bg-gray-950 border-b border-gray-800">
        <ApplicationLogo class="block h-8 w-8 text-orange-500" />
        <span class="ml-3 font-bold text-xl text-white tracking-wide">Aschention</span>
      </div>
      
      <div class="flex-1 overflow-y-auto py-6">
        <nav class="px-4 space-y-2">
          <template v-for="item in navigation" :key="item.name">
            <Link
              v-if="item.show"
              :href="item.href"
              :class="[route().current(item.href + '*') ? 'bg-orange-500/15 text-orange-500 font-semibold' : 'text-gray-400 hover:bg-gray-800 hover:text-white', 'group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all duration-200']"
            >
              <component :is="item.icon" :class="[route().current(item.href + '*') ? 'text-orange-500' : 'text-gray-400 group-hover:text-white', 'mr-3 flex-shrink-0 h-5 w-5 transition-colors']" aria-hidden="true" />
              {{ item.name }}
            </Link>
          </template>
        </nav>
      </div>

      <div class="p-4 bg-gray-950 border-t border-gray-800">
        <div class="flex items-center p-3 rounded-xl bg-gray-800/50 border border-gray-700/50 hover:border-gray-600 transition-colors">
          <AvatarInitials :name="$page.props.auth.user.name" size="sm" class="ring-2 ring-gray-700" />
          <div class="ml-3 flex-1 min-w-0">
            <p class="text-sm font-semibold text-white truncate">{{ $page.props.auth.user.name }}</p>
            <p class="text-xs text-gray-400 truncate mt-0.5">{{ formatRole($page.props.auth.user.role) }}</p>
          </div>
          <Link :href="route('logout')" method="post" as="button" class="ml-2 p-1.5 text-gray-400 hover:text-red-400 hover:bg-gray-700 rounded-lg transition-colors" title="Logout">
            <ArrowLeftOnRectangleIcon class="w-5 h-5" />
          </Link>
        </div>
      </div>
    </div>

    <div class="flex flex-col w-0 flex-1 overflow-hidden bg-gray-50/50">
      <div class="relative z-10 flex-shrink-0 flex h-16 bg-white shadow-sm border-b border-gray-100">
        <button type="button" class="px-4 border-r border-gray-200 text-gray-500 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary md:hidden" @click="isSidebarOpen = !isSidebarOpen">
          <span class="sr-only">Toggle sidebar</span>
          <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
          </svg>
        </button>
        <div class="flex-1 px-4 flex justify-between">
          <div class="flex-1 flex">
            <div class="w-full flex md:ml-0">
              <label for="search-field" class="sr-only">Search</label>
              <div class="relative w-full text-gray-400 focus-within:text-gray-600 flex items-center">
                <button type="button" @click="$refs.commandPalette.open()" class="w-full flex items-center h-full pl-8 pr-3 border-transparent text-gray-500 hover:text-gray-700 focus:outline-none">
                    <MagnifyingGlassIcon class="h-5 w-5 mr-3" aria-hidden="true" />
                    <span class="text-sm text-gray-400">Search or jump to... (Cmd+K)</span>
                </button>
              </div>
            </div>
          </div>
          <div class="ml-4 flex items-center md:ml-6">
            <Dropdown align="right" width="80" @click="markAsRead">
              <template #trigger>
                <button type="button" class="relative bg-gray-50 p-2 rounded-full text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                  <span class="sr-only">View notifications</span>
                  <BellIcon class="h-5 w-5" aria-hidden="true" />
                  <span v-if="unreadCount > 0" class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold text-white bg-red-500 rounded-full border-2 border-white">{{ unreadCount }}</span>
                </button>
              </template>
              <template #content>
                <div class="w-80 max-h-96 overflow-y-auto bg-white rounded-lg shadow-xl border border-gray-100">
                  <div class="px-4 py-3 font-semibold text-gray-800 border-b border-gray-100 sticky top-0 bg-white">
                    Notifications
                  </div>
                  <div v-if="notifications.length === 0" class="px-4 py-6 text-sm text-gray-500 text-center">
                    No new notifications.
                  </div>
                  <div v-else class="divide-y divide-gray-100">
                    <Link v-for="notif in notifications" :key="notif.id" :href="notif.data?.url || '#'" class="block px-4 py-3 hover:bg-gray-50 transition-colors">
                      <div class="text-sm text-gray-800 font-medium">{{ notif.data?.title || 'Notification' }}</div>
                      <div class="text-xs text-gray-500 mt-1 line-clamp-2">{{ notif.data?.message || 'You have a new update.' }}</div>
                      <div class="text-xs text-gray-400 mt-2">{{ notif.created_at || 'Just now' }}</div>
                    </Link>
                  </div>
                </div>
              </template>
            </Dropdown>
          </div>
        </div>
      </div>

      <main class="flex-1 relative z-0 overflow-y-auto focus:outline-none">
        <div class="py-6">
          <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
            <slot />
          </div>
        </div>
      </main>
    </div>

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
            <button @click="dismissToast" class="ml-3 inline-flex rounded-md p-1.5 focus:outline-none hover:bg-black/5">
              <span class="sr-only">Dismiss</span>
              <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
            </button>
          </div>
        </div>
      </div>
    </Transition>
    <CommandPalette ref="commandPalette" />
  </div>
</template>