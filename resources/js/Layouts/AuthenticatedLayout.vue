<script setup>
import { ref } from 'vue'
import ApplicationLogo from '@/Components/ApplicationLogo.vue'
import Dropdown from '@/Components/Dropdown.vue'
import DropdownLink from '@/Components/DropdownLink.vue'
import NavLink from '@/Components/NavLink.vue'
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue'
import { Link, usePage } from '@inertiajs/vue3'

const showingNavigationDropdown = ref(false)
const user = usePage().props.auth.user

const logout = async () => {
    await fetch(route('logout'), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
        },
    })

    window.location.href = '/'
}
</script>

<template>
    <div class="min-h-screen bg-gray-100 flex">

        <!-- SIDEBAR DOAR PENTRU ADMIN -->
        <aside
            v-if="user.role === 'admin'"
            class="hidden md:flex w-64 bg-white border-r shadow-sm flex-col"
        >
            <div class="p-6 border-b flex items-center space-x-3">
                <ApplicationLogo class="h-10 w-auto text-blue-600" />
                <h1 class="text-2xl font-bold text-blue-600">Admin Panel</h1>
            </div>

            <nav class="flex-1 p-4 space-y-2">

                <NavLink
                    :href="route('dashboard')"
                    :active="route().current('dashboard')"
                    class="block px-4 py-2 rounded-lg hover:bg-gray-100 font-medium"
                >
                    Dashboard
                </NavLink>

                <NavLink
                    v-if="user.role === 'admin'"
                    :href="route('courses.index')"
                    :active="route().current('courses.*')"
                    class="block px-4 py-2 rounded-lg hover:bg-gray-100 font-medium"
                >
                    Cursuri
                </NavLink>

                <NavLink
                    v-if="user.role === 'admin'"
                    :href="route('courses.index')"
                    class="block px-4 py-2 rounded-lg hover:bg-gray-100 font-medium"
                >
                    Module
                </NavLink>

                <NavLink
                    v-if="user.role === 'admin'"
                    :href="route('courses.index')"
                    class="block px-4 py-2 rounded-lg hover:bg-gray-100 font-medium"
                >
                    Lecții
                </NavLink>
            </nav>

            <div class="p-4 border-t">
                <button
                    @click="logout"
                    class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition"
                >
                    Logout
                </button>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="flex-1 flex flex-col">

            <!-- HEADER DOAR PENTRU ADMIN -->
            <header
                v-if="user.role === 'admin'"
                class="bg-white border-b shadow-sm p-4 flex items-center justify-between"
            >
                <div class="flex items-center space-x-3">
                    <button
                        class="md:hidden p-2 rounded hover:bg-gray-100"
                        @click="showingNavigationDropdown = !showingNavigationDropdown"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor">
                            <path
                                v-if="!showingNavigationDropdown"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"
                            />
                            <path
                                v-else
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"
                            />
                        </svg>
                    </button>

                    <h2 class="text-xl font-semibold text-gray-800">
                        <slot name="header" />
                    </h2>
                </div>

                <div class="hidden sm:flex items-center space-x-4">

                    <Dropdown align="right" width="48">
                        <template #trigger>
                            <button
                                type="button"
                                class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-medium text-gray-600 hover:text-gray-800"
                            >
                                {{ user.name }}
                                <svg class="ml-2 h-4 w-4" fill="currentColor">
                                    <path
                                        fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd"
                                    />
                                </svg>
                            </button>
                        </template>

                        <template #content>
                            <DropdownLink :href="route('profile.edit')">
                                Profil
                            </DropdownLink>

                            <button
                                @click="logout"
                                class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                            >
                                Logout
                            </button>
                        </template>
                    </Dropdown>

                    <img
                        :src="`https://ui-avatars.com/api/?name=${user.name}`"
                        class="w-10 h-10 rounded-full border"
                    />
                </div>
            </header>

            <!-- MOBILE NAV DOAR PENTRU ADMIN -->
            <div
                v-if="user.role === 'admin' && showingNavigationDropdown"
                class="md:hidden bg-white border-b shadow-sm"
            >
                <nav class="p-4 space-y-2">

                    <ResponsiveNavLink
                        :href="route('dashboard')"
                        :active="route().current('dashboard')"
                    >
                        Dashboard
                    </ResponsiveNavLink>

                    <ResponsiveNavLink
                        v-if="user.role === 'admin'"
                        :href="route('courses.index')"
                    >
                        Cursuri
                    </ResponsiveNavLink>

                    <ResponsiveNavLink
                        v-if="user.role === 'admin'"
                        :href="route('courses.index')"
                    >
                        Module
                    </ResponsiveNavLink>

                    <ResponsiveNavLink
                        v-if="user.role === 'admin'"
                        :href="route('courses.index')"
                    >
                        Lecții
                    </ResponsiveNavLink>

                    <div class="border-t pt-3">
                        <div class="px-4">
                            <div class="text-base font-medium text-gray-800">
                                {{ user.name }}
                            </div>
                            <div class="text-sm font-medium text-gray-500">
                                {{ user.email }}
                            </div>
                        </div>

                        <ResponsiveNavLink :href="route('profile.edit')">
                            Profil
                        </ResponsiveNavLink>

                        <button
                            @click="logout"
                            class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-700 hover:text-white rounded"
                        >
                            Logout
                        </button>
                    </div>
                </nav>
            </div>

            <!-- PAGE CONTENT -->
            <main class="p-6">
                <slot />
            </main>

        </div>
    </div>
</template>