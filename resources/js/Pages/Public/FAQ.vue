<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
</script>

<template>
  <PublicLayout>

    <!-- HERO PREMIUM -->
    <section class="py-28 bg-gradient-to-br from-indigo-700 via-purple-700 to-indigo-800 text-white text-center px-6">
      <h1 class="text-5xl md:text-6xl font-extrabold mb-6">Întrebări frecvente</h1>
      <p class="text-xl opacity-90 max-w-3xl mx-auto leading-relaxed">
        Răspunsuri clare și rapide la cele mai comune întrebări despre platforma și cursurile DAVEA Academy.
      </p>
    </section>

    <!-- FAQ PREMIUM -->
    <section class="py-28 max-w-5xl mx-auto px-6 space-y-12">

      <!-- ITEM -->
      <div class="bg-white shadow-2xl rounded-2xl p-10">
        <h2 class="text-3xl font-bold mb-4">Cum accesez cursurile după ce le cumpăr?</h2>
        <p class="text-gray-700 text-lg leading-relaxed">
          Accesul la curs este activat <strong>instant</strong> după finalizarea plății cu card bancar.
          Nu trebuie să trimiți dovezi sau emailuri — totul se întâmplă automat.
          Cursul apare imediat în secțiunea <strong>„Cursurile mele”</strong>.
        </p>
      </div>

      <!-- ITEM -->
      <div class="bg-white shadow-2xl rounded-2xl p-10">
        <h2 class="text-3xl font-bold mb-4">Cât timp am acces la cursuri?</h2>
        <p class="text-gray-700 text-lg leading-relaxed">
          Accesul este <strong>pe viață</strong>. Odată achiziționat, cursul rămâne permanent în contul tău,
          inclusiv toate actualizările viitoare.
        </p>
      </div>

      <!-- ITEM -->
      <div class="bg-white shadow-2xl rounded-2xl p-10">
        <h2 class="text-3xl font-bold mb-4">Pot urmări lecțiile de pe telefon?</h2>
        <p class="text-gray-700 text-lg leading-relaxed">
          Da. Platforma este complet optimizată pentru mobil, tabletă și desktop,
          astfel încât să poți învăța oriunde și oricând.
        </p>
      </div>

      <!-- ITEM -->
      <div class="bg-white shadow-2xl rounded-2xl p-10">
        <h2 class="text-3xl font-bold mb-4">Există lecții gratuite?</h2>
        <p class="text-gray-700 text-lg leading-relaxed">
          Da. Fiecare curs include lecții gratuite marcate cu eticheta
          <strong>„Gratuit”</strong>, pe care le poți accesa fără cont pentru a testa stilul de predare.
        </p>
      </div>

      <!-- ITEM (MODIFICAT: plata cu card bancar) -->
      <div class="bg-white shadow-2xl rounded-2xl p-10">
        <h2 class="text-3xl font-bold mb-4">Ce metode de plată acceptați?</h2>
        <p class="text-gray-700 text-lg leading-relaxed">
          Acceptăm <strong>plata cu card bancar</strong> (Visa, Mastercard, Revolut, ING etc.),
          procesată în siguranță prin Stripe — unul dintre cele mai sigure sisteme de plăți online.
          Accesul la curs este activat automat și instant.
        </p>
      </div>

      <!-- ITEM -->
      <div class="bg-white shadow-2xl rounded-2xl p-10">
        <h2 class="text-3xl font-bold mb-4">Pot descărca lecțiile?</h2>
        <p class="text-gray-700 text-lg leading-relaxed">
          Da. Lecțiile pot fi descărcate pentru vizionare offline, astfel încât să poți învăța chiar și fără conexiune la internet.
          Conținutul rămâne permanent disponibil în contul tău.
        </p>
      </div>

      <!-- ITEM -->
      <div class="bg-white shadow-2xl rounded-2xl p-10">
        <h2 class="text-3xl font-bold mb-4">Pot primi ramburs?</h2>
        <p class="text-gray-700 text-lg leading-relaxed">
          Rambursările sunt oferite în cazuri speciale, conform politicii noastre de rambursare.
          Dacă ai o problemă, ne poți contacta la
          <a href="mailto:contact@davea.ro" class="text-indigo-600 hover:underline">
            contact@davea.ro
          </a>.
        </p>
      </div>

      <!-- ITEM -->
      <div class="bg-white shadow-2xl rounded-2xl p-10">
        <h2 class="text-3xl font-bold mb-4">Ce fac dacă am probleme tehnice?</h2>
        <p class="text-gray-700 text-lg leading-relaxed">
          Ne poți contacta oricând la
          <a href="mailto:contact@davea.ro" class="text-indigo-600 hover:underline">
            contact@davea.ro
          </a>
          sau telefonic / WhatsApp la
          <a href="tel:+40726600483" class="text-indigo-600 hover:underline">
            +40 726 600 483
          </a>.
        </p>
      </div>

    </section>

  </PublicLayout>
</template>
