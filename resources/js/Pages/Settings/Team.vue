<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import AvatarInitials from '@/Components/AvatarInitials.vue';
import ConfirmDialog from '@/Components/ConfirmDialog.vue';

defineOptions({ layout: AppLayout });

const props = defineProps({
    team: Object,
    members: Array,
    currentUserId: Number,
    currentUserRole: String,
});

const showInvite = ref(false);
const removingUser = ref(null);

const roleLabels = {
    admin: 'Admin',
    manager: 'Manager',
    sales_user: 'Sales User',
};

const roleColors = {
    admin: 'bg-red-50 text-red-700 border-red-200',
    manager: 'bg-blue-50 text-blue-700 border-blue-200',
    sales_user: 'bg-gray-50 text-gray-700 border-gray-200',
};

const roleIcons = {
    admin: '🛡️',
    manager: '🏢',
    sales_user: '👤',
};

// Available roles for invite depend on current user
const availableInviteRoles = props.currentUserRole === 'admin'
    ? ['admin', 'manager', 'sales_user']
    : ['sales_user'];

const inviteForm = useForm({
    name: '',
    email: '',
    role: 'sales_user',
});

function invite() {
    inviteForm.post(route('app.settings.team.invite'), {
        preserveScroll: true,
        onSuccess: () => {
            inviteForm.reset();
            showInvite.value = false;
        },
    });
}

function changeRole(userId, newRole) {
    router.patch(route('app.settings.team.role', userId), { role: newRole }, { preserveScroll: true });
}

function confirmRemove() {
    if (!removingUser.value) return;
    router.delete(route('app.settings.team.remove', removingUser.value), {
        preserveScroll: true,
        onSuccess: () => { removingUser.value = null; },
    });
}

const isAdmin = props.currentUserRole === 'admin';
const isManagerOrAbove = ['admin', 'manager'].includes(props.currentUserRole);
</script>

<template>
    <Head title="Team Settings" />

    <div class="max-w-3xl mx-auto space-y-6 pb-10">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Team Settings</h1>
                <p class="text-sm text-gray-500 mt-1">Manage team members and roles.</p>
            </div>
            <button v-if="isManagerOrAbove" @click="showInvite = !showInvite"
                class="inline-flex items-center px-4 py-2.5 bg-primary text-white text-sm font-semibold rounded-lg shadow-sm hover:bg-orange-700 hover:shadow transition-all duration-200">
                {{ showInvite ? 'Cancel' : '+ Invite Member' }}
            </button>
        </div>

        <!-- Invite Form -->
        <Transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0 -translate-y-2"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-2"
        >
            <div v-if="showInvite" class="bg-white shadow-sm border border-gray-100 rounded-xl p-6">
                <h3 class="font-medium text-gray-800 mb-4">Invite Team Member</h3>
                <form @submit.prevent="invite" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Name *</label>
                            <input v-model="inviteForm.name" required placeholder="John Doe" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                            <p v-if="inviteForm.errors.name" class="text-xs text-red-500 mt-1">{{ inviteForm.errors.name }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Email *</label>
                            <input v-model="inviteForm.email" type="email" required placeholder="john@company.com" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                            <p v-if="inviteForm.errors.email" class="text-xs text-red-500 mt-1">{{ inviteForm.errors.email }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">Role *</label>
                            <select v-model="inviteForm.role" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-primary focus:border-primary">
                                <option v-for="r in availableInviteRoles" :key="r" :value="r">{{ roleIcons[r] }} {{ roleLabels[r] }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" :disabled="inviteForm.processing" class="bg-primary text-white text-sm px-5 py-2 rounded-lg hover:bg-orange-600 disabled:opacity-50 transition-colors font-medium">
                            Send Invite
                        </button>
                    </div>
                </form>
            </div>
        </Transition>

        <!-- Members List -->
        <div class="bg-white shadow-sm border border-gray-100 rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="text-lg font-bold text-gray-900">Members ({{ members.length }})</h2>
            </div>
            <div class="divide-y divide-gray-100">
                <div v-for="member in members" :key="member.id" class="px-6 py-4 flex items-center justify-between hover:bg-gray-50/50 transition-colors">
                    <div class="flex items-center gap-4">
                        <AvatarInitials :name="member.name" size="md" />
                        <div>
                            <p class="text-sm font-semibold text-gray-900">
                                {{ member.name }}
                                <span v-if="member.id === currentUserId" class="text-xs text-gray-400 font-normal ml-1">(you)</span>
                            </p>
                            <p class="text-xs text-gray-500">{{ member.email }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <!-- Role Display or Dropdown -->
                        <template v-if="isAdmin && member.id !== currentUserId && member.role !== 'admin'">
                            <select
                                :value="member.role"
                                @change="changeRole(member.id, $event.target.value)"
                                class="text-xs border border-gray-200 rounded-lg px-3 py-1.5 bg-white font-medium focus:ring-primary focus:border-primary"
                            >
                                <option value="manager">🏢 Manager</option>
                                <option value="sales_user">👤 Sales User</option>
                            </select>
                        </template>
                        <template v-else>
                            <span :class="['text-xs font-semibold px-3 py-1.5 rounded-lg border', roleColors[member.role]]">
                                {{ roleIcons[member.role] }} {{ roleLabels[member.role] }}
                            </span>
                        </template>

                        <!-- Remove Button -->
                        <button
                            v-if="isManagerOrAbove && member.id !== currentUserId && member.role !== 'admin'"
                            @click="removingUser = member.id"
                            class="text-xs text-red-500 hover:text-red-700 hover:underline font-medium"
                        >
                            Remove
                        </button>
                    </div>
                </div>
            </div>
            <div v-if="members.length === 0" class="px-6 py-12 text-center text-gray-400 text-sm">
                No team members yet.
            </div>
        </div>

        <!-- Role Legend -->
        <div class="bg-white shadow-sm border border-gray-100 rounded-xl p-6">
            <h3 class="text-sm font-bold text-gray-800 mb-3">Role Permissions</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs text-gray-600">
                <div class="space-y-1.5">
                    <p class="font-semibold text-gray-800">🛡️ Admin</p>
                    <p>Full access to all modules</p>
                    <p>Manage users, roles & settings</p>
                    <p>Hard delete records</p>
                </div>
                <div class="space-y-1.5">
                    <p class="font-semibold text-gray-800">🏢 Manager</p>
                    <p>Manage contacts, deals & tasks</p>
                    <p>Access settings & reports</p>
                    <p>Invite sales users</p>
                </div>
                <div class="space-y-1.5">
                    <p class="font-semibold text-gray-800">👤 Sales User</p>
                    <p>Create contacts, deals & tasks</p>
                    <p>View own records only</p>
                    <p>No settings access</p>
                </div>
            </div>
        </div>
    </div>

    <ConfirmDialog
        :show="!!removingUser"
        title="Remove Team Member?"
        message="This user will be removed from the team and lose all role permissions. Their records will not be deleted."
        confirm-label="Remove"
        @confirm="confirmRemove"
        @cancel="removingUser = null"
    />
</template>
