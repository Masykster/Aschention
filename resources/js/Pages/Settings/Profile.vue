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
    profileForm.patch(route('app.settings.profile.update'), {
        preserveScroll: true,
    });
}

function updatePassword() {
    passwordForm.put(route('app.settings.password'), {
        preserveScroll: true,
        onSuccess: () => passwordForm.reset(),
    });
}
</script>

<template>
    <Head title="Profile Settings" />
    <AppLayout>
        <div class="max-w-3xl mx-auto space-y-6 lg:space-y-8 pb-10">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Profile Settings</h1>
                <p class="text-sm text-gray-500 mt-1">Manage your personal information and security.</p>
            </div>

            <div class="bg-white shadow-sm border border-gray-100 rounded-xl p-6 lg:p-8">
                <h2 class="text-lg font-bold text-gray-900 mb-6">Profile Information</h2>
                <div class="flex items-center gap-5 mb-8 pb-6 border-b border-gray-100">
                    <div class="relative">
                        <img
                            :src="`https://ui-avatars.com/api/?name=${user.name}&size=80&background=ea580c&color=fff`"
                            class="h-20 w-20 rounded-full ring-4 ring-orange-50 shadow-sm"
                        />
                    </div>
                    <div>
                        <p class="text-lg font-bold text-gray-900">{{ user.name }}</p>
                        <p class="text-sm font-medium text-gray-500">{{ user.email }}</p>
                    </div>
                </div>

                <form @submit.prevent="updateProfile" class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Name</label>
                        <input v-model="profileForm.name" required class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" />
                        <p v-if="profileForm.errors.name" class="text-xs font-medium text-red-500 mt-1.5">{{ profileForm.errors.name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Email</label>
                        <input v-model="profileForm.email" type="email" required class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" />
                        <p v-if="profileForm.errors.email" class="text-xs font-medium text-red-500 mt-1.5">{{ profileForm.errors.email }}</p>
                    </div>
                    <div class="pt-2 flex items-center gap-4">
                        <button type="submit" :disabled="profileForm.processing" class="inline-flex items-center justify-center bg-orange-600 text-white px-5 py-2.5 rounded-lg text-sm font-bold shadow-sm hover:bg-orange-700 hover:shadow disabled:opacity-50 transition-all duration-200">
                            {{ profileForm.processing ? 'Saving…' : 'Save Profile' }}
                        </button>
                        <Transition enter-active-class="transition ease-out duration-300" enter-from-class="opacity-0 translate-y-1" enter-to-class="opacity-100 translate-y-0" leave-active-class="transition ease-in duration-200" leave-from-class="opacity-100" leave-to-class="opacity-0">
                            <p v-if="profileForm.recentlySuccessful" class="text-sm font-bold text-green-600 bg-green-50 px-3 py-1.5 rounded-md">✓ Saved successfully</p>
                        </Transition>
                    </div>
                </form>
            </div>

            <div class="bg-white shadow-sm border border-gray-100 rounded-xl p-6 lg:p-8">
                <h2 class="text-lg font-bold text-gray-900 mb-6">Change Password</h2>
                <form @submit.prevent="updatePassword" class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Current Password</label>
                        <input v-model="passwordForm.current_password" type="password" required class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" />
                        <p v-if="passwordForm.errors.current_password" class="text-xs font-medium text-red-500 mt-1.5">{{ passwordForm.errors.current_password }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">New Password</label>
                        <input v-model="passwordForm.password" type="password" required class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" />
                        <p v-if="passwordForm.errors.password" class="text-xs font-medium text-red-500 mt-1.5">{{ passwordForm.errors.password }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Confirm Password</label>
                        <input v-model="passwordForm.password_confirmation" type="password" required class="w-full border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-orange-500 focus:border-orange-500 transition-all shadow-sm" />
                    </div>
                    <div class="pt-2 flex items-center gap-4">
                        <button type="submit" :disabled="passwordForm.processing" class="inline-flex items-center justify-center bg-gray-900 text-white px-5 py-2.5 rounded-lg text-sm font-bold shadow-sm hover:bg-gray-800 hover:shadow disabled:opacity-50 transition-all duration-200">
                            {{ passwordForm.processing ? 'Updating…' : 'Update Password' }}
                        </button>
                        <Transition enter-active-class="transition ease-out duration-300" enter-from-class="opacity-0 translate-y-1" enter-to-class="opacity-100 translate-y-0" leave-active-class="transition ease-in duration-200" leave-from-class="opacity-100" leave-to-class="opacity-0">
                            <p v-if="passwordForm.recentlySuccessful" class="text-sm font-bold text-green-600 bg-green-50 px-3 py-1.5 rounded-md">✓ Password changed</p>
                        </Transition>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>