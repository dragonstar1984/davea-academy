<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
defineOptions({ layout: AdminLayout })

import { Link } from '@inertiajs/vue3'

const props = defineProps({
    course: Object
})
</script>

<template>
    <div class="p-6 max-w-3xl mx-auto text-white">

        <h1 class="text-3xl font-bold mb-4">{{ course.title }}</h1>

        <p class="mb-6 text-purple-200">{{ course.description }}</p>

        <div class="flex gap-4">

            <!-- MODULE -->
            <Link
                :href="route('admin.courses.modules.index', { course: course.id })"
                class="px-4 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition"
            >
                Module
            </Link>

            <!-- EDITARE CURS -->
            <Link
                :href="route('admin.courses.edit', { course: course.id })"
                class="px-4 py-2 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600 transition"
            >
                Editează cursul
            </Link>

        </div>

        <!-- LISTA MODULELOR (scurtă) -->
        <div class="mt-10">
            <h2 class="text-xl font-semibold mb-3">Modulele cursului</h2>

            <Link
                :href="route('admin.courses.modules.create', { course: course.id })"
                class="px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition inline-block mb-4"
            >
                Adaugă modul
            </Link>

            <div v-if="course.modules?.length">
                <div
                    v-for="module in course.modules"
                    :key="module.id"
                    class="p-4 bg-white/10 rounded-xl border border-purple-300/20 mb-3"
                >
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-bold">{{ module.title }}</h3>

                        <div class="flex gap-2">
                            <Link
                                :href="route('admin.courses.modules.edit', { course: course.id, module: module.id })"
                                class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition"
                            >
                                Editează
                            </Link>

                            <Link
                                :href="route('admin.courses.modules.destroy', { course: course.id, module: module.id })"
                                method="delete"
                                as="button"
                                class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition"
                            >
                                Șterge
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <p v-else class="text-purple-300">Nu există module încă.</p>
        </div>

    </div>
</template>