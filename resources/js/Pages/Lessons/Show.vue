<script setup>
import { Link } from '@inertiajs/vue3'

const props = defineProps({
  course: Object,
  lesson: Object,
  fileUrl: String
})
</script>

<template>
  <div class="min-h-screen bg-gray-50 py-20">

    <div class="max-w-4xl mx-auto bg-white shadow-xl rounded-2xl p-12">

      <!-- TITLU LECȚIE -->
      <h1 class="text-4xl font-extrabold mb-4 text-gray-900">
        {{ lesson.title }}
      </h1>

      <!-- CURSUL DIN CARE FACE PARTE -->
      <p class="text-gray-600 mb-8 text-lg">
        Face parte din cursul:
        <Link
          :href="route('courses.show', course.slug)"
          class="text-indigo-700 font-semibold hover:underline"
        >
          {{ course.title }}
        </Link>
      </p>

      <!-- CONȚINUT TEXT -->
      <div
        v-if="lesson.content_type === 'text'"
        class="prose prose-lg max-w-none text-gray-800 leading-relaxed"
        v-html="lesson.content_path"
      ></div>

      <!-- PDF -->
      <div v-else-if="lesson.content_type === 'pdf'" class="rounded-xl overflow-hidden shadow-lg">
        <iframe :src="fileUrl" class="w-full h-[700px] rounded-xl"></iframe>
      </div>

      <!-- VIDEO -->
      <div v-else-if="lesson.content_type === 'video'" class="rounded-xl overflow-hidden shadow-lg">
        <video controls class="w-full rounded-xl">
          <source :src="fileUrl" type="video/mp4">
        </video>
      </div>

      <!-- AUDIO -->
      <div v-else-if="lesson.content_type === 'audio'" class="rounded-xl overflow-hidden shadow-lg">
        <audio controls class="w-full">
          <source :src="fileUrl" type="audio/mpeg">
        </audio>
      </div>

    </div>

  </div>
</template>