<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

// Lucide icons
import {
    LayoutDashboard,
    BookOpen,
    Layers
} from 'lucide-vue-next'

const user = usePage().props.auth.user

// 🔥 FIX: normalizează URL-ul pentru a evita blocarea paginilor admin
const current = computed(() => {
    const url = usePage().url || ''
    return url.startsWith('/') ? url : '/' + url
})
</script>

<template>
    <div class="flex min-h-screen bg-gradient-to-br from-purple-900 via-purple-800 to-purple-700 text-white">

        <!-- SIDEBAR PREMIUM -->
        <aside class="w-72 bg-white/10 backdrop-blur-xl border-r border-purple-300/20 shadow-2xl hidden md:flex flex-col">

            <!-- LOGO -->
            <div class="p-6 border-b border-purple-300/20">
                <h1 class="text-3xl font-extrabold tracking-wide text-purple-200 drop-shadow-lg">
                    Admin Panel
                </h1>
            </div>

            <!-- NAVIGATION -->
            <nav class="p-4 space-y-2 flex-1">

                <!-- DASHBOARD -->
                <Link
                    :href="route('dashboard')"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition group"
                    :class="current.startsWith('/dashboard')
                        ? 'bg-purple-600 text-white shadow-lg'
                        : 'hover:bg-purple-500/40 text-purple-200'"
                >
                    <LayoutDashboard class="w-5 h-5 group-hover:scale-110 transition" />
                    <span class="font-semibold">Dashboard</span>
                </Link>

                <!-- CURSURI -->
                <Link
                    :href="route('admin.courses.index')"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition group"
                    :class="current.startsWith('/admin/courses')
                        ? 'bg-purple-600 text-white shadow-lg'
                        : 'hover:bg-purple-500/40 text-purple-200'"
                >
                    <BookOpen class="w-5 h-5 group-hover:scale-110 transition" />
                    <span class="font-semibold">Cursuri</span>
                </Link>

                <!-- MODULE (disabled) -->
                <div
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-purple-300/40 cursor-not-allowed bg-purple-500/10"
                >
                    <Layers class="w-5 h-5" />
                    <span class="font-semibold">Module</span>
                </div>

            </nav>

            <!-- FOOTER USER -->
            <div class="p-4 border-t border-purple-300/20 flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-purple-600 text-white flex items-center justify-center font-bold text-lg shadow-lg">
                    {{ user.name.charAt(0).toUpperCase() }}
                </div>
                <div>
                    <div class="font-semibold text-purple-100">{{ user.name }}</div>
                    <div class="text-sm text-purple-300 capitalize">{{ user.role }}</div>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="flex-1 flex flex-col">

            <!-- TOPBAR PREMIUM -->
            <header class="bg-white/10 backdrop-blur-xl border-b border-purple-300/20 px-6 py-4 flex items-center justify-between shadow-lg">
                <h2 class="text-xl font-semibold text-purple-100 drop-shadow">
                    Admin Dashboard
                </h2>

                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="px-5 py-2 bg-red-600 text-white rounded-xl hover:bg-red-700 transition shadow-lg"
                >
                    Logout
                </Link>
            </header>

            <!-- PAGE CONTENT -->
            <main class="p-8">
                <slot />
            </main>

        </div>

    </div>
</template>