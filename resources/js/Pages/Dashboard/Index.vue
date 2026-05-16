<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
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
  Legend
} from 'chart.js';

ChartJS.register(
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  Title,
  Tooltip,
  Legend
);

const props = defineProps({
    total_contacts: Object,
    total_deals: Object,
    deals_won_this_month: Object,
    activities_due_today: Array,
    deals_by_stage: Object,
    revenue_by_month: Object,
    recent_contacts: Array,
    top_deals: Array,
});

const revenueChartData = {
    labels: Object.keys(props.revenue_by_month),
    datasets: [
        {
            label: 'Revenue ($)',
            backgroundColor: '#FF7A59',
            borderColor: '#FF7A59',
            data: Object.values(props.revenue_by_month)
        }
    ]
};

const funnelChartData = {
    labels: Object.keys(props.deals_by_stage),
    datasets: [
        {
            label: 'Deals',
            backgroundColor: '#1a1a2e',
            data: Object.values(props.deals_by_stage)
        }
    ]
};

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
};
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout>
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Dashboard</h1>
        </div>

        <!-- KPI Cards -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3 mb-8">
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
                                    <div class="text-2xl font-semibold text-gray-900">{{ total_contacts.count }}</div>
                                    <div class="ml-2 flex items-baseline text-sm font-semibold text-green-600">
                                        <svg class="self-center flex-shrink-0 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                        </svg>
                                        <span class="sr-only">Increased by</span>
                                        {{ total_contacts.change }}
                                    </div>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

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
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Deals</dt>
                                <dd class="flex items-baseline">
                                    <div class="text-2xl font-semibold text-gray-900">{{ total_deals.count }}</div>
                                    <div class="ml-2 text-sm text-gray-500">
                                        (${{ total_deals.value.toLocaleString() }})
                                    </div>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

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
                                    <div class="text-2xl font-semibold text-gray-900">{{ deals_won_this_month.count }}</div>
                                    <div class="ml-2 text-sm text-gray-500">
                                        (${{ deals_won_this_month.value.toLocaleString() }})
                                    </div>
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
                    <Bar :data="funnelChartData" :options="{ ...chartOptions, indexAxis: 'y' }" />
                </div>
            </div>
        </div>

        <!-- Tables -->
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            <!-- Recent Contacts -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Recent Contacts</h3>
                </div>
                <ul role="list" class="divide-y divide-gray-200">
                    <li v-for="contact in recent_contacts" :key="contact.id" class="p-4 hover:bg-gray-50">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                <span class="inline-block h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center text-sm font-medium text-gray-500">
                                    {{ contact.first_name.charAt(0) }}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ contact.first_name }} {{ contact.last_name }}</p>
                                <p class="text-sm text-gray-500 truncate">{{ contact.email || 'No email' }}</p>
                            </div>
                            <div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ contact.lifecycle_stage }}
                                </span>
                            </div>
                        </div>
                    </li>
                    <li v-if="recent_contacts.length === 0" class="p-4 text-center text-gray-500 text-sm">No recent contacts</li>
                </ul>
            </div>

            <!-- Top Deals -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Top Open Deals</h3>
                </div>
                <ul role="list" class="divide-y divide-gray-200">
                    <li v-for="deal in top_deals" :key="deal.id" class="p-4 hover:bg-gray-50">
                        <div class="flex items-center space-x-4">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ deal.name }}</p>
                                <p class="text-sm text-gray-500 truncate">Closing: {{ deal.close_date || 'N/A' }}</p>
                            </div>
                            <div class="text-sm font-semibold text-gray-900">
                                ${{ parseFloat(deal.amount || 0).toLocaleString() }}
                            </div>
                        </div>
                    </li>
                    <li v-if="top_deals.length === 0" class="p-4 text-center text-gray-500 text-sm">No open deals</li>
                </ul>
            </div>
        </div>
    </AppLayout>
</template>
