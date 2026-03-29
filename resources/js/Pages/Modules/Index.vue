<script setup>
import { Link } from '@inertiajs/vue3'

const props = defineProps({
    course: Object,
    modules: Array
})
</script>

<template>
    <div class="p-6 max-w-5xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">
            Module pentru cursul:
            <span class="text-blue-600">{{ course.title }}</span>
        </h1>

        <div class="mb-6 flex justify-end">
            <Link
                :href="route('courses.modules.create', { course: course.id })"
                class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 transition text-white rounded-lg shadow"
            >
                + Adaugă modul
            </Link>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div
                v-for="module in modules"
                :key="module.id"
                class="p-5 border rounded-xl shadow-sm bg-white hover:shadow-md transition"
            >
                <h2 class="text-xl font-semibold mb-3">
                    {{ module.title }}
                </h2>

                <div class="flex items-center justify-between mt-4">
                    <Link
                        :href="route('modules.lessons.index', { module: module.id })"
                        class="text-blue-600 hover:text-blue-800 font-medium"
                    >
                        Lecții →
                    </Link>

                    <div class="space-x-4">
                        <Link
                            :href="route('courses.modules.edit', { course: course.id, module: module.id })"
                            class="text-green-600 hover:text-green-800 font-medium"
                        >
                            Editare
                        </Link>

                        <Link
                            as="button"
                            method="delete"
                            :href="route('courses.modules.destroy', { course: course.id, module: module.id })"
                            class="text-red-600 hover:text-red-800 font-medium"
                        >
                            Ștergere
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>