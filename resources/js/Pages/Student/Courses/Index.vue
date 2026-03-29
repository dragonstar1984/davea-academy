<script setup>
import { Link } from '@inertiajs/vue3'

const props = defineProps({
  courses: {
    type: Array,
    required: true
  }
})
</script>

<template>
  <!-- FUNDAL VIOLET PREMIUM -->
  <div class="min-h-screen bg-gradient-to-b from-purple-700 to-purple-900 py-20 px-4">

    <div class="max-w-5xl mx-auto">

      <!-- TITLU -->
      <h1 class="text-5xl font-extrabold text-purple-100 mb-12 text-center">
        Cursurile tale
      </h1>

      <!-- EMPTY STATE -->
      <div
        v-if="courses.length === 0"
        class="text-center text-purple-200 text-lg bg-white/10 backdrop-blur p-10 rounded-2xl shadow-xl border border-purple-300/20"
      >
        Nu ai cumpărat încă niciun curs.
      </div>

      <!-- LISTA CURSURILOR -->
      <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-10">

        <div
          v-for="course in courses"
          :key="course.id"
          class="bg-white/90 backdrop-blur p-8 rounded-2xl shadow-xl hover:shadow-2xl transition border border-purple-200"
        >
          <h2 class="text-2xl font-semibold text-purple-900 mb-3">
            {{ course.title }}
          </h2>

          <p class="text-gray-700 mb-6 line-clamp-3">
            {{ course.description }}
          </p>

          <Link
            :href="route('student.courses.show', course.id)"
            class="inline-block px-6 py-3 bg-purple-700 text-white font-semibold rounded-xl shadow hover:bg-purple-800 transition"
          >
            Intră în curs →
          </Link>
        </div>

      </div>

    </div>

  </div>
</template>