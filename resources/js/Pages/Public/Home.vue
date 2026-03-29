<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';

defineProps({
  courses: Array
});

// Calea corectă pentru imagini în Vite + Laravel + subfolder
const base = import.meta.env.BASE_URL;
</script>

<template>
  <PublicLayout>

    <div class="min-h-screen bg-gray-50">

      <!-- HERO PREMIUM -->
      <section class="py-28 bg-gradient-to-br from-indigo-700 via-purple-700 to-indigo-800 text-white">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-16 items-center px-6">

          <!-- TEXT -->
          <div>
            <h1 class="text-5xl md:text-6xl font-extrabold leading-tight mb-6">
              Perfecționează-ți abilitățile.<br />
              Redefinește-ți viitorul.
            </h1>

            <p class="text-xl opacity-90 mb-6">
              Programe premium de programare în C#, PHP, HTML5, OOP, dezvoltare web și aplicații desktop —
              concepute pentru rezultate reale și evoluție profesională.
            </p>

            <p class="text-lg opacity-80 mb-10">
              Înveți cu explicații clare, proiecte reale și o structură gândită pentru progres constant.
            </p>

            <div class="flex gap-6">
              <a href="/cursuri"
                 class="px-10 py-4 bg-white text-indigo-700 rounded-xl font-semibold shadow-lg hover:bg-gray-100 transition">
                Explorează programele
              </a>

              <a href="/inregistrare"
                 class="px-10 py-4 bg-indigo-900 rounded-xl font-semibold shadow-lg hover:bg-indigo-950 transition">
                Începe transformarea
              </a>
            </div>
          </div>

          <!-- IMAGINE 3D HERO -->
          <div class="flex justify-center">
            <img
              :src="base + 'images/hero-3D.png'"
              alt="DAVEA Academy Hero"
              class="w-full max-w-md drop-shadow-2xl"
            />
          </div>

        </div>
      </section>



      <!-- DE CE SĂ ALEGI -->
      <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
          <h2 class="text-4xl font-bold text-center mb-16">De ce să alegi DAVEA Academy?</h2>

          <div class="grid grid-cols-1 md:grid-cols-4 gap-10">

            <div class="p-8 bg-white shadow-xl rounded-2xl text-center">
              <img src="/icons/education.png" class="w-32 mx-auto mb-4" />
              <h3 class="text-xl font-semibold mb-3">Excelență în educație</h3>
              <p class="text-gray-600">Programe structurate riguros, de la bază la avansat.</p>
            </div>

            <div class="p-8 bg-white shadow-xl rounded-2xl text-center">
              <img src="/icons/projects.png" class="w-32 mx-auto mb-4" />
              <h3 class="text-xl font-semibold mb-3">Proiecte reale</h3>
              <p class="text-gray-600">Aplicații practice exact ca în industrie.</p>
            </div>

            <div class="p-8 bg-white shadow-xl rounded-2xl text-center">
              <img src="/icons/premium.png" class="w-32 mx-auto mb-4" />
              <h3 class="text-xl font-semibold mb-3">Calitate premium</h3>
              <p class="text-gray-600">Materiale clare, elegante și bine organizate.</p>
            </div>

            <div class="p-8 bg-white shadow-xl rounded-2xl text-center">
              <img src="/icons/growth.png" class="w-32 mx-auto mb-4" />
              <h3 class="text-xl font-semibold mb-3">Evoluție reală</h3>
              <p class="text-gray-600">Construiești abilități și o mentalitate de profesionist.</p>
            </div>

          </div>
        </div>
      </section>



      <!-- CURSURILE NOASTRE -->
      <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
          <h2 class="text-4xl font-bold text-center mb-16">Programe premium create pentru performanță</h2>

          <p class="text-center text-gray-600 max-w-3xl mx-auto mb-16">
            Fiecare curs este construit ca o experiență educațională completă: clară, elegantă și profund practică.
          </p>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-12">

            <div class="bg-gray-50 p-8 rounded-2xl shadow-lg">
              <h3 class="text-2xl font-semibold mb-4">Programare în C#</h3>
              <ul class="text-gray-700 space-y-2">
                <li>• C# pentru începători</li>
                <li>• C# OOP</li>
                <li>• Aplicații desktop în C#</li>
              </ul>
            </div>

            <div class="bg-gray-50 p-8 rounded-2xl shadow-lg">
              <h3 class="text-2xl font-semibold mb-4">Dezvoltare Web</h3>
              <ul class="text-gray-700 space-y-2">
                <li>• HTML5 & CSS3</li>
                <li>• PHP pentru începători</li>
                <li>• PHP OOP</li>
                <li>• Laravel</li>
              </ul>
            </div>

            <div class="bg-gray-50 p-8 rounded-2xl shadow-lg">
              <h3 class="text-2xl font-semibold mb-4">Arhitectură și gândire de programator</h3>
              <ul class="text-gray-700 space-y-2">
                <li>• OOP aplicat</li>
                <li>• Structuri logice și algoritmi</li>
              </ul>
            </div>

          </div>
        </div>
      </section>



      <!-- TESTIMONIALE PREMIUM -->
      <section class="py-24 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6">
          <h2 class="text-4xl font-bold text-center mb-16">Ce spun cursanții noștri</h2>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

            <div class="bg-white p-8 rounded-2xl shadow-xl">
              <p class="text-gray-700 italic">
                „Am început fără experiență, iar acum dezvolt aplicații desktop în C#. Cursurile sunt clare și orientate spre practică.”
              </p>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-xl">
              <p class="text-gray-700 italic">
                „Am simțit pentru prima dată că învăț într-un mediu premium. Explicațiile sunt impecabile, proiectele sunt reale.”
              </p>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-xl">
              <p class="text-gray-700 italic">
                „Cursul de PHP OOP și Laravel m-a ajutat să-mi construiesc primul proiect web complet. Claritate rar întâlnită.”
              </p>
            </div>

          </div>
        </div>
      </section>



      <!-- CUM FUNCȚIONEAZĂ -->
      <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
          <h2 class="text-4xl font-bold text-center mb-16">Cum funcționează DAVEA Academy</h2>

          <p class="text-center text-gray-600 max-w-3xl mx-auto mb-16">
            Un proces simplu. O experiență premium.
          </p>

          <div class="grid grid-cols-1 md:grid-cols-5 gap-10 text-center">

            <div class="p-6 bg-gray-50 rounded-xl shadow">
              <img :src="base + 'steps/step1.png'" class="w-20 mx-auto mb-4" />
              <h3 class="font-semibold mb-2">1. Alegi programul potrivit</h3>
              <p class="text-gray-600">Vezi exact ce vei învăța și ce proiecte vei construi.</p>
            </div>

            <div class="p-6 bg-gray-50 rounded-xl shadow">
              <img :src="base + 'steps/step2.png'" class="w-20 mx-auto mb-4" />
              <h3 class="font-semibold mb-2">2. Parcurgi materiale premium</h3>
              <p class="text-gray-600">Explicații detaliate, exemple reale, cod comentat.</p>
            </div>

            <div class="p-6 bg-gray-50 rounded-xl shadow">
              <img :src="base + 'steps/step3.png'" class="w-20 mx-auto mb-4" />
              <h3 class="font-semibold mb-2">3. Aplici în proiecte practice</h3>
              <p class="text-gray-600">Construiești aplicații reale, exact ca în industrie.</p>
            </div>

            <div class="p-6 bg-gray-50 rounded-xl shadow">
              <img :src="base + 'steps/step4.png'" class="w-20 mx-auto mb-4" />
              <h3 class="font-semibold mb-2">4. Progresezi în ritmul tău</h3>
              <p class="text-gray-600">Acces pe viață la cursurile achiziționate.</p>
            </div>

            <div class="p-6 bg-gray-50 rounded-xl shadow">
              <img :src="base + 'steps/step5.png'" class="w-20 mx-auto mb-4" />
              <h3 class="font-semibold mb-2">5. Îți construiești portofoliul</h3>
              <p class="text-gray-600">Proiectele devin parte din portofoliul tău profesional.</p>
            </div>

          </div>
        </div>
      </section>

    </div>

  </PublicLayout>
</template>