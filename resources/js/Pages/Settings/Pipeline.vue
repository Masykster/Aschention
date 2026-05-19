<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';

const props = defineProps({ pipelines: Array });

const createForm = useForm({ name: '' });
const stageForm = useForm({ name: '', probability: 20, color: '#6B7280', order: 0 });

const editingPipeline = ref(null);
const addingStage = ref(null);
const deletingPipeline = ref(null);

function createPipeline() {
    createForm.post(route('app.settings.pipelines.store'), {
        preserveScroll: true,
        onSuccess: () => createForm.reset(),
    });
}

function deletePipeline() {
    if (!deletingPipeline.value) return;
    router.delete(route('app.settings.pipelines.destroy', deletingPipeline.value), {
        preserveScroll: true,
        onSuccess: () => { deletingPipeline.value = null; },
    });
}

function addStage(pipelineId) {
    stageForm.transform(data => ({
        ...data,
        pipeline_id: pipelineId,
        order: (props.pipelines.find(p => p.id === pipelineId)?.stages?.length || 0) + 1,
    })).post(route('app.settings.pipelines.stages.store', pipelineId), {
        preserveScroll: true,
        onSuccess: () => {
            stageForm.reset();
            addingStage.value = null;
        },
    });
}

function deleteStage(stageId) {
    if (confirm('Delete stage?')) {
        router.delete(route('app.settings.pipelines.stages.destroy', stageId), { preserveScroll: true });
    }
}

function moveStage(pipelineId, stageId, direction) {
    router.patch(route('app.settings.pipelines.stages.reorder', stageId), { direction }, { preserveScroll: true });
}
</script>

<template>
    <Head title="Pipeline Settings" />
    <AppLayout>
        <div class="max-w-3xl mx-auto space-y-6">
            <h1 class="text-2xl font-semibold text-gray-900">Pipeline Settings</h1>

            <!-- Create Pipeline -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">New Pipeline</h2>
                <form @submit.prevent="createPipeline" class="flex gap-3">
                    <input v-model="createForm.name" required placeholder="Pipeline name" class="flex-1 border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-orange-500 focus:border-orange-500" />
                    <button type="submit" :disabled="createForm.processing" class="bg-orange-600 text-white px-5 py-2 rounded-md text-sm font-medium hover:bg-orange-700 disabled:opacity-50 transition-colors">
                        Create
                    </button>
                </form>
            </div>

            <!-- Pipeline Cards -->
            <div v-for="pipeline in pipelines" :key="pipeline.id" class="bg-white shadow rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <h2 class="text-lg font-medium text-gray-900">{{ pipeline.name }}</h2>
                        <span v-if="pipeline.is_default" class="text-xs bg-orange-100 text-orange-700 px-2 py-0.5 rounded-full font-medium">Default</span>
                    </div>
                    <div class="flex gap-2">
                        <button @click="addingStage = addingStage === pipeline.id ? null : pipeline.id" class="text-xs text-orange-600 hover:underline">
                            {{ addingStage === pipeline.id ? 'Cancel' : '+ Add Stage' }}
                        </button>
                        <button @click="deletingPipeline = pipeline.id" class="text-xs text-red-500 hover:underline">Delete</button>
                    </div>
                </div>

                <!-- Add Stage Form -->
                <div v-if="addingStage === pipeline.id" class="mb-4 p-3 bg-gray-50 rounded-lg">
                    <form @submit.prevent="addStage(pipeline.id)" class="flex flex-wrap gap-3 items-end">
                        <div class="flex-1 min-w-32">
                            <label class="text-xs text-gray-500">Name</label>
                            <input v-model="stageForm.name" required placeholder="e.g. Qualified" class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:ring-orange-500 focus:border-orange-500" />
                        </div>
                        <div class="w-24">
                            <label class="text-xs text-gray-500">Probability %</label>
                            <input v-model="stageForm.probability" type="number" min="0" max="100" class="w-full border border-gray-300 rounded-md px-3 py-1.5 text-sm focus:ring-orange-500 focus:border-orange-500" />
                        </div>
                        <div class="w-16">
                            <label class="text-xs text-gray-500">Color</label>
                            <input v-model="stageForm.color" type="color" class="h-8 w-full border border-gray-300 rounded-md cursor-pointer" />
                        </div>
                        <button type="submit" :disabled="stageForm.processing" class="bg-orange-600 text-white px-4 py-1.5 rounded-md text-sm font-medium hover:bg-orange-700 disabled:opacity-50 transition-colors">
                            Add
                        </button>
                    </form>
                </div>

                <!-- Stages List -->
                <div v-if="pipeline.stages && pipeline.stages.length > 0" class="space-y-2">
                    <div v-for="(stage, idx) in pipeline.stages" :key="stage.id" class="flex items-center gap-3 py-2 px-3 bg-gray-50 rounded-lg">
                        <div class="h-4 w-4 rounded-full flex-shrink-0" :style="{ backgroundColor: stage.color || '#6B7280' }"></div>
                        <span class="text-sm font-medium text-gray-800 flex-1">{{ stage.name }}</span>
                        <span class="text-xs text-gray-500">{{ stage.probability }}%</span>
                        <span v-if="stage.is_won" class="text-xs bg-green-100 text-green-700 px-1.5 py-0.5 rounded">Won</span>
                        <span v-if="stage.is_lost" class="text-xs bg-red-100 text-red-700 px-1.5 py-0.5 rounded">Lost</span>
                        <div class="flex gap-1">
                            <button v-if="idx > 0" @click="moveStage(pipeline.id, stage.id, 'up')" class="text-xs text-gray-400 hover:text-gray-700">↑</button>
                            <button v-if="idx < pipeline.stages.length - 1" @click="moveStage(pipeline.id, stage.id, 'down')" class="text-xs text-gray-400 hover:text-gray-700">↓</button>
                        </div>
                        <button @click="deleteStage(stage.id)" class="text-xs text-red-400 hover:text-red-600">×</button>
                    </div>
                </div>
                <p v-else class="text-sm text-gray-400 text-center py-4">No stages yet</p>
            </div>

            <div v-if="pipelines.length === 0" class="bg-white shadow rounded-lg p-12 text-center text-gray-400 text-sm">
                No pipelines yet.
            </div>
        </div>

        <ConfirmDialog
            :show="!!deletingPipeline"
            title="Delete Pipeline?"
            message="All stages will be removed. Deals in this pipeline won't be deleted but will lose their stage."
            confirm-label="Delete"
            @confirm="deletePipeline"
            @cancel="deletingPipeline = null"
        />
    </AppLayout>
</template>
