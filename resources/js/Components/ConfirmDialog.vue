<script setup>
const props = defineProps({
    show: { type: Boolean, default: false },
    title: { type: String, default: 'Are you sure?' },
    message: { type: String, default: 'This action cannot be undone.' },
    confirmLabel: { type: String, default: 'Confirm' },
    cancelLabel: { type: String, default: 'Cancel' },
    variant: { type: String, default: 'danger' }, // danger, warning, info
    processing: { type: Boolean, default: false },
});

const emit = defineEmits(['confirm', 'cancel']);

const variantStyles = {
    danger: {
        icon: 'text-red-500 bg-red-100',
        button: 'bg-red-600 hover:bg-red-700 focus:ring-red-500',
    },
    warning: {
        icon: 'text-yellow-500 bg-yellow-100',
        button: 'bg-yellow-600 hover:bg-yellow-700 focus:ring-yellow-500',
    },
    info: {
        icon: 'text-blue-500 bg-blue-100',
        button: 'bg-blue-600 hover:bg-blue-700 focus:ring-blue-500',
    },
};

const style = variantStyles[props.variant] || variantStyles.danger;
</script>

<template>
    <Teleport to="body">
        <Transition leave-active-class="duration-200">
            <div v-show="show" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <!-- Backdrop -->
                <Transition
                    enter-active-class="ease-out duration-300"
                    enter-from-class="opacity-0"
                    enter-to-class="opacity-100"
                    leave-active-class="ease-in duration-200"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div v-show="show" class="fixed inset-0 bg-black/50 transition-opacity" @click="emit('cancel')" />
                </Transition>

                <!-- Dialog -->
                <Transition
                    enter-active-class="ease-out duration-300"
                    enter-from-class="opacity-0 scale-95"
                    enter-to-class="opacity-100 scale-100"
                    leave-active-class="ease-in duration-200"
                    leave-from-class="opacity-100 scale-100"
                    leave-to-class="opacity-0 scale-95"
                >
                    <div v-show="show" class="relative bg-white rounded-lg shadow-xl max-w-md w-full p-6">
                        <div class="flex items-start gap-4">
                            <!-- Icon -->
                            <div :class="['flex-shrink-0 h-10 w-10 rounded-full flex items-center justify-center', style.icon]">
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                                </svg>
                            </div>

                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-gray-900">{{ title }}</h3>
                                <p class="mt-1 text-sm text-gray-500">
                                    <slot>{{ message }}</slot>
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end gap-3">
                            <button
                                @click="emit('cancel')"
                                :disabled="processing"
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors disabled:opacity-50"
                            >
                                {{ cancelLabel }}
                            </button>
                            <button
                                @click="emit('confirm')"
                                :disabled="processing"
                                :class="['px-4 py-2 text-sm font-medium text-white rounded-md transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50', style.button]"
                            >
                                {{ processing ? 'Processing…' : confirmLabel }}
                            </button>
                        </div>
                    </div>
                </Transition>
            </div>
        </Transition>
    </Teleport>
</template>
