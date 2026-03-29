<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
</script>

<template>
  <PublicLayout>

    <section class="min-h-[80vh] flex items-center justify-center bg-gradient-to-br from-gray-900 via-gray-800 to-black px-6 py-32">

      <div class="text-center max-w-3xl">

        <!-- ICON PREMIUM -->
        <div class="mx-auto mb-10 w-28 h-28 flex items-center justify-center rounded-full bg-red-500/20 border border-red-400/30 shadow-2xl backdrop-blur-sm">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-red-400" fill="none"
               viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 9v2m0 4h.01M4.93 4.93l14.14 14.14M4.93 19.07L19.07 4.93" />
          </svg>
        </div>

        <!-- TITLU -->
        <h1 class="text-7xl md:text-8xl font-extrabold text-white mb-4 tracking-tight drop-shadow-lg">
          404
        </h1>

        <!-- SUBTITLU -->
        <p class="text-2xl text-gray-300 mb-6">
          Pagina pe care o cauți nu există.
        </p>

        <p class="text-gray-400 mb-12 text-lg leading-relaxed">
          Este posibil să fi fost ștearsă, mutată sau să fi introdus un link greșit.
          Întoarce-te la paginile principale și continuă explorarea.
        </p>

        <!-- CTA BUTTONS -->
        <div class="flex flex-wrap justify-center gap-6">

          <a href="/"
             class="px-10 py-4 bg-indigo-600 hover:bg-indigo-700 text-white text-lg rounded-xl shadow-xl transition">
            Înapoi la Acasă
          </a>

          <a href="/cursuri"
             class="px-10 py-4 bg-white/10 text-indigo-300 border border-indigo-500/40 rounded-xl shadow-xl hover:bg-white/20 transition">
            Vezi cursurile
          </a>

        </div>

      </div>

    </section>

  </PublicLayout>
</template>