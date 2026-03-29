<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
defineOptions({ layout: AdminLayout })

import { Link, usePage } from '@inertiajs/vue3'

const moduleData = usePage().props.module
const lessons = usePage().props.lessons
</script>

<template>
    <div class="p-6 text-white">

        <h1 class="text-3xl font-bold mb-6">
            Lecții pentru modulul:
            <span class="text-purple-300">{{ moduleData.title }}</span>
        </h1>

        <div class="mb-6">
            <Link
                :href="route('admin.modules.lessons.create', { module: moduleData.id })"
                class="px-4 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition"
            >
                + Adaugă lecție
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
                        v-for="lesson in lessons"
                        :key="lesson.id"
                        class="border-b border-purple-300/10 hover:bg-white/5 transition"
                    >
                        <td class="py-3">{{ lesson.title }}</td>
                        <td class="py-3">{{ lesson.order }}</td>

                        <td class="py-3 space-x-3">

                            <!-- EDITARE -->
                            <Link
                                :href="route('admin.modules.lessons.edit', {
                                    module: moduleData.id,
                                    lesson: lesson.id
                                })"
                                class="text-yellow-400 hover:underline"
                            >
                                Editare
                            </Link>

                            <!-- ȘTERGERE -->
                            <Link
                                :href="route('admin.modules.lessons.destroy', {
                                    module: moduleData.id,
                                    lesson: lesson.id
                                })"
                                method="delete"
                                as="button"
                                class="text-red-400 hover:underline"
                            >
                                Ștergere
                            </Link>

                        </td>
                    </tr>

                    <tr v-if="lessons.length === 0">
                        <td colspan="3" class="py-6 text-center text-purple-200">
                            Nu există lecții în acest modul încă.
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

    </div>
</template>