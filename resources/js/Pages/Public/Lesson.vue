<script setup>
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    lesson: Object,
    fileUrl: String,
    backUrl: String // îl vei trimite din controller
});
</script>

<template>
    <Head :title="lesson.title" />

    <div class="max-w-6xl mx-auto py-6 px-4">

        <!-- BUTON ÎNAPOI -->
        <div class="mb-6">
            <Link
                :href="backUrl"
                class="inline-block px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg shadow"
            >
                ← Înapoi la lecții
            </Link>
        </div>

        <!-- TITLU -->
        <h1 class="text-4xl font-bold mb-8">{{ lesson.title }}</h1>

        <!-- TEXT -->
        <div v-if="lesson.content_type === 'text'" class="prose max-w-none">
            <div v-html="lesson.content_path"></div>
        </div>

        <!-- PDF FULL SCREEN -->
        <div v-if="lesson.content_type === 'pdf'" class="w-full h-screen">
            <iframe
                :src="fileUrl + '#zoom=100&view=FitH'"
                class="w-full h-full border-0 rounded-lg shadow-lg"
            ></iframe>
        </div>

        <!-- VIDEO -->
        <div v-if="lesson.content_type === 'video'">
            <video controls class="w-full rounded-lg shadow-lg">
                <source :src="fileUrl" type="video/mp4" />
            </video>
        </div>

        <!-- AUDIO -->
        <div v-if="lesson.content_type === 'audio'">
            <audio controls class="w-full mt-4">
                <source :src="fileUrl" type="audio/mpeg" />
            </audio>
        </div>
    </div>
</template>