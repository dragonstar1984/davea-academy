<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue'
import { Link } from '@inertiajs/vue3'
import { computed } from 'vue'

const props = defineProps({
  course: Object,
  isEnrolled: Boolean
})

/* -------------------------------------------------------
   COUNTDOWN PROMO
------------------------------------------------------- */
const countdown = computed(() => {
  if (!props.course.promo_expires_at) return null

  const now = new Date()
  const expires = new Date(props.course.promo_expires_at)

  const diff = expires - now
  if (diff <= 0) return "Expirată"

  const days = Math.floor(diff / (1000 * 60 * 60 * 24))
  const hours = Math.floor((diff / (1000 * 60 * 60)) % 24)
  const minutes = Math.floor((diff / (1000 * 60)) % 60)

  return `${days} zile, ${hours} ore, ${minutes} min`
})
</script>

<template>
  <PublicLayout>

    <!-- HERO PREMIUM -->
    <section class="py-28 bg-gradient-to-br from-indigo-700 via-purple-700 to-indigo-800 text-white text-center px-6 relative">

      <!-- BADGE PROMO -->
      <div
        v-if="course.is_promo_active"
        class="absolute top-6 right-6 bg-red-600 text-white px-6 py-2 rounded-full text-lg font-bold shadow-xl"
      >
        -{{ course.promo_percent }}%
      </div>

      <h1 class="text-5xl md:text-6xl font-extrabold mb-6">{{ course.title }}</h1>

      <p class="text-xl opacity-90 max-w-3xl mx-auto leading-relaxed">
        {{ course.description }}
      </p>

    </section>

    <!-- CONTENT -->
    <section class="py-28 bg-gray-50">
      <div class="max-w-5xl mx-auto bg-white shadow-2xl rounded-2xl p-12">

        <!-- CTA BOX PREMIUM (FĂRĂ BUTON DE CUMPĂRARE) -->
        <div class="mb-16 w-full max-w-3xl mx-auto bg-indigo-50 border border-indigo-200 rounded-2xl p-10 shadow-lg">

          <!-- PREȚ -->
          <div class="text-center mb-6">
            <template v-if="course.is_promo_active">
              <p class="text-gray-400 line-through text-2xl">
                {{ course.price }} lei
              </p>
              <p class="text-indigo-700 font-extrabold text-5xl">
                {{ course.discounted_price }} lei
              </p>
            </template>

            <template v-else>
              <p class="text-indigo-700 font-extrabold text-5xl">
                {{ course.price }} lei
              </p>
            </template>
          </div>

          <!-- TEXT INFORMATIV -->
          <p class="text-center text-gray-700 text-lg leading-relaxed">
            Pentru a achiziționa acest curs, te rugăm să consulți secțiunea
            <strong>„Plată & Instrucțiuni bancare”</strong> din pagina
            <strong>„Cum funcționează”</strong>.
          </p>

          <!-- COUNTDOWN -->
          <p v-if="course.is_promo_active && countdown" class="text-center text-lg text-indigo-600 mt-4">
            Oferta expiră în: <strong>{{ countdown }}</strong>
          </p>

          <!-- PROGRES PROMO -->
          <p v-if="course.is_promo_active && course.promo_limit" class="text-center text-sm text-gray-600 mt-2">
            Folosite: {{ course.promo_used }} / {{ course.promo_limit }}
          </p>

        </div>

        <!-- MODULES & LESSONS -->
        <h2 class="text-4xl font-bold mb-12">Conținutul cursului</h2>

        <div class="space-y-12">

          <div
            v-for="module in course.modules"
            :key="module.id"
            class="bg-gray-50 border border-gray-200 rounded-2xl p-10 shadow-sm"
          >

            <!-- TITLU MODUL -->
            <div class="flex items-center gap-4 mb-6">
              <div class="w-12 h-12 flex items-center justify-center bg-indigo-100 text-indigo-700 rounded-xl font-bold text-xl shadow">
                {{ module.order ?? 'M' }}
              </div>
              <h3 class="text-2xl font-semibold">{{ module.title }}</h3>
            </div>

            <!-- LISTĂ LECȚII -->
            <ul class="space-y-4">

              <li
                v-for="lesson in module.lessons"
                :key="lesson.id"
                class="flex items-center justify-between bg-white p-5 rounded-xl shadow-sm border border-gray-100"
              >

                <!-- TITLU LECȚIE -->
                <div class="flex items-center gap-3">

                  <!-- ICON -->
                  <div class="w-10 h-10 flex items-center justify-center bg-gray-100 rounded-lg text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6v12m6-6H6" />
                    </svg>
                  </div>

                  <!-- LINK LOGIC -->
                  <div>

                    <!-- Lecție gratuită -->
                    <Link
                      v-if="lesson.is_free"
                      :href="route('lessons.show', { course: course.slug, lesson: lesson.slug })"
                      class="text-indigo-700 font-semibold hover:underline"
                    >
                      {{ lesson.title }}
                    </Link>

                    <!-- Lecție premium cu acces -->
                    <Link
                      v-else-if="isEnrolled"
                      :href="route('student.lessons.show', { course: course.id, lesson: lesson.id })"
                      class="text-indigo-700 font-semibold hover:underline"
                    >
                      {{ lesson.title }}
                    </Link>

                    <!-- Lecție premium fără acces -->
                    <span
                      v-else
                      class="text-gray-400 font-medium"
                    >
                      {{ lesson.title }}
                    </span>

                  </div>

                </div>

                <!-- BADGE-URI PREMIUM -->
                <div>
                  <span
                    v-if="lesson.is_free"
                    class="px-4 py-1 bg-green-100 text-green-700 rounded-full font-semibold text-sm"
                  >
                    Gratuit
                  </span>

                  <span
                    v-else-if="isEnrolled"
                    class="px-4 py-1 bg-indigo-100 text-indigo-700 rounded-full font-semibold text-sm"
                  >
                    Premium ✔
                  </span>

                  <span
                    v-else
                    class="px-4 py-1 bg-gray-100 text-gray-500 rounded-full font-medium text-sm"
                  >
                    🔒 Premium
                  </span>
                </div>

              </li>

            </ul>

          </div>

        </div>

      </div>
    </section>

  </PublicLayout>
</template>