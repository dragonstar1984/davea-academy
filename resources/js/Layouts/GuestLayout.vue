<script setup>
import { Link } from '@inertiajs/vue3'
</script>

<template>
    <div class="min-h-screen flex flex-col">

        <!-- NAVBAR -->
        <nav class="bg-white border-b shadow-sm">
            <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">

                <!-- Logo -->
                <Link href="/" class="text-2xl font-bold text-indigo-600 tracking-tight">
                    MyCourses
                </Link>

                <div class="flex items-center space-x-4">
                    <Link
                        href="/login"
                        class="text-gray-700 hover:text-gray-900 font-medium"
                    >
                        Login
                    </Link>

                    <Link
                        href="/register"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 shadow-sm font-medium"
                    >
                        Register
                    </Link>
                </div>
            </div>
        </nav>

        <!-- PAGE CONTENT -->
        <main class="flex-1">
            <slot />
        </main>

    </div>
</template>