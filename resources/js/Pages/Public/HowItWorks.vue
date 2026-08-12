<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
</script>

<template>
  <PublicLayout>

    <!-- HERO PREMIUM -->
    <section class="py-28 bg-gradient-to-br from-indigo-700 via-purple-700 to-indigo-800 text-white text-center px-6">
      <h1 class="text-5xl md:text-6xl font-extrabold mb-6">Cum funcționează platforma</h1>
      <p class="text-xl opacity-90 max-w-3xl mx-auto leading-relaxed">
        Un proces simplu, elegant și orientat spre rezultate reale. Totul este construit pentru ca tu să înveți eficient,
        să ai acces instant la cursuri și să evoluezi constant.
      </p>
    </section>

    <!-- STEPS PREMIUM -->
    <section class="py-28 max-w-6xl mx-auto px-6 space-y-32">

      <!-- STEP 1 -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
        <div>
          <h2 class="text-4xl font-bold mb-6">1. Alege programul potrivit</h2>
          <p class="text-gray-700 text-lg leading-relaxed">
            Explorezi programele premium din platformă și descoperi exact ce vei învăța, ce proiecte vei construi
            și ce rezultate vei obține. Fiecare curs este prezentat transparent, cu detalii clare și obiective reale.
          </p>
        </div>

        <img
          src="/steps/step1-premium.png"
          alt="Alegerea cursului"
          class="w-full max-w-sm mx-auto rounded-2xl shadow-2xl"
        />
      </div>

      <!-- STEP 2 -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
        <img
          src="/steps/step2-premium.png"
          alt="Procesul de plată"
          class="order-2 md:order-1 w-full max-w-sm mx-auto rounded-2xl shadow-2xl"
        />

        <div class="order-1 md:order-2">
          <h2 class="text-4xl font-bold mb-6">2. Plătești rapid cu card bancar</h2>
          <p class="text-gray-700 text-lg leading-relaxed">
            După ce alegi cursul dorit, finalizezi plata în siguranță prin card bancar, folosind Stripe —
            unul dintre cele mai sigure și rapide procesatoare de plăți online din lume.
            Tranzacția este securizată, iar confirmarea este instant.
          </p>
        </div>
      </div>

      <!-- STEP 3 -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
        <div>
          <h2 class="text-4xl font-bold mb-6">3. Acces instant la curs</h2>
          <p class="text-gray-700 text-lg leading-relaxed">
            Imediat după finalizarea plății, accesul la curs este activat automat.
            Lecțiile premium devin instant disponibile, fără timp de așteptare și fără verificări manuale.
          </p>
        </div>

        <img
          src="/steps/step3-premium.png"
          alt="Lecții premium"
          class="w-full max-w-sm mx-auto rounded-2xl shadow-2xl"
        />
      </div>

      <!-- STEP 4 -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
        <img
          src="/steps/step4-premium.png"
          alt="Proiecte reale"
          class="order-2 md:order-1 w-full max-w-sm mx-auto rounded-2xl shadow-2xl"
        />

        <div class="order-1 md:order-2">
          <h2 class="text-4xl font-bold mb-6">4. Înveți practic, construind proiecte reale</h2>
          <p class="text-gray-700 text-lg leading-relaxed">
            Fiecare curs include proiecte practice care te ajută să aplici tot ce ai învățat și să îți construiești
            portofoliul profesional. Înveți exact ca în industrie, pas cu pas.
          </p>
        </div>
      </div>

      <!-- STEP 5 -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
        <div>
          <h2 class="text-4xl font-bold mb-6">5. Progresezi constant și ai acces pe viață</h2>
          <p class="text-gray-700 text-lg leading-relaxed">
            Ai acces pe viață la cursurile achiziționate, actualizări gratuite și posibilitatea de a reveni oricând
            pentru a-ți consolida cunoștințele. Platforma salvează automat progresul tău.
          </p>
        </div>

        <img
          src="/steps/step5-premium.png"
          alt="Progres constant"
          class="w-full max-w-sm mx-auto rounded-2xl shadow-2xl"
        />
      </div>

    </section>

    <!-- PLATĂ & INSTRUCȚIUNI -->
    <section class="py-24 max-w-5xl mx-auto px-6 space-y-20" id="plata">

      <!-- TITLU SECȚIUNE -->
      <h2 class="text-5xl font-extrabold text-center mb-10">
        Plată & Activare acces
      </h2>

      <!-- PASUL 1 -->
      <div class="bg-white rounded-3xl shadow-xl p-10 md:p-14">
        <h3 class="text-4xl font-bold mb-6">1. Plată cu card bancar</h3>
        <p class="text-gray-700 text-lg leading-relaxed mb-8">
          Toate plățile sunt procesate în siguranță prin Stripe, un procesator certificat internațional.
          Tranzacția este securizată, rapidă și confirmată instant.
        </p>

        <div class="bg-gray-50 rounded-2xl p-8 border border-gray-200 space-y-4">
          <p class="text-lg"><strong>Metodă de plată:</strong> Card bancar (Visa, Mastercard, Revolut, ING etc.)</p>
          <p class="text-lg"><strong>Procesator:</strong> Stripe</p>
          <p class="text-lg"><strong>Activare acces:</strong> Instant, automat</p>
          <p class="text-lg"><strong>Disponibilitate:</strong> 24/7</p>
        </div>
      </div>

      <!-- PASUL 2 -->
      <div class="bg-white rounded-3xl shadow-xl p-10 md:p-14">
        <h3 class="text-4xl font-bold mb-6">2. Acces instant la curs</h3>
        <p class="text-gray-700 text-lg leading-relaxed mb-8">
          După finalizarea plății, accesul la curs este activat automat. Nu este nevoie să trimiți dovezi,
          emailuri sau mesaje. Totul se întâmplă instant.
        </p>

        <div class="bg-gray-50 rounded-2xl p-8 border border-gray-200 space-y-4">
          <p class="text-lg"><strong>Confirmare:</strong> Automată, în câteva secunde</p>
          <p class="text-lg"><strong>Acces:</strong> În secțiunea „Cursurile mele”</p>
        </div>
      </div>

      <!-- PASUL 3 -->
      <div class="bg-white rounded-3xl shadow-xl p-10 md:p-14">
        <h3 class="text-4xl font-bold mb-6">3. Începi învățarea imediat</h3>
        <p class="text-gray-700 text-lg leading-relaxed mb-8">
          Lecțiile premium devin instant disponibile. Poți începe învățarea chiar în aceeași secundă în care ai finalizat plata.
        </p>

        <p class="text-gray-700 text-lg leading-relaxed">
          Accesul este pe viață, iar actualizările cursului sunt gratuite.
        </p>
      </div>

    </section>

  </PublicLayout>
</template>
