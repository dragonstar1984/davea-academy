<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
</script>

<template>
  <PublicLayout>

    <!-- HERO PREMIUM -->
    <section class="min-h-[85vh] flex items-center justify-center bg-gradient-to-br from-green-600 via-emerald-700 to-green-900 px-6 py-32 text-center">

      <div class="max-w-4xl mx-auto">

        <!-- ICON PREMIUM -->
        <div class="mx-auto mb-12 w-32 h-32 flex items-center justify-center rounded-full bg-white/20 border border-white/30 shadow-2xl backdrop-blur-sm">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-white" fill="none"
               viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M5 13l4 4L19 7" />
          </svg>
        </div>

        <!-- TITLU -->
        <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-6 tracking-tight drop-shadow-xl">
          Felicitări! Totul a fost finalizat cu succes.
        </h1>

        <!-- SUBTITLU -->
        <p class="text-2xl text-green-100 mb-10 leading-relaxed font-light">
          Ai făcut un pas important în dezvoltarea ta.  
          Continuă să explorezi, să înveți și să evoluezi alături de DAVEA Academy.
        </p>

        <!-- CARD PREMIUM -->
        <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-2xl p-8 md:p-10 shadow-2xl mx-auto max-w-3xl mb-12">
          <p class="text-lg md:text-xl text-green-50 leading-relaxed">
            Dacă ai finalizat o acțiune importantă — precum înscrierea la un curs, trimiterea unei dovezi de plată
            sau completarea unui formular — echipa noastră va procesa informațiile în cel mai scurt timp.
            Vei primi un email de confirmare imediat ce totul este verificat.
          </p>
        </div>

        <!-- CTA BUTTONS -->
        <div class="flex flex-wrap justify-center gap-6">

          <a href="/"
             class="px-10 py-4 bg-white text-green-700 font-semibold rounded-xl shadow-xl hover:bg-gray-100 transition">
            Înapoi la Acasă
          </a>

          <a href="/cursuri"
             class="px-10 py-4 bg-green-700 text-white font-semibold rounded-xl shadow-xl hover:bg-green-800 transition">
            Explorează cursurile
          </a>

          <a href="/dashboard"
             class="px-10 py-4 bg-green-900 text-white font-semibold rounded-xl shadow-xl hover:bg-green-950 transition">
            Mergi la contul tău
          </a>

        </div>

      </div>

    </section>

  </PublicLayout>
</template>