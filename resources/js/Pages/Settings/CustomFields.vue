<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({ fields: Array });

const createForm = useForm({
    entity_type: 'contact',
    name: '',
    key: '',
    type: 'text',
    options: [],
    is_required: false,
    order: 0,
});

const optionInput = ref('');

function addOption() {
    if (optionInput.value.trim()) {
        createForm.options.push(optionInput.value.trim());
        optionInput.value = '';
    }
}

function removeOption(i) {
    createForm.options.splice(i, 1);
}

function submit() {
    createForm.post(route('app.settings.custom-fields.store'), { onSuccess: () => createForm.reset('name', 'key') });
}

function destroy(id) {
    if (confirm('Delete custom field?')) router.delete(route('app.settings.custom-fields.destroy', id));
}

const grouped = () => {
    const g = {};
    for (const f of props.fields) {
        if (!g[f.entity_type]) g[f.entity_type] = [];
        g[f.entity_type].push(f);
    }
    return g;
};
</script>

<template>
    <Head title="Custom Fields" />
    <AppLayout>
        <div class="max-w-3xl mx-auto space-y-6">
            <h1 class="text-2xl font-semibold text-gray-900">Custom Fields</h1>

            <!-- Create -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Add Field</h2>
                <form @submit.prevent="submit" class="space-y-3">
                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="text-xs text-gray-500">Entity</label>
                            <select v-model="createForm.entity_type" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                                <option value="contact">Contact</option>
                                <option value="company">Company</option>
                                <option value="deal">Deal</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Name</label>
                            <input v-model="createForm.name" required placeholder="e.g. LinkedIn URL" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                        </div>
                        <div>
                            <label class="text-xs text-gray-500">Key (slug)</label>
                            <input v-model="createForm.key" required placeholder="e.g. linkedin_url" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-3 items-end">
                        <div>
                            <label class="text-xs text-gray-500">Type</label>
                            <select v-model="createForm.type" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                                <option v-for="t in ['text','number','date','select','checkbox','url']" :key="t" :value="t">{{ t }}</option>
                            </select>
                        </div>
                        <div class="flex items-center gap-2 pt-4">
                            <input v-model="createForm.is_required" id="is_required" type="checkbox" class="rounded text-primary focus:ring-primary" />
                            <label for="is_required" class="text-sm text-gray-600">Required</label>
                        </div>
                        <button type="submit" :disabled="createForm.processing" class="bg-primary text-white px-5 py-2 rounded-md text-sm font-medium hover:bg-orange-600 disabled:opacity-50 transition-colors">Add Field</button>
                    </div>
                    <div v-if="createForm.type === 'select'" class="mt-2">
                        <label class="text-xs text-gray-500">Options</label>
                        <div class="flex gap-2 mt-1">
                            <input v-model="optionInput" placeholder="Add option…" @keydown.enter.prevent="addOption" class="flex-1 border border-gray-300 rounded-md px-3 py-1 text-sm focus:ring-primary focus:border-primary" />
                            <button type="button" @click="addOption" class="px-3 py-1 text-sm bg-gray-100 hover:bg-gray-200 rounded-md">Add</button>
                        </div>
                        <div class="flex flex-wrap gap-2 mt-2">
                            <span v-for="(opt, i) in createForm.options" :key="i" class="flex items-center gap-1 bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">
                                {{ opt }}
                                <button type="button" @click="removeOption(i)" class="text-gray-400 hover:text-red-500">×</button>
                            </span>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Existing Fields -->
            <div v-for="(group, entity) in grouped()" :key="entity" class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4 capitalize">{{ entity }} Fields</h2>
                <div class="space-y-2">
                    <div v-for="field in group" :key="field.id" class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ field.name }}</p>
                            <p class="text-xs text-gray-400">key: {{ field.key }} · type: {{ field.type }}<span v-if="field.is_required"> · required</span></p>
                        </div>
                        <button @click="destroy(field.id)" class="text-xs text-red-500 hover:text-red-700">Delete</button>
                    </div>
                </div>
            </div>

            <div v-if="fields.length === 0" class="bg-white shadow rounded-lg p-12 text-center text-gray-400 text-sm">No custom fields yet.</div>
        </div>
    </AppLayout>
</template>
