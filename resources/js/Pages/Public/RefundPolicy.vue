<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
</script>

<template>
  <PublicLayout>

    <!-- HERO PREMIUM -->
    <section class="py-28 bg-gradient-to-br from-red-600 via-rose-700 to-red-800 text-white text-center px-6">
      <h1 class="text-5xl md:text-6xl font-extrabold mb-6">Politica de rambursare</h1>
      <p class="text-xl opacity-90 max-w-3xl mx-auto leading-relaxed">
        Reguli clare, transparente și corecte privind rambursările pentru cursurile DAVEA Academy.
      </p>
    </section>

    <!-- CONTENT PREMIUM -->
    <section class="py-28 max-w-4xl mx-auto px-6 text-gray-700 leading-relaxed">

      <div class="bg-white shadow-2xl rounded-2xl p-12 space-y-12">

        <!-- 1 -->
        <div>
          <h2 class="text-3xl font-bold mb-4">1. Produse digitale</h2>
          <p class="text-lg">
            Cursurile DAVEA Academy sunt produse digitale livrate instant după finalizarea plății.
            Odată ce accesul la curs a fost activat, acesta nu poate fi „returnat” în sens fizic.
          </p>
        </div>

        <!-- 2 -->
        <div>
          <h2 class="text-3xl font-bold mb-4">2. Rambursări</h2>
          <p class="text-lg mb-4">
            Rambursările sunt oferite doar în situații excepționale, precum:
          </p>

          <ul class="list-disc ml-6 space-y-2 text-lg">
            <li>probleme tehnice majore care împiedică accesul la curs și nu pot fi rezolvate;</li>
            <li>eroare de plată (dublă tranzacție, sumă greșită);</li>
            <li>accesul la curs nu a fost activat din motive tehnice.</li>
          </ul>

          <p class="text-lg mt-4">
            Fiecare cerere este analizată individual pentru a asigura corectitudine și transparență.
          </p>
        </div>

        <!-- 3 -->
        <div>
          <h2 class="text-3xl font-bold mb-4">3. Situații în care NU se oferă ramburs</h2>

          <ul class="list-disc ml-6 space-y-2 text-lg">
            <li>dacă ai accesat cursul sau ai vizionat lecțiile premium;</li>
            <li>dacă ai descărcat materialele asociate cursului;</li>
            <li>dacă ai finalizat o parte semnificativă din curs;</li>
            <li>dacă soliciți ramburs după mai mult de 14 zile de la achiziție;</li>
            <li>dacă motivele invocate nu sunt legate de funcționalitatea platformei sau de o eroare de plată.</li>
          </ul>
        </div>

        <!-- 4 -->
        <div>
          <h2 class="text-3xl font-bold mb-4">4. Cum soliciți o rambursare</h2>
          <p class="text-lg">
            Ne poți contacta la adresa:
            <a href="mailto:contact@davea.ro" class="text-indigo-600 font-semibold hover:underline">
              contact@davea.ro
            </a>.
            Cererea ta va fi analizată în maximum 48 de ore.
          </p>
        </div>

        <!-- 5 -->
        <div>
          <h2 class="text-3xl font-bold mb-4">5. Procesarea rambursării</h2>
          <p class="text-lg">
            Dacă cererea este aprobată, rambursarea se procesează prin Stripe și poate dura între
            3–10 zile lucrătoare, în funcție de banca emitentă.
          </p>
        </div>

      </div>

    </section>

  </PublicLayout>
</template>