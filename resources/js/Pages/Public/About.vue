<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
</script>

<template>
  <PublicLayout>

    <!-- HERO PREMIUM -->
    <section class="py-28 bg-gradient-to-br from-indigo-700 via-purple-700 to-indigo-800 text-white text-center px-6">
      <h1 class="text-5xl md:text-6xl font-extrabold mb-6">Despre DAVEA Academy</h1>
      <p class="text-xl opacity-90 max-w-3xl mx-auto leading-relaxed">
        O academie modernă dedicată celor care aspiră la excelență în programare. Educație premium, structurată, clară și orientată spre rezultate reale.
      </p>
    </section>

    <!-- MISIUNE PREMIUM -->
    <section class="py-24 max-w-6xl mx-auto px-6">
      <h2 class="text-4xl font-bold mb-12 text-center">Misiunea noastră</h2>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">

        <!-- TEXT -->
        <div>
          <p class="text-gray-700 text-lg leading-relaxed">
            DAVEA Academy oferă cursuri premium de programare, construite cu atenție la detalii,
            explicații clare și proiecte practice. Credem într-o educație modernă, accesibilă și profundă,
            care transformă cursanții în profesioniști capabili să construiască aplicații reale.
          </p>

          <p class="text-gray-700 text-lg leading-relaxed mt-6">
            Scopul nostru este să oferim o experiență educațională completă, elegantă și eficientă,
            astfel încât fiecare cursant să poată progresa în ritmul său și să își construiască o carieră solidă în IT.
          </p>
        </div>

        <!-- IMAGINE MISIUNE PREMIUM -->
        <div class="flex justify-center">
          <img
            src="/images/about-mission-premium.jpg"
            alt="Misiune DAVEA Academy"
            class="w-full max-w-xl rounded-2xl shadow-2xl"
          />
        </div>

      </div>
    </section>

    <!-- VALORI PREMIUM -->
    <section class="py-24 bg-gray-100">
      <div class="max-w-6xl mx-auto px-6">
        <h2 class="text-4xl font-bold mb-16 text-center">Valorile care ne definesc</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">

          <div class="bg-white p-10 shadow-xl rounded-2xl text-center">
            <img src="/icons/value-quality.png" class="w-20 mx-auto mb-6" />
            <h3 class="text-2xl font-semibold mb-4">Calitate</h3>
            <p class="text-gray-600">
              Fiecare lecție este construită cu grijă pentru a oferi claritate maximă și înțelegere profundă.
            </p>
          </div>

          <div class="bg-white p-10 shadow-xl rounded-2xl text-center">
            <img src="/icons/value-transparency.png" class="w-20 mx-auto mb-6" />
            <h3 class="text-2xl font-semibold mb-4">Transparență</h3>
            <p class="text-gray-600">
              Fără promisiuni false. Doar conținut real, util și aplicabil în proiecte profesionale.
            </p>
          </div>

          <div class="bg-white p-10 shadow-xl rounded-2xl text-center">
            <img src="/icons/value-access.png" class="w-20 mx-auto mb-6" />
            <h3 class="text-2xl font-semibold mb-4">Accesibilitate</h3>
            <p class="text-gray-600">
              Oricine poate învăța programare dacă are resursele potrivite și o structură bine gândită.
            </p>
          </div>

        </div>
      </div>
    </section>

    <!-- CINE SUNTEM -->
    <section class="py-24 max-w-6xl mx-auto px-6">
      <h2 class="text-4xl font-bold mb-16 text-center">Cine suntem?</h2>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">

        <!-- TEXT -->
        <div>
          <h3 class="text-3xl font-semibold mb-6">DAVEA Academy</h3>
          <p class="text-gray-700 text-lg leading-relaxed">
            DAVEA Academy este o platformă dedicată formării în programare, creată pentru a oferi cursuri premium,
            structurate și orientate spre practică. Scopul nostru este să oferim o educație modernă, clară și eficientă,
            care să ajute cursanții să înțeleagă programarea în profunzime și să construiască proiecte reale,
            exact ca în industrie.
          </p>

          <p class="text-gray-700 text-lg leading-relaxed mt-6">
            Suntem dedicați excelenței și credem că fiecare cursant merită o experiență educațională de top,
            construită cu profesionalism și pasiune.
          </p>
        </div>

        <!-- LOGO / IMAGINE -->
        <div class="flex justify-center">
          <img
            src="/images/logo-section.png"
            alt="Logo DAVEA"
            class="w-64 h-64 rounded-full object-cover shadow-2xl"
          />
        </div>

      </div>
    </section>

    <!-- CTA FINAL -->
    <section class="py-24 bg-indigo-700 text-white text-center px-6">
      <h2 class="text-4xl font-bold mb-4">Ești gata să începi?</h2>
      <p class="text-lg opacity-90 mb-10">
        Descoperă programele noastre premium și începe transformarea ta în programare.
      </p>

      <a
        href="/cursuri"
        class="px-10 py-4 bg-white text-indigo-700 rounded-xl font-semibold shadow-lg hover:bg-gray-100 transition"
      >
        Vezi cursurile
      </a>
    </section>

  </PublicLayout>
</template>