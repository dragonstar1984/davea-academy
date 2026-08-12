<script setup>
import { Link } from '@inertiajs/vue3'

const props = defineProps({
  course: Object,
  lesson: Object,
  fileUrl: String,
  hasAccess: Boolean   // 🔥 primit direct din controller
})
</script>

<template>

  <!-- FUNDAL VIOLET PREMIUM -->
  <div class="min-h-screen bg-gradient-to-b from-purple-700 to-purple-900 py-20 px-4">

    <!-- CARD CENTRAL PREMIUM -->
    <div class="max-w-4xl mx-auto bg-white/90 backdrop-blur shadow-2xl rounded-3xl p-12">

      <!-- TITLU LECȚIE -->
      <h1 class="text-4xl font-extrabold text-purple-900 mb-4">
        {{ lesson.title }}
      </h1>

      <!-- CURSUL DIN CARE FACE PARTE -->
      <p class="text-gray-700 text-lg mb-6">
        Face parte din cursul:
        <Link
          :href="route('student.courses.show', course.id)"
          class="text-purple-700 font-semibold hover:underline"
        >
          {{ course.title }}
        </Link>
      </p>

      <!-- DESCRIERE LECȚIE -->
      <p class="text-gray-800 text-lg leading-relaxed mb-10">
        {{ lesson.description }}
      </p>

      <!-- 🔥 BLOCĂM ACCESUL LA LECȚII PREMIUM -->
      <div v-if="!lesson.is_free && !hasAccess" class="text-center py-20">
        <p class="text-gray-500 text-xl italic mb-6">
          Această lecție este premium 🔒
        </p>

        <Link
          :href="route('checkout.start', course.id)"
          class="px-8 py-4 bg-yellow-600 text-white rounded-xl font-semibold shadow hover:bg-yellow-700 transition"
        >
          Cumpără cursul pentru acces complet
        </Link>
      </div>

      <!-- CONȚINUT LECȚIE (doar dacă ai acces) -->
      <div
        v-else
        class="rounded-xl overflow-hidden shadow-xl bg-white"
      >

        <!-- TEXT -->
        <div
          v-if="lesson.content_type === 'text'"
          class="prose prose-lg max-w-none p-8 text-gray-900"
          v-html="lesson.content_path"
        ></div>

        <!-- PDF -->
        <iframe
          v-if="lesson.content_type === 'pdf' && fileUrl"
          :src="fileUrl"
          class="w-full h-[650px] border-0"
        ></iframe>

        <!-- VIDEO -->
        <video
          v-if="lesson.content_type === 'video' && fileUrl"
          controls
          class="w-full"
        >
          <source :src="fileUrl" type="video/mp4" />
        </video>

        <!-- AUDIO -->
        <audio
          v-if="lesson.content_type === 'audio' && fileUrl"
          controls
          class="w-full p-6"
        >
          <source :src="fileUrl" />
        </audio>

        <!-- FĂRĂ FIȘIER -->
        <div
          v-if="!fileUrl && lesson.content_type !== 'text'"
          class="text-gray-500 italic p-6 text-lg"
        >
          Această lecție nu are încă un fișier atașat.
        </div>

      </div>

      <!-- ÎNAPOI LA CURS -->
      <div class="mt-10">
        <Link
          :href="route('student.courses.show', course.id)"
          class="text-purple-700 font-semibold hover:underline text-lg"
        >
          ← Înapoi la curs
        </Link>
      </div>

    </div>
  </div>

</template>
