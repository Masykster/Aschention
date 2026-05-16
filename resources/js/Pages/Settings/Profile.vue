<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const user = usePage().props.auth.user;

const profileForm = useForm({
    name: user.name,
    email: user.email,
});

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

function updateProfile() {
    profileForm.patch(route('profile.update'), {
        preserveScroll: true,
    });
}

function updatePassword() {
    passwordForm.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => passwordForm.reset(),
    });
}
</script>

<template>
    <Head title="Profile Settings" />
    <AppLayout>
        <div class="max-w-2xl mx-auto space-y-6">
            <h1 class="text-2xl font-semibold text-gray-900">Profile Settings</h1>

            <!-- Avatar + Profile Info -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Profile Information</h2>
                <div class="flex items-center gap-4 mb-6">
                    <img
                        :src="`https://ui-avatars.com/api/?name=${user.name}&size=80&background=FF7A59&color=fff`"
                        class="h-20 w-20 rounded-full"
                    />
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ user.name }}</p>
                        <p class="text-xs text-gray-500">{{ user.email }}</p>
                    </div>
                </div>

                <form @submit.prevent="updateProfile" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                        <input v-model="profileForm.name" required class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                        <p v-if="profileForm.errors.name" class="text-xs text-red-500 mt-1">{{ profileForm.errors.name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input v-model="profileForm.email" type="email" required class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                        <p v-if="profileForm.errors.email" class="text-xs text-red-500 mt-1">{{ profileForm.errors.email }}</p>
                    </div>
                    <button type="submit" :disabled="profileForm.processing" class="bg-primary text-white px-5 py-2 rounded-md text-sm font-medium hover:bg-orange-600 disabled:opacity-50 transition-colors">
                        {{ profileForm.processing ? 'Saving…' : 'Save Profile' }}
                    </button>
                    <p v-if="profileForm.recentlySuccessful" class="text-xs text-green-600">Saved.</p>
                </form>
            </div>

            <!-- Password -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Change Password</h2>
                <form @submit.prevent="updatePassword" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                        <input v-model="passwordForm.current_password" type="password" required class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                        <p v-if="passwordForm.errors.current_password" class="text-xs text-red-500 mt-1">{{ passwordForm.errors.current_password }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                        <input v-model="passwordForm.password" type="password" required class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                        <p v-if="passwordForm.errors.password" class="text-xs text-red-500 mt-1">{{ passwordForm.errors.password }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                        <input v-model="passwordForm.password_confirmation" type="password" required class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-primary focus:border-primary" />
                    </div>
                    <button type="submit" :disabled="passwordForm.processing" class="bg-primary text-white px-5 py-2 rounded-md text-sm font-medium hover:bg-orange-600 disabled:opacity-50 transition-colors">
                        {{ passwordForm.processing ? 'Updating…' : 'Update Password' }}
                    </button>
                    <p v-if="passwordForm.recentlySuccessful" class="text-xs text-green-600">Password changed.</p>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
