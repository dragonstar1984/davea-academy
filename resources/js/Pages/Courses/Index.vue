<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    courses: {
        type: Array,
        default: () => []
    }
});
</script>

<template>
    <div class="max-w-4xl mx-auto py-10">
        <h1 class="text-3xl font-bold mb-6">Toate cursurile</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div
                v-for="(course, index) in (courses ?? []).filter(c => c)"
                :key="course?.id ?? index"
                class="p-5 border rounded-lg shadow"
            >
                <h2 class="text-xl font-semibold">
                    {{ course?.title ?? 'Titlu indisponibil' }}
                </h2>

                <p class="text-gray-600 mt-2">
                    {{ course?.description ?? 'Acest curs nu are descriere.' }}
                </p>

                <Link
                    :href="route('courses.show', course?.slug ?? '')"
                    class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded"
                >
                    Vezi cursul
                </Link>
            </div>

        </div>
    </div>
</template>