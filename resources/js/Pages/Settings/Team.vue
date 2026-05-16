<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({ team: Object, members: Array });

const teamForm = useForm({ name: props.team?.name ?? '' });
const createForm = useForm({ name: '' });

function saveTeam() {
    if (props.team) {
        teamForm.patch(route('app.teams.update', props.team.id));
    } else {
        createForm.post(route('app.teams.store'));
    }
}
</script>

<template>
    <Head title="Team Settings" />
    <AppLayout>
        <div class="max-w-3xl mx-auto space-y-6">
            <h1 class="text-2xl font-semibold text-gray-900">Team Settings</h1>

            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">{{ team ? 'Team Info' : 'Create Team' }}</h2>
                <form @submit.prevent="saveTeam" class="flex gap-3">
                    <input v-model="teamForm.name" required placeholder="Team name" class="flex-1 border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                    <button type="submit" :disabled="teamForm.processing" class="bg-primary text-white px-5 py-2 rounded-md text-sm font-medium hover:bg-orange-600 disabled:opacity-50 transition-colors">
                        {{ team ? 'Save' : 'Create' }}
                    </button>
                </form>
            </div>

            <div v-if="team && members.length > 0" class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Members ({{ members.length }})</h2>
                <div class="space-y-3">
                    <div v-for="member in members" :key="member.id" class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <img :src="`https://ui-avatars.com/api/?name=${member.name}&background=FF7A59&color=fff&size=36`" class="h-9 w-9 rounded-full" />
                            <div>
                                <p class="text-sm font-medium text-gray-800">{{ member.name }}</p>
                                <p class="text-xs text-gray-500">{{ member.email }}</p>
                            </div>
                        </div>
                        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">{{ member.role }}</span>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
