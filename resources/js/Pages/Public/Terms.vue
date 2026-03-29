<template>
  <div class="min-h-screen bg-gradient-to-b from-purple-600 to-purple-800 py-16 px-4">
    <div class="max-w-4xl mx-auto bg-white/90 backdrop-blur shadow-xl rounded-2xl p-10">

      <h1 class="text-4xl font-extrabold text-purple-800 mb-8 text-center">
        Termeni și Condiții
      </h1>

      <p class="text-gray-700 mb-6 leading-relaxed text-lg">
        Acești termeni și condiții reglementează utilizarea platformei educaționale DAVEA Academy.
        Prin accesarea site‑ului, sunteți de acord cu acești termeni în totalitate.
      </p>

      <div class="space-y-10">

        <!-- 1 -->
        <section>
          <h2 class="text-2xl font-semibold text-purple-700 mb-3">1. Acceptarea termenilor</h2>
          <p class="text-gray-700 leading-relaxed">
            Utilizarea platformei implică acceptarea integrală a termenilor și condițiilor prezente.
            Dacă nu sunteți de acord cu acești termeni, vă rugăm să nu utilizați serviciile noastre.
          </p>
        </section>

        <!-- 2 -->
        <section>
          <h2 class="text-2xl font-semibold text-purple-700 mb-3">2. Drepturi de autor</h2>
          <p class="text-gray-700 leading-relaxed">
            Toate materialele disponibile pe platformă (video, text, imagini, resurse descărcabile)
            sunt protejate prin drepturi de autor. Distribuirea, copierea, revânzarea sau publicarea
            lor fără acordul scris al DAVEA Academy este strict interzisă.
          </p>
        </section>

        <!-- 3 -->
        <section>
          <h2 class="text-2xl font-semibold text-purple-700 mb-3">3. Diplome și certificări</h2>
          <p class="text-gray-700 leading-relaxed">
            DAVEA Academy oferă diplome de participare și certificate de finalizare destinate exclusiv
            dezvoltării personale și construirii portofoliului individual. Aceste documente nu sunt
            acreditate de Ministerul Educației și nu reprezintă calificări profesionale oficiale.
            Utilizatorii înțeleg și acceptă că diplomele emise au caracter informativ și nu pot fi
            utilizate pentru obținerea unor drepturi profesionale sau recunoașteri oficiale.
          </p>
        </section>

        <!-- 4 -->
        <section>
          <h2 class="text-2xl font-semibold text-purple-700 mb-3">4. Conturi și securitate</h2>
          <p class="text-gray-700 leading-relaxed">
            Sunteți responsabil pentru păstrarea confidențialității datelor de autentificare și pentru
            toate activitățile desfășurate în contul dumneavoastră. DAVEA Academy nu își asumă
            responsabilitatea pentru accesul neautorizat cauzat de neglijența utilizatorului.
          </p>
        </section>

        <!-- 5 -->
        <section>
          <h2 class="text-2xl font-semibold text-purple-700 mb-3">5. Politica de rambursare</h2>
          <p class="text-gray-700 leading-relaxed">
            Rambursările sunt reglementate în pagina dedicată „Politica de Rambursare”. Vă rugăm să
            consultați acea pagină pentru detalii complete privind condițiile și procedura de
            rambursare.
          </p>
        </section>

        <!-- 6 -->
        <section>
          <h2 class="text-2xl font-semibold text-purple-700 mb-3">6. Modificări ale termenilor</h2>
          <p class="text-gray-700 leading-relaxed">
            Ne rezervăm dreptul de a modifica acești termeni în orice moment. Modificările vor fi
            publicate pe această pagină, iar continuarea utilizării platformei constituie acceptarea
            noilor termeni.
          </p>
        </section>

        <!-- 7 - NOU -->
        <section>
          <h2 class="text-2xl font-semibold text-purple-700 mb-3">7. Plăți și facturare</h2>
          <p class="text-gray-700 leading-relaxed">
            Accesul la cursurile DAVEA Academy se realizează exclusiv pe baza plății efectuate prin
            transfer bancar. Utilizatorul este responsabil pentru introducerea corectă a datelor de
            plată, inclusiv numele complet, numele cursului ales și suma corespunzătoare.
          </p>

          <p class="text-gray-700 leading-relaxed mt-3">
            Plata se consideră finalizată în momentul în care suma este vizibilă în contul bancar al
            beneficiarului. DAVEA Academy nu procesează plăți prin card, Stripe, PayPal sau alți
            procesatori terți.
          </p>

          <p class="text-gray-700 leading-relaxed mt-3">
            După confirmarea plății, accesul la curs este activat manual în termen de maximum 24 de
            ore.
          </p>
        </section>

      </div>

      <p class="mt-12 text-sm text-gray-500 text-center">
        Ultima actualizare: {{ new Date().toLocaleDateString() }}
      </p>

    </div>
  </div>
</template>

<script setup>
</script>