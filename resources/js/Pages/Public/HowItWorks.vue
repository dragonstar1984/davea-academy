<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
</script>

<template>
  <PublicLayout>

    <!-- HERO PREMIUM -->
    <section class="py-28 bg-gradient-to-br from-indigo-700 via-purple-700 to-indigo-800 text-white text-center px-6">
      <h1 class="text-5xl md:text-6xl font-extrabold mb-6">Cum funcționează platforma</h1>
      <p class="text-xl opacity-90 max-w-3xl mx-auto leading-relaxed">
        Un proces simplu, elegant și orientat spre rezultate reale. Totul este construit pentru ca tu să înveți eficient și să evoluezi constant.
      </p>
    </section>

    <!-- STEPS PREMIUM -->
    <section class="py-28 max-w-6xl mx-auto px-6 space-y-32">

      <!-- STEP 1 -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
        <div>
          <h2 class="text-4xl font-bold mb-6">1. Alege programul potrivit</h2>
          <p class="text-gray-700 text-lg leading-relaxed">
            Explorezi programele premium din platformă și descoperi exact ce vei învăța, ce proiecte vei construi și ce rezultate vei obține.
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
          <h2 class="text-4xl font-bold mb-6">2. Plătești prin transfer bancar</h2>
          <p class="text-gray-700 text-lg leading-relaxed">
            După ce alegi cursul dorit, vei primi datele noastre bancare pentru efectuarea plății.
            Poți realiza transferul rapid prin aplicația ta bancară sau la ghișeu, iar apoi ne trimiți dovada plății.
            După confirmare, îți activăm manual accesul în platformă.
          </p>
        </div>
      </div>

      <!-- STEP 3 -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
        <div>
          <h2 class="text-4xl font-bold mb-6">3. Parcurgi materialele premium</h2>
          <p class="text-gray-700 text-lg leading-relaxed">
            Fiecare lecție este construită cu atenție la detalii, explicații clare și exemple reale. Înveți într-un ritm confortabil și eficient.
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
            Fiecare curs include proiecte practice care te ajută să aplici tot ce ai învățat și să îți construiești portofoliul profesional.
          </p>
        </div>
      </div>

      <!-- STEP 5 -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
        <div>
          <h2 class="text-4xl font-bold mb-6">5. Progresezi constant și îți construiești cariera</h2>
          <p class="text-gray-700 text-lg leading-relaxed">
            Ai acces pe viață la cursurile achiziționate, actualizări gratuite și posibilitatea de a reveni oricând pentru a-ți consolida cunoștințele.
          </p>
        </div>

        <img
          src="/steps/step5-premium.png"
          alt="Progres constant"
          class="w-full max-w-sm mx-auto rounded-2xl shadow-2xl"
        />
      </div>

    </section>

    <!-- PLATĂ & INSTRUCȚIUNI BANCARE -->
    <section class="py-24 max-w-5xl mx-auto px-6 space-y-20" id="plata">

      <!-- TITLU SECȚIUNE -->
      <h2 class="text-5xl font-extrabold text-center mb-10">
        Plată & Instrucțiuni bancare
      </h2>

      <!-- PASUL 1 -->
      <div class="bg-white rounded-3xl shadow-xl p-10 md:p-14">
        <h3 class="text-4xl font-bold mb-6">1. Efectuează plata prin transfer bancar</h3>
        <p class="text-gray-700 text-lg leading-relaxed mb-8">
          Poți realiza plata rapid prin aplicația ta bancară, prin internet banking sau direct la ghișeu.
          Folosește datele de mai jos pentru transfer.
        </p>

        <div class="bg-gray-50 rounded-2xl p-8 border border-gray-200 space-y-4">
          <p class="text-lg"><strong>Beneficiar:</strong> DAVEA Academy / Stoean Dragoș</p>
          <p class="text-lg"><strong>IBAN:</strong> RO63 REVO 0000 1244 2580 2093</p>
          <p class="text-lg"><strong>BIC/SWIFT:</strong> REVOROBB</p>
          <p class="text-lg"><strong>Banca:</strong> Revolut Bank UAB</p>
          <p class="text-lg"><strong>Monede acceptate:</strong> RON, EUR, USD</p>
          <p class="text-lg"><strong>Sumă:</strong> Prețul cursului ales</p>
          <p class="text-lg"><strong>Detalii plată:</strong> „DAVEA Academy – [Numele cursului] – [Numele tău]”</p>
        </div>
      </div>

      <!-- PASUL 2 -->
      <div class="bg-white rounded-3xl shadow-xl p-10 md:p-14">
        <h3 class="text-4xl font-bold mb-6">2. Trimite dovada plății</h3>
        <p class="text-gray-700 text-lg leading-relaxed mb-8">
          După efectuarea transferului, trimite-ne dovada plății (poză sau PDF) prin formularul de contact
          sau direct pe email. Echipa noastră verifică și confirmă plata în cel mai scurt timp.
        </p>

        <div class="bg-gray-50 rounded-2xl p-8 border border-gray-200 space-y-4">
          <p class="text-lg">
            <strong>Email:</strong>
            <a href="mailto:contact@davea.ro" class="text-indigo-600 hover:underline">
              contact@davea.ro
            </a>
          </p>

          <p class="text-lg">
            <strong>Subiect recomandat:</strong>
            „Dovadă plată – [Numele meu] – [Numele cursului]”
          </p>
        </div>
      </div>

      <!-- PASUL 3 -->
      <div class="bg-white rounded-3xl shadow-xl p-10 md:p-14">
        <h3 class="text-4xl font-bold mb-6">3. Activăm accesul la curs</h3>
        <p class="text-gray-700 text-lg leading-relaxed mb-8">
          După confirmarea plății, îți activăm manual accesul în platformă. Vei primi un email de confirmare,
          iar cursul va apărea automat în secțiunea <strong>„Cursurile mele”</strong>.
        </p>

        <p class="text-gray-700 text-lg leading-relaxed">
          Accesul este pe viață, iar actualizările cursului sunt gratuite.
        </p>
      </div>

    </section>

  </PublicLayout>
</template>