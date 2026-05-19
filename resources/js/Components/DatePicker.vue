<script setup>
import { ref, onMounted, onBeforeUnmount, watch } from 'vue';
import flatpickr from 'flatpickr';
import 'flatpickr/dist/flatpickr.css';

const props = defineProps({
  modelValue: {
    type: [String, Date],
    default: null
  },
  config: {
    type: Object,
    default: () => ({})
  },
  placeholder: {
    type: String,
    default: 'Select date'
  }
});

const emit = defineEmits(['update:modelValue']);
const input = ref(null);
let fp = null;

onMounted(() => {
  fp = flatpickr(input.value, {
    ...props.config,
    defaultDate: props.modelValue,
    onChange: (selectedDates, dateStr) => {
      emit('update:modelValue', dateStr);
    }
  });
});

watch(() => props.modelValue, (newValue) => {
  if (fp && newValue !== input.value.value) {
    fp.setDate(newValue);
  }
});

onBeforeUnmount(() => {
  if (fp) {
    fp.destroy();
  }
});
</script>

<template>
  <div class="relative">
    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
      <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
      </svg>
    </div>
    <input 
      ref="input"
      type="text"
      class="border-gray-300 focus:border-orange-500 focus:ring-orange-500 rounded-md shadow-sm w-full pl-10 sm:text-sm"
      :placeholder="placeholder"
    />
  </div>
</template>
