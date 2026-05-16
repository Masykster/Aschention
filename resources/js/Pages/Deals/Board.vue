<script setup>
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    pipeline: Object,
    pipelines: Array,
});

const draggedDeal = ref(null);
const dragSourceStage = ref(null);

function onDragStart(deal, stageId) {
    draggedDeal.value = deal;
    dragSourceStage.value = stageId;
}

function onDrop(targetStageId) {
    if (!draggedDeal.value || dragSourceStage.value === targetStageId) return;

    router.patch(route('app.deals.stage.update', draggedDeal.value.id), {
        stage_id: targetStageId
    }, {
        preserveScroll: true,
        onSuccess: () => {
            draggedDeal.value = null;
            dragSourceStage.value = null;
        }
    });
}

function stageHeaderColor(stage) {
    if (stage.is_won) return 'border-green-400 bg-green-50';
    if (stage.is_lost) return 'border-red-400 bg-red-50';
    return 'border-gray-200 bg-gray-50';
}

function changePipeline(id) {
    router.get(route('app.pipelines.board', id));
}
</script>

<template>
    <Head :title="`${pipeline.name} Board`" />
    <AppLayout>
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-3">
                <h1 class="text-xl font-semibold text-gray-900">Pipeline Board</h1>
                <select @change="e => changePipeline(e.target.value)" class="border border-gray-300 rounded-md px-3 py-1 text-sm focus:ring-primary focus:border-primary">
                    <option v-for="p in pipelines" :key="p.id" :value="p.id" :selected="p.id === pipeline.id">{{ p.name }}</option>
                </select>
            </div>
            <Link :href="route('app.deals.create')" class="inline-flex items-center px-4 py-2 bg-primary text-white text-sm font-medium rounded-md hover:bg-orange-600 transition-colors">
                + New Deal
            </Link>
        </div>

        <!-- Kanban Board -->
        <div class="flex gap-4 overflow-x-auto pb-4">
            <div
                v-for="stage in pipeline.stages"
                :key="stage.id"
                class="flex-shrink-0 w-72 flex flex-col"
                @dragover.prevent
                @drop="onDrop(stage.id)"
            >
                <!-- Stage Header -->
                <div :class="['border-t-4 rounded-t-lg px-3 py-2', stageHeaderColor(stage)]">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-gray-800">{{ stage.name }}</h3>
                        <div class="text-xs text-gray-500 text-right">
                            <div>{{ stage.deals.length }} deals</div>
                            <div>${{ stage.deals.reduce((sum, d) => sum + parseFloat(d.amount || 0), 0).toLocaleString() }}</div>
                        </div>
                    </div>
                </div>

                <!-- Deal Cards -->
                <div class="flex-1 bg-gray-100 rounded-b-lg p-2 space-y-2 min-h-32">
                    <div
                        v-for="deal in stage.deals"
                        :key="deal.id"
                        draggable="true"
                        @dragstart="onDragStart(deal, stage.id)"
                        class="bg-white rounded-lg shadow-sm p-3 cursor-grab active:cursor-grabbing hover:shadow-md transition-shadow"
                    >
                        <Link :href="route('app.deals.show', deal.id)">
                            <div class="flex items-start justify-between mb-2">
                                <p class="text-sm font-medium text-gray-800 leading-tight hover:text-primary transition-colors">{{ deal.name }}</p>
                                <img
                                    v-if="deal.owner"
                                    :src="`https://ui-avatars.com/api/?name=${deal.owner.name}&size=24&background=FF7A59&color=fff`"
                                    class="h-6 w-6 rounded-full ml-2 flex-shrink-0"
                                    :title="deal.owner.name"
                                />
                            </div>
                            <div class="space-y-1">
                                <p v-if="deal.company" class="text-xs text-gray-500">🏢 {{ deal.company.name }}</p>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-semibold text-gray-800">${{ parseFloat(deal.amount || 0).toLocaleString() }}</span>
                                    <span v-if="deal.close_date" class="text-xs text-gray-400">{{ new Date(deal.close_date).toLocaleDateString() }}</span>
                                </div>
                            </div>
                        </Link>
                    </div>

                    <div v-if="stage.deals.length === 0" class="flex items-center justify-center h-20 text-xs text-gray-400">
                        Drop deals here
                    </div>
                </div>
            </div>

            <div v-if="pipeline.stages.length === 0" class="text-center text-gray-400 text-sm py-20 w-full">
                No stages yet. <Link :href="route('app.pipelines.edit', pipeline.id)" class="text-primary hover:underline">Add stages</Link>
            </div>
        </div>
    </AppLayout>
</template>
