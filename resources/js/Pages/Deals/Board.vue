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
    return 'border-gray-200 bg-gray-50/80';
}

function changePipeline(id) {
    router.get(route('app.deals.board', { pipeline_id: id }));
}
</script>

<template>
    <Head :title="`${pipeline.name} Board`" />
    <AppLayout>
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-4">
                <h1 class="text-2xl font-semibold text-gray-900">Pipeline Board</h1>
                <select @change="e => changePipeline(e.target.value)" class="border border-gray-300 rounded-lg px-4 py-2 text-sm font-medium text-gray-700 bg-white shadow-sm focus:ring-orange-500 focus:border-orange-500 transition-shadow">
                    <option v-for="p in pipelines" :key="p.id" :value="p.id" :selected="p.id === pipeline.id">{{ p.name }}</option>
                </select>
            </div>
            <Link :href="route('app.deals.create')" class="inline-flex items-center px-4 py-2.5 bg-orange-600 text-white text-sm font-semibold rounded-lg shadow-sm hover:bg-orange-700 hover:shadow transition-all duration-200">
                + New Deal
            </Link>
        </div>

        <div class="flex gap-5 overflow-x-auto pb-6 pt-2 h-[calc(100vh-180px)] items-start">
            <div
                v-for="stage in pipeline.stages"
                :key="stage.id"
                class="flex-shrink-0 w-80 flex flex-col max-h-full bg-gray-100/50 rounded-xl border border-gray-100 shadow-sm"
                @dragover.prevent
                @drop="onDrop(stage.id)"
            >
                <div :class="['border-t-4 rounded-t-xl px-4 py-3 shadow-sm', stageHeaderColor(stage)]">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider">{{ stage.name }}</h3>
                        <div class="text-xs font-medium text-gray-500 text-right bg-white/60 px-2 py-1 rounded-md">
                            <div>{{ stage.deals.length }} deals</div>
                            <div class="text-gray-900 font-bold">${{ stage.deals.reduce((sum, d) => sum + parseFloat(d.amount || 0), 0).toLocaleString() }}</div>
                        </div>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto p-3 space-y-3 min-h-[150px]">
                    <div
                        v-for="deal in stage.deals"
                        :key="deal.id"
                        draggable="true"
                        @dragstart="onDragStart(deal, stage.id)"
                        class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 cursor-grab active:cursor-grabbing hover:shadow-md hover:border-orange-200 transition-all duration-200"
                    >
                        <Link :href="route('app.deals.show', deal.id)">
                            <div class="flex items-start justify-between mb-3">
                                <p class="text-sm font-bold text-gray-900 leading-tight hover:text-orange-600 transition-colors">{{ deal.name }}</p>
                                <img
                                    v-if="deal.owner"
                                    :src="`https://ui-avatars.com/api/?name=${deal.owner.name}&size=24&background=ea580c&color=fff`"
                                    class="h-7 w-7 rounded-full ml-3 flex-shrink-0 ring-2 ring-white shadow-sm"
                                    :title="deal.owner.name"
                                />
                            </div>
                            <div class="space-y-2">
                                <p v-if="deal.company" class="text-xs font-medium text-gray-500 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                                    {{ deal.company.name }}
                                </p>
                                <div class="flex items-center justify-between mt-2 pt-2 border-t border-gray-50">
                                    <span class="text-sm font-bold text-green-700 bg-green-50 px-2 py-0.5 rounded">${{ parseFloat(deal.amount || 0).toLocaleString() }}</span>
                                    <span v-if="deal.close_date" class="text-xs font-medium text-gray-400 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                        {{ new Date(deal.close_date).toLocaleDateString() }}
                                    </span>
                                </div>
                            </div>
                        </Link>
                    </div>

                    <div v-if="stage.deals.length === 0" class="flex items-center justify-center h-24 text-sm font-medium text-gray-400 border-2 border-dashed border-gray-200 rounded-xl bg-gray-50/50">
                        Drop deals here
                    </div>
                </div>
            </div>

            <div v-if="pipeline.stages.length === 0" class="text-center bg-white border border-gray-200 rounded-xl shadow-sm text-gray-500 text-sm py-16 w-full max-w-md mx-auto mt-10">
                No stages yet. <Link :href="route('app.pipelines.edit', pipeline.id)" class="text-orange-600 font-semibold hover:underline">Add stages</Link>
            </div>
        </div>
    </AppLayout>
</template>