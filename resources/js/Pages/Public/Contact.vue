<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
</script>

<template>
  <PublicLayout>

    <!-- HERO PREMIUM -->
    <section class="py-28 bg-gradient-to-br from-indigo-700 via-purple-700 to-indigo-800 text-white text-center px-6">
      <h1 class="text-5xl md:text-6xl font-extrabold mb-6">Contact</h1>
      <p class="text-xl opacity-90 max-w-3xl mx-auto leading-relaxed">
        Suntem aici să te ajutăm. Indiferent dacă ai întrebări despre cursuri, platformă sau procesul de învățare,
        echipa DAVEA Academy îți stă la dispoziție.
      </p>
    </section>

    <!-- DATE DE CONTACT PREMIUM -->
    <section class="py-24 max-w-5xl mx-auto px-6">

      <div class="bg-white shadow-2xl rounded-2xl p-12 mb-20">
        <h2 class="text-4xl font-bold mb-12">Date de contact</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">

          <!-- Email -->
          <div class="flex items-start gap-4">
            <img src="/images/contact/email.png" class="w-12 h-12" />
            <div>
              <h3 class="text-xl font-semibold">Email</h3>
              <a href="mailto:contact@davea.ro" class="text-indigo-600 hover:underline text-lg">
                contact@davea.ro
              </a>
            </div>
          </div>

          <!-- Telefon / WhatsApp -->
          <div class="flex items-start gap-4">
            <img src="/images/contact/telefon.png" class="w-12 h-12" />
            <div>
              <h3 class="text-xl font-semibold">Telefon / WhatsApp</h3>
              <a href="tel:+40726600483" class="text-indigo-600 hover:underline text-lg">
                +40 726 600 483
              </a>
            </div>
          </div>

          <!-- LinkedIn -->
          <div class="flex items-start gap-4">
            <img src="/images/contact/linkedin.png" class="w-12 h-12" />
            <div>
              <h3 class="text-xl font-semibold">LinkedIn</h3>
              <a href="https://www.linkedin.com/in/stoean-dragos-b9664518b/"
                 target="_blank"
                 class="text-indigo-600 hover:underline text-lg">
                Profil LinkedIn Dragos Stoean
              </a>
            </div>
          </div>

          <!-- Brand -->
          <div class="flex items-start gap-4">
            <img src="/images/contact/davea.png" class="w-12 h-12" />
            <div>
              <h3 class="text-xl font-semibold">Brand</h3>
              <p class="text-gray-700 text-lg">DAVEA Academy</p>
            </div>
          </div>

        </div>
      </div>

      <!-- FORMULAR PREMIUM -->
      <div class="bg-white shadow-2xl rounded-2xl p-12">
        <h2 class="text-4xl font-bold mb-12">Trimite-ne un mesaj</h2>

        <form class="space-y-10">

          <div>
            <label class="block font-semibold mb-2 text-gray-800">Nume</label>
            <input
              type="text"
              class="w-full border border-gray-300 rounded-xl p-4 text-lg focus:ring-2 focus:ring-indigo-600 focus:outline-none"
              placeholder="Numele tău"
            >
          </div>

          <div>
            <label class="block font-semibold mb-2 text-gray-800">Email</label>
            <input
              type="email"
              class="w-full border border-gray-300 rounded-xl p-4 text-lg focus:ring-2 focus:ring-indigo-600 focus:outline-none"
              placeholder="email@exemplu.com"
            >
          </div>

          <div>
            <label class="block font-semibold mb-2 text-gray-800">Mesaj</label>
            <textarea
              class="w-full border border-gray-300 rounded-xl p-4 h-44 text-lg resize-none focus:ring-2 focus:ring-indigo-600 focus:outline-none"
              placeholder="Scrie mesajul aici..."
            ></textarea>
          </div>

          <button
            type="button"
            class="px-12 py-4 bg-indigo-700 text-white rounded-xl font-semibold text-lg shadow-lg hover:bg-indigo-800 transition"
          >
            Trimite mesajul
          </button>

        </form>
      </div>

    </section>

  </PublicLayout>
</template>
