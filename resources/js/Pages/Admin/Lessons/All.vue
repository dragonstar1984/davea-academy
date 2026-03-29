<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
defineOptions({ layout: AdminLayout })

import { Link, usePage } from '@inertiajs/vue3'

const lessons = usePage().props.lessons ?? []
</script>

<template>
    <div class="p-6 text-white">

        <h1 class="text-3xl font-bold mb-6">Toate lecțiile</h1>

        <div class="bg-white/10 backdrop-blur-xl border border-purple-300/20 shadow-xl rounded-xl p-6">

            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-purple-300/20">
                        <th class="py-3">Lecție</th>
                        <th class="py-3">Modul</th>
                        <th class="py-3">Curs</th>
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

                        <td class="py-3">
                            {{ lesson.module?.title ?? 'Fără modul' }}
                        </td>

                        <td class="py-3">
                            {{ lesson.module?.course?.title ?? 'Fără curs' }}
                        </td>

                        <td class="py-3 space-x-3">

                            <!-- EDITARE -->
                            <Link
                                :href="route('admin.modules.lessons.edit', {
                                    module: lesson.module_id,
                                    lesson: lesson.id
                                })"
                                class="text-yellow-400 hover:underline"
                            >
                                Editare
                            </Link>

                            <!-- ȘTERGERE -->
                            <Link
                                :href="route('admin.modules.lessons.destroy', {
                                    module: lesson.module_id,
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
                </tbody>
            </table>

        </div>
    </div>
</template>