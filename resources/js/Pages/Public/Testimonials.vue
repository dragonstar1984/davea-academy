<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
</script>

<template>
  <PublicLayout>

    <!-- HERO PREMIUM -->
    <section class="py-28 bg-gradient-to-br from-indigo-700 via-purple-700 to-indigo-800 text-white text-center px-6">
      <h1 class="text-5xl md:text-6xl font-extrabold mb-6">Testimoniale</h1>
      <p class="text-xl opacity-90 max-w-3xl mx-auto leading-relaxed">
        Experiențele reale ale cursanților noștri reflectă cel mai bine calitatea programelor DAVEA Academy.
      </p>
    </section>

    <!-- TESTIMONIALE PREMIUM -->
    <section class="py-28 max-w-7xl mx-auto px-6">

      <div class="grid grid-cols-1 md:grid-cols-3 gap-16">

        <!-- Testimonial 1 -->
        <div class="bg-white p-10 rounded-2xl shadow-2xl">
          <div class="flex items-center gap-4 mb-6">
            <img src="/testimonials/andrei.jpg" class="w-16 h-16 rounded-full shadow-lg object-cover" />
            <div>
              <h3 class="font-bold text-lg">Andrei P.</h3>
              <p class="text-gray-500 text-sm">Dezvoltator Junior</p>
            </div>
          </div>

          <p class="text-gray-700 italic leading-relaxed">
            „Cel mai clar curs de Laravel pe care l-am găsit. Explicațiile sunt impecabile, iar structura este
            exact ce aveam nevoie pentru a înțelege framework-ul în profunzime.”
          </p>
        </div>

        <!-- Testimonial 2 -->
        <div class="bg-white p-10 rounded-2xl shadow-2xl">
          <div class="flex items-center gap-4 mb-6">
            <img src="/testimonials/maria.jpg" class="w-16 h-16 rounded-full shadow-lg object-cover" />
            <div>
              <h3 class="font-bold text-lg">Maria L.</h3>
              <p class="text-gray-500 text-sm">Absolventă curs</p>
            </div>
          </div>

          <p class="text-gray-700 italic leading-relaxed">
            „Am reușit să îmi găsesc primul job în IT după ce am urmat cursurile de PHP și Laravel.
            Totul este explicat clar, logic și cu exemple reale. Recomand 100%!”
          </p>
        </div>

        <!-- Testimonial 3 -->
        <div class="bg-white p-10 rounded-2xl shadow-2xl">
          <div class="flex items-center gap-4 mb-6">
            <img src="/testimonials/cristian.jpg" class="w-16 h-16 rounded-full shadow-lg object-cover" />
            <div>
              <h3 class="font-bold text-lg">Cristian D.</h3>
              <p class="text-gray-500 text-sm">Freelancer</p>
            </div>
          </div>

          <p class="text-gray-700 italic leading-relaxed">
            „Platforma este intuitivă, iar lecțiile sunt scurte, clare și la obiect. Am învățat exact ce aveam nevoie
            pentru a începe să lucrez pe proiecte reale.”
          </p>
        </div>

      </div>

    </section>

  </PublicLayout>
</template>