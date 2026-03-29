<script setup>
import { Link, usePage } from '@inertiajs/vue3'

const props = defineProps({
  course: Object,
  progress: Object
})

const page = usePage()
const user = page.props.auth.user
const csrf_token = page.props.csrf_token

const hasAccess = user?.courses?.some(c => c.id === props.course.id)
const isAdmin = user?.role === 'admin'
const isFreeCourse = props.course.price === 0

// Funcție: verifică dacă lecția este completată
const isCompleted = (lessonId) => {
  return props.progress && props.progress[lessonId] === true
}
</script>

<template>
  <!-- FUNDAL VIOLET PREMIUM -->
  <div class="min-h-screen bg-gradient-to-b from-purple-700 to-purple-900 py-20 px-4">

    <!-- CARD CENTRAL PREMIUM -->
    <div class="max-w-5xl mx-auto bg-white/90 backdrop-blur shadow-2xl rounded-3xl p-12">

      <!-- TITLU -->
      <h1 class="text-5xl font-extrabold text-purple-900 mb-4">
        {{ course.title }}
      </h1>

      <p class="text-gray-700 text-lg mb-10 leading-relaxed">
        {{ course.description }}
      </p>

      <!-- CTA -->
      <div class="mb-14 flex flex-wrap gap-4">

        <!-- ADMIN -->
        <template v-if="isAdmin">
          <Link
            :href="route('courses.modules.index', course.id)"
            class="px-6 py-3 bg-purple-700 text-white rounded-xl font-semibold shadow hover:bg-purple-800 transition"
          >
            Module
          </Link>

          <Link
            :href="route('courses.edit', course.id)"
            class="px-6 py-3 bg-gray-800 text-white rounded-xl font-semibold shadow hover:bg-gray-900 transition"
          >
            Editează cursul
          </Link>
        </template>

        <!-- CURS GRATUIT -->
        <template v-else-if="isFreeCourse">
          <Link
            :href="route('lessons.show', course.modules[0]?.lessons[0]?.slug)"
            class="px-8 py-4 bg-green-600 text-white rounded-xl font-semibold shadow hover:bg-green-700 transition"
          >
            Accesează gratuit
          </Link>
        </template>

        <!-- STUDENT CU ACCES -->
        <template v-else-if="hasAccess">
          <Link
            :href="route('student.courses.show', course.id)"
            class="px-8 py-4 bg-purple-700 text-white rounded-xl font-semibold shadow hover:bg-purple-800 transition"
          >
            Intră în curs
          </Link>
        </template>

        <!-- USER NORMAL -->
        <template v-else>
          <form
            :action="route('checkout.create', course.slug)"
            method="POST"
            class="inline-block"
          >
            <input type="hidden" name="_token" :value="csrf_token">

            <button
              type="submit"
              class="px-8 py-4 bg-yellow-600 text-white rounded-xl font-semibold shadow hover:bg-yellow-700 transition"
            >
              Cumpără cursul
            </button>
          </form>
        </template>

      </div>

      <!-- MODULE + LECȚII -->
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
              class="flex items-center justify-between bg-white p-4 rounded-xl shadow"
            >

              <!-- Titlu + bifă progres -->
              <div class="flex items-center gap-2">
                <span
                  class="font-medium"
                  :class="isCompleted(lesson.id)
                    ? 'text-green-700 font-semibold'
                    : 'text-gray-800'"
                >
                  {{ lesson.title }}
                </span>

                <span
                  v-if="isCompleted(lesson.id)"
                  class="text-green-600 text-xl"
                >
                  ✔
                </span>
              </div>

              <!-- Lecție gratuită -->
              <Link
                v-if="lesson.is_free"
                :href="route('lessons.show', lesson.slug)"
                class="text-green-600 font-semibold hover:underline"
              >
                Gratuit
              </Link>

              <!-- Lecție premium — student -->
              <Link
                v-else-if="hasAccess"
                :href="route('student.lessons.show', [course.id, lesson.id])"
                class="text-purple-700 font-semibold hover:underline"
              >
                Premium
              </Link>

              <!-- Lecție premium — user normal -->
              <form
                v-else
                :action="route('checkout.create', course.slug)"
                method="POST"
                class="inline-block"
              >
                <input type="hidden" name="_token" :value="csrf_token">

                <button
                  type="submit"
                  class="text-yellow-600 font-semibold hover:underline"
                >
                  Cumpără cursul
                </button>
              </form>

            </li>
          </ul>

        </div>

      </div>

    </div>

  </div>
</template>