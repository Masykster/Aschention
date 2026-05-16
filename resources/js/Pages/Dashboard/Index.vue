<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Badge from '@/Components/Badge.vue';
import AvatarInitials from '@/Components/AvatarInitials.vue';
import { Line, Bar } from 'vue-chartjs';
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  Title,
  Tooltip,
  Legend,
  Filler
} from 'chart.js';

ChartJS.register(
  CategoryScale, LinearScale, PointElement, LineElement,
  BarElement, Title, Tooltip, Legend, Filler
);

const props = defineProps({
  stats: Object,
  revenue_by_month: Array,
  deals_by_stage: Array,
  recent_contacts: Array,
  activities_today: Array,
  top_deals: Array,
});

const fmt = (n) => Number(n || 0).toLocaleString('en-US', { maximumFractionDigits: 0 });

const revenueChartData = {
  labels: props.revenue_by_month.map(r => r.month),
  datasets: [{
    label: 'Revenue ($)',
    data: props.revenue_by_month.map(r => r.value),
    borderColor: '#FF7A59',
    backgroundColor: 'rgba(255,122,89,0.1)',
    fill: true,
    tension: 0.3,
  }]
};

const stageChartData = {
  labels: props.deals_by_stage.map(s => s.stage),
  datasets: [{
    label: 'Deals',
    data: props.deals_by_stage.map(s => s.count),
    backgroundColor: ['#3b82f6', '#6366f1', '#8b5cf6', '#a855f7', '#ec4899'],
  }]
};

const chartOptions = { responsive: true, maintainAspectRatio: false };

const completeActivity = (id) => {
  router.patch(route('app.activities.complete', id), {}, { preserveScroll: true });
};
</script>

<template>
  <Head title="Dashboard" />
  <AppLayout>
    <div class="mb-6">
      <h1 class="text-2xl font-semibold text-gray-900">Dashboard</h1>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
      <!-- Total Contacts -->
      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0 bg-primary rounded-md p-3">
              <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">Total Contacts</dt>
                <dd class="flex items-baseline">
                  <div class="text-2xl font-semibold text-gray-900">{{ fmt(stats.total_contacts) }}</div>
                  <div v-if="stats.contacts_change_pct !== 0" class="ml-2 flex items-baseline text-sm font-semibold" :class="stats.contacts_change_pct > 0 ? 'text-green-600' : 'text-red-600'">
                    <span>{{ stats.contacts_change_pct > 0 ? '+' : '' }}{{ stats.contacts_change_pct }}%</span>
                  </div>
                </dd>
              </dl>
            </div>
          </div>
        </div>
      </div>

      <!-- Open Deals -->
      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0 bg-sidebar rounded-md p-3">
              <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">Open Deals</dt>
                <dd class="text-2xl font-semibold text-gray-900">{{ stats.open_deals }}</dd>
              </dl>
            </div>
          </div>
        </div>
      </div>

      <!-- Pipeline Value -->
      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
              <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
              </svg>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">Pipeline Value</dt>
                <dd class="text-2xl font-semibold text-gray-900">${{ fmt(stats.total_pipeline_value) }}</dd>
              </dl>
            </div>
          </div>
        </div>
      </div>

      <!-- Won This Month -->
      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
              <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">Won This Month</dt>
                <dd class="flex items-baseline">
                  <div class="text-2xl font-semibold text-gray-900">{{ stats.deals_won_month }}</div>
                  <div class="ml-2 text-sm text-gray-500">${{ fmt(stats.revenue_won_month) }}</div>
                </dd>
              </dl>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2 mb-8">
      <div class="bg-white overflow-hidden shadow rounded-lg p-5">
        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Revenue (Last 6 Months)</h3>
        <div class="h-64">
          <Line :data="revenueChartData" :options="chartOptions" />
        </div>
      </div>
      <div class="bg-white overflow-hidden shadow rounded-lg p-5">
        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Deals by Stage</h3>
        <div class="h-64">
          <Bar :data="stageChartData" :options="{ ...chartOptions, indexAxis: 'y' }" />
        </div>
      </div>
    </div>

    <!-- Tables -->
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
      <!-- Recent Contacts -->
      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 border-b border-gray-200 sm:px-6 flex justify-between items-center">
          <h3 class="text-lg leading-6 font-medium text-gray-900">Recent Contacts</h3>
          <Link :href="route('app.contacts.index')" class="text-sm text-primary hover:underline">View all</Link>
        </div>
        <ul role="list" class="divide-y divide-gray-200">
          <li v-for="contact in recent_contacts" :key="contact.id" class="p-4 hover:bg-gray-50">
            <Link :href="route('app.contacts.show', contact.id)" class="flex items-center space-x-4">
              <AvatarInitials :name="contact.first_name + ' ' + contact.last_name" size="sm" />
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900 truncate">{{ contact.first_name }} {{ contact.last_name }}</p>
                <p class="text-sm text-gray-500 truncate">{{ contact.company?.name || contact.email || 'No company' }}</p>
              </div>
              <Badge v-if="contact.lifecycle_stage" variant="lifecycle" :value="contact.lifecycle_stage" />
            </Link>
          </li>
          <li v-if="recent_contacts.length === 0" class="p-4 text-center text-gray-500 text-sm">No recent contacts</li>
        </ul>
      </div>

      <!-- Today's Activities -->
      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 border-b border-gray-200 sm:px-6 flex justify-between items-center">
          <h3 class="text-lg leading-6 font-medium text-gray-900">Today's Activities</h3>
          <Link :href="route('app.activities.index')" class="text-sm text-primary hover:underline">View all</Link>
        </div>
        <ul role="list" class="divide-y divide-gray-200">
          <li v-for="activity in activities_today" :key="activity.id" class="p-4 hover:bg-gray-50">
            <div class="flex items-center justify-between">
              <div class="flex items-center space-x-3 min-w-0 flex-1">
                <Badge variant="activity_type" :value="activity.type" />
                <div class="min-w-0">
                  <p class="text-sm font-medium text-gray-900 truncate">{{ activity.subject }}</p>
                  <p v-if="activity.contact" class="text-xs text-gray-500">{{ activity.contact.first_name }} {{ activity.contact.last_name }}</p>
                </div>
              </div>
              <button
                @click="completeActivity(activity.id)"
                class="ml-3 inline-flex items-center px-2.5 py-1.5 border border-gray-300 text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 focus:outline-none"
              >
                Complete
              </button>
            </div>
          </li>
          <li v-if="activities_today.length === 0" class="p-4 text-center text-gray-500 text-sm">No activities due today 🎉</li>
        </ul>
      </div>
    </div>

    <!-- Top Deals -->
    <div class="mt-5">
      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 border-b border-gray-200 sm:px-6 flex justify-between items-center">
          <h3 class="text-lg leading-6 font-medium text-gray-900">Top Open Deals</h3>
          <Link :href="route('app.deals.index')" class="text-sm text-primary hover:underline">View all</Link>
        </div>
        <ul role="list" class="divide-y divide-gray-200">
          <li v-for="deal in top_deals" :key="deal.id" class="p-4 hover:bg-gray-50">
            <div class="flex items-center justify-between">
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900 truncate">{{ deal.name }}</p>
                <p class="text-sm text-gray-500">
                  <span v-if="deal.contact">{{ deal.contact.first_name }} {{ deal.contact.last_name }}</span>
                  <span v-if="deal.stage" class="ml-2">· {{ deal.stage.name }}</span>
                </p>
              </div>
              <div class="text-sm font-semibold text-gray-900">
                ${{ fmt(deal.amount) }}
              </div>
            </div>
          </li>
          <li v-if="top_deals.length === 0" class="p-4 text-center text-gray-500 text-sm">No open deals</li>
        </ul>
      </div>
    </div>
  </AppLayout>
</template>
