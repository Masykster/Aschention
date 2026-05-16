<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({ tags: Array });

const createForm = useForm({ name: '', color: '#FF7A59' });
function submit() {
    createForm.post(route('app.tags.store'), { onSuccess: () => createForm.reset('name') });
}

function destroy(id) {
    if (confirm('Delete tag?')) router.delete(route('app.tags.destroy', id));
}
</script>

<template>
    <Head title="Tags" />
    <AppLayout>
        <div class="max-w-2xl mx-auto space-y-6">
            <h1 class="text-2xl font-semibold text-gray-900">Tags</h1>

            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">New Tag</h2>
                <form @submit.prevent="submit" class="flex gap-3 items-end">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                        <input v-model="createForm.name" required placeholder="e.g. VIP" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Color</label>
                        <input v-model="createForm.color" type="color" class="h-9 w-16 border border-gray-300 rounded-md cursor-pointer" />
                    </div>
                    <button type="submit" :disabled="createForm.processing" class="bg-primary text-white px-5 py-2 rounded-md text-sm font-medium hover:bg-orange-600 disabled:opacity-50 transition-colors">Create</button>
                </form>
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Existing Tags</h2>
                <div v-if="tags.length === 0" class="text-sm text-gray-400 text-center py-4">No tags yet.</div>
                <div class="flex flex-wrap gap-2">
                    <div v-for="tag in tags" :key="tag.id" class="flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-medium text-white" :style="{ backgroundColor: tag.color || '#6B7280' }">
                        {{ tag.name }}
                        <button @click="destroy(tag.id)" class="ml-1 text-white/70 hover:text-white text-xs font-bold leading-none">×</button>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
