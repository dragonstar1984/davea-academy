<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';

defineProps({
  courses: {
    type: Object,
    default: () => ({ data: [] })
  }
});
</script>

<template>
  <PublicLayout>

    <!-- HERO PREMIUM -->
    <section class="py-28 bg-gradient-to-br from-indigo-700 via-purple-700 to-indigo-800 text-white text-center px-6">
      <h1 class="text-5xl md:text-6xl font-extrabold mb-6">Programe premium de programare</h1>
      <p class="text-xl opacity-90 max-w-3xl mx-auto leading-relaxed">
        Descoperă cursurile create pentru performanță, cu explicații clare, exemple reale și proiecte practice.
      </p>
    </section>

    <!-- LISTA CURSURILOR -->
    <section class="py-28 bg-gray-50">
      <div class="max-w-7xl mx-auto px-6">

        <h2 class="text-4xl font-bold text-center mb-20">Toate cursurile</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-16">

          <div
            v-for="(course, index) in courses.data"
            :key="course.id"
            class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition overflow-hidden group relative"
          >

            <!-- BADGE PROMO -->
            <div
              v-if="course.is_promo_active"
              class="absolute top-4 left-4 bg-red-600 text-white px-4 py-1 rounded-full text-sm font-semibold shadow-lg z-10"
            >
              -{{ course.promo_percent }}%
            </div>

            <!-- IMAGINE STATICĂ GLOBALĂ -->
            <div class="relative h-56 overflow-hidden">
              <img
                :src="`/courses/course${course.id}.jpg`"
                class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
              />
              <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
            </div>

            <!-- CONTENT -->
            <div class="p-8">
              <h3 class="text-2xl font-semibold mb-3 text-gray-900">
                {{ course.title }}
              </h3>

              <p class="text-gray-600 mb-6 line-clamp-3 leading-relaxed">
                {{ course.description }}
              </p>

              <!-- PREȚURI -->
              <div class="mb-6">
                <template v-if="course.is_promo_active">
                  <p class="text-gray-400 line-through text-lg">
                    {{ course.price }} lei
                  </p>
                  <p class="text-red-600 font-bold text-2xl">
                    {{ course.discounted_price }} lei
                  </p>

                  <!-- PROGRES PROMO -->
                  <p v-if="course.promo_limit" class="text-sm text-gray-500 mt-1">
                    Folosite: {{ course.promo_used }} / {{ course.promo_limit }}
                  </p>
                </template>

                <template v-else>
                  <p class="text-2xl font-bold text-gray-900">
                    {{ course.price }} lei
                  </p>
                </template>
              </div>

              <a
                :href="`/cursuri/${course.slug}`"
                class="inline-block px-6 py-3 bg-indigo-700 text-white rounded-xl font-semibold shadow-md hover:bg-indigo-800 transition"
              >
                Vezi detalii →
              </a>
            </div>

          </div>

        </div>

      </div>
    </section>

  </PublicLayout>
</template>
