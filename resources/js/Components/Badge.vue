<script setup>
const props = defineProps({
  variant: {
    type: String,
    required: true,
    validator: (v) => ['lifecycle', 'deal_status', 'activity_type', 'role', 'task_status', 'task_priority'].includes(v),
  },
  value: { type: String, required: true },
});

const colorMap = {
  lifecycle: {
    subscriber: 'bg-slate-100 text-slate-700',
    lead: 'bg-blue-100 text-blue-700',
    mql: 'bg-violet-100 text-violet-700',
    sql: 'bg-indigo-100 text-indigo-700',
    opportunity: 'bg-amber-100 text-amber-700',
    customer: 'bg-green-100 text-green-700',
    evangelist: 'bg-pink-100 text-pink-700',
  },
  deal_status: {
    open: 'bg-blue-100 text-blue-700',
    won: 'bg-green-100 text-green-700',
    lost: 'bg-red-100 text-red-700',
  },
  activity_type: {
    call: 'bg-cyan-100 text-cyan-700',
    email: 'bg-purple-100 text-purple-700',
    task: 'bg-amber-100 text-amber-700',
    note: 'bg-gray-100 text-gray-700',
    meeting: 'bg-indigo-100 text-indigo-700',
  },
  role: {
    admin: 'bg-violet-100 text-violet-700',
    manager: 'bg-blue-100 text-blue-700',
    sales_user: 'bg-slate-100 text-slate-700',
  },
  task_status: {
    todo: 'bg-slate-100 text-slate-500',
    backlog: 'bg-slate-100 text-slate-400',
    in_progress: 'bg-blue-100 text-blue-500',
    done: 'bg-green-100 text-green-500',
  },
  task_priority: {
    low: 'bg-slate-100 text-slate-500',
    medium: 'bg-amber-100 text-amber-500',
    high: 'bg-orange-100 text-orange-500',
  },
};

const formatValue = (val) => {
  if (val === 'sales_user') return 'Sales User';
  if (val === 'in_progress') return 'In Progress';
  return val.replace(/_/g, ' ');
};

const classes = colorMap[props.variant]?.[props.value] || 'bg-gray-100 text-gray-700';
</script>

<template>
  <span :class="[classes, 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium capitalize']">
    {{ formatValue(value) }}
  </span>
</template>
