<template>
  <div class="min-h-screen bg-gradient-to-b from-purple-600 to-purple-800 py-16 px-4">
    <div class="max-w-4xl mx-auto bg-white/90 backdrop-blur shadow-xl rounded-2xl p-10">

      <h1 class="text-4xl font-extrabold text-purple-800 mb-8 text-center">
        Politica de Confidențialitate
      </h1>

      <p class="text-gray-700 mb-6 leading-relaxed text-lg">
        Această politică explică modul în care colectăm, folosim și protejăm datele dumneavoastră personale.
      </p>

      <div class="space-y-10">

        <section>
          <h2 class="text-2xl font-semibold text-purple-700 mb-3">1. Date colectate</h2>
          <p class="text-gray-700 leading-relaxed">
            Colectăm doar datele necesare pentru funcționarea platformei: nume, email, progres în cursuri.
          </p>
        </section>

        <section>
          <h2 class="text-2xl font-semibold text-purple-700 mb-3">2. Utilizarea datelor</h2>
          <p class="text-gray-700 leading-relaxed">
            Datele sunt folosite exclusiv pentru accesul la cursuri, notificări și suport tehnic.
          </p>
        </section>

        <section>
          <h2 class="text-2xl font-semibold text-purple-700 mb-3">3. Securitatea datelor</h2>
          <p class="text-gray-700 leading-relaxed">
            Implementăm măsuri tehnice pentru protejarea informațiilor împotriva accesului neautorizat.
          </p>
        </section>

        <section>
          <h2 class="text-2xl font-semibold text-purple-700 mb-3">4. Partajarea datelor</h2>
          <p class="text-gray-700 leading-relaxed">
            Nu vindem și nu partajăm datele cu terți, cu excepția serviciilor strict necesare (ex: procesatori de plăți).
          </p>
        </section>

        <section>
          <h2 class="text-2xl font-semibold text-purple-700 mb-3">5. Drepturile utilizatorilor</h2>
          <p class="text-gray-700 leading-relaxed">
            Puteți solicita oricând ștergerea contului sau exportul datelor personale.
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