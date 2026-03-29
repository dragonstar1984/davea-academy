<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
defineOptions({ layout: AdminLayout })

import { Link, usePage } from '@inertiajs/vue3'

const course = usePage().props.course
const modules = usePage().props.modules
</script>

<template>
    <div class="p-6 text-white">

        <h1 class="text-3xl font-bold mb-6">
            Module pentru cursul: <span class="text-purple-300">{{ course.title }}</span>
        </h1>

        <div class="mb-6">
            <Link
                :href="route('admin.courses.modules.create', course.id)"
                class="px-4 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition"
            >
                + Adaugă modul
            </Link>
        </div>

        <div class="bg-white/10 backdrop-blur-xl border border-purple-300/20 shadow-xl rounded-xl p-6">

            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-purple-300/20">
                        <th class="py-3">Titlu</th>
                        <th class="py-3">Ordine</th>
                        <th class="py-3">Acțiuni</th>
                    </tr>
                </thead>

                <tbody>
                    <tr
                        v-for="mod in modules"
                        :key="mod.id"
                        class="border-b border-purple-300/10 hover:bg-white/5 transition"
                    >
                        <td class="py-3">{{ mod.title }}</td>
                        <td class="py-3">{{ mod.order }}</td>

                        <td class="py-3 space-x-3">

                            <Link
                                :href="route('admin.courses.modules.edit', [course.id, mod.id])"
                                class="text-yellow-400 hover:underline"
                            >
                                Editare
                            </Link>

                            <Link
                                :href="route('admin.courses.modules.destroy', [course.id, mod.id])"
                                method="delete"
                                as="button"
                                class="text-red-400 hover:underline"
                            >
                                Ștergere
                            </Link>

                        </td>
                    </tr>

                    <tr v-if="modules.length === 0">
                        <td colspan="3" class="py-6 text-center text-purple-200">
                            Nu există module pentru acest curs încă.
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

    </div>
</template>