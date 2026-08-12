<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

const props = defineProps({
  course: Object,
  progress: Object,
  isEnrolled: Boolean,
  hasAccess: Boolean
})

const page = usePage()
const user = page.props.auth.user

// Acces premium stabil
const access = computed(() => props.hasAccess || user?.role === 'admin')

const isAdmin = computed(() => user?.role === 'admin')
const isFreeCourse = computed(() => props.course.price === 0)

// Verifică dacă lecția este completată
const isCompleted = (lessonId) => {
  return props.progress && props.progress[lessonId] === true
}
</script>

<template>
  <div class="min-h-screen bg-gradient-to-b from-purple-700 to-purple-900 py-20 px-4">

    <div class="max-w-5xl mx-auto bg-white/90 backdrop-blur shadow-2xl rounded-3xl p-12">

      <h1 class="text-5xl font-extrabold text-purple-900 mb-4">
        {{ course.title }}
      </h1>

      <p class="text-gray-700 text-lg mb-10 leading-relaxed">
        {{ course.description }}
      </p>

      <div class="mb-14 flex flex-wrap gap-4">

        <!-- ADMIN -->
        <template v-if="isAdmin">
          <Link
            :href="route('admin.courses.modules.index', { course: course.id })"
            class="px-6 py-3 bg-purple-700 text-white rounded-xl font-semibold shadow hover:bg-purple-800 transition"
          >
            Module
          </Link>

          <Link
            :href="route('admin.courses.edit', { course: course.id })"
            class="px-6 py-3 bg-gray-800 text-white rounded-xl font-semibold shadow hover:bg-gray-900 transition"
          >
            Editează cursul
          </Link>
        </template>

        <!-- CURS GRATUIT -->
        <template v-else-if="isFreeCourse">
          <Link
            v-if="course.modules[0]?.lessons[0]"
            :href="route('lessons.show', { course: course.slug, lesson: course.modules[0].lessons[0].slug })"
            class="px-8 py-4 bg-green-600 text-white rounded-xl font-semibold shadow hover:bg-green-700 transition"
          >
            Accesează gratuit
          </Link>
        </template>

        <!-- STUDENT CU ACCES -->
        <template v-else-if="access">
          <div class="px-8 py-4 bg-green-100 text-green-800 rounded-xl font-bold border border-green-200 flex items-center gap-2">
            <span>Ai acces la acest curs ✨</span>
          </div>
        </template>

        <!-- CUMPĂRĂ CU STRIPE -->
        <template v-else>
          <Link
            :href="route('checkout.start', { course: course.id })"
            method="post"
            as="button"
            class="px-8 py-4 bg-yellow-600 text-white rounded-xl font-semibold shadow hover:bg-yellow-700 transition"
          >
            Cumpără cursul cu Stripe
          </Link>
        </template>

      </div>

      <div class="space-y-12">

        <div
          v-for="module in course.modules"
          :key="module.id"
          class="bg-white/80 backdrop-blur border border-purple-200 rounded-2xl p-8 shadow-lg"
        >

          <h2 class="text-3xl font-bold text-purple-900 mb-6">
            {{ module.title }}
          </h2>

          <ul class="space-y-4">

            <li
              v-for="lesson in module.lessons"
              :key="lesson.id"
              class="flex items-center justify-between bg-white p-4 rounded-xl shadow border border-transparent hover:border-purple-200 transition"
            >

              <div class="flex items-center gap-2">
                <span :class="isCompleted(lesson.id) ? 'text-green-700 font-semibold' : 'text-gray-800'">
                  {{ lesson.title }}
                </span>

                <span v-if="isCompleted(lesson.id)" class="text-green-600 text-xl">✔</span>
              </div>

              <!-- Lecție gratuită -->
              <Link
                v-if="lesson.is_free"
                :href="route('lessons.show', { course: course.slug, lesson: lesson.slug })"
                class="text-green-600 font-semibold hover:underline px-3 py-1 bg-green-50 rounded"
              >
                Vezi Gratuit
              </Link>

              <!-- Lecție premium cu acces -->
              <Link
                v-else-if="access"
                :href="route('student.lessons.show', { course: course.id, lesson: lesson.id })"
                class="text-purple-700 font-semibold hover:underline px-3 py-1 bg-purple-50 rounded"
              >
                Începe Lecția
              </Link>

              <!-- Lecție premium fără acces -->
              <div v-else class="text-gray-400 italic flex items-center gap-1">
                🔒 Premium
              </div>

            </li>

          </ul>

        </div>

      </div>

    </div>

  </div>
</template>
