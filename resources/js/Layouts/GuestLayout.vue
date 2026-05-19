<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen flex bg-white">
        <div class="flex-1 flex flex-col justify-center py-12 px-4 sm:px-6 lg:flex-none lg:px-20 xl:px-24">
            <div class="mx-auto w-full max-w-sm lg:w-96">
                <div>
                    <Link href="/" class="flex items-center gap-3">
                        <ApplicationLogo class="h-10 w-auto" />
                        <span class="text-2xl font-bold text-gray-900 tracking-tight">Aschention</span>
                    </Link>
                </div>

                <div class="mt-10">
                    <div class="bg-white">
                        <slot />
                    </div>
                </div>
            </div>
        </div>
        <div class="relative hidden w-0 flex-1 lg:block bg-gray-900">
            <div class="absolute inset-0 bg-gradient-to-br from-orange-600 via-orange-800 to-gray-900 opacity-90"></div>
            <!-- Abstract pattern overlay -->
            <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.15) 1px, transparent 0); background-size: 32px 32px;"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900/90 via-gray-900/20 to-transparent"></div>
            <div class="absolute bottom-16 left-16 right-16 text-white max-w-2xl">
                <h1 class="text-4xl font-bold mb-4 tracking-tight">Accelerate your sales pipeline.</h1>
                <p class="text-lg text-gray-200">The all-in-one CRM built for modern teams. Manage contacts, track deals, and close faster with Aschention.</p>
            </div>
        </div>
    </div>
</template>
