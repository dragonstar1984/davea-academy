<script setup>
import { Link } from '@inertiajs/vue3'
</script>

<template>
  <div class="min-h-screen flex flex-col bg-gray-50">

    <!-- HEADER PREMIUM -->
    <header class="bg-white/80 backdrop-blur shadow-sm sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <!-- LOGO + SLOGAN -->
        <div class="flex flex-col">
          <Link href="/" class="text-3xl font-extrabold tracking-tight text-indigo-700 leading-none">
            DAVEA <span class="text-gray-900">Academy</span>
          </Link>

          <p class="text-xs md:text-sm bg-gradient-to-r from-indigo-400 to-purple-300 bg-clip-text text-transparent font-semibold tracking-wide mt-1">
            Acolo unde viitorul se scrie în lumină.
          </p>
        </div>

        <!-- NAVIGATION -->
        <nav class="hidden md:flex gap-8 text-gray-700 font-medium">

          <Link href="/" class="hover:text-indigo-600 transition">Acasă</Link>
          <Link href="/cursuri" class="hover:text-indigo-600 transition">Cursuri</Link>
          <Link href="/despre-noi" class="hover:text-indigo-600 transition">Despre noi</Link>
          <Link href="/cum-functioneaza" class="hover:text-indigo-600 transition">Cum funcționează</Link>
          <Link href="/testimoniale" class="hover:text-indigo-600 transition">Testimoniale</Link>
          <Link href="/contact" class="hover:text-indigo-600 transition">Contact</Link>
          <Link href="/faq" class="hover:text-indigo-600 transition">FAQ</Link>

          <Link href="/login" class="hover:text-indigo-600 transition">Autentificare</Link>

          <Link
            href="/inregistrare"
            class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition"
          >
            Înregistrare
          </Link>

        </nav>

      </div>
    </header>

    <!-- CONTENT -->
    <main class="flex-1">
      <slot />
    </main>

    <!-- FOOTER PREMIUM -->
    <footer class="bg-gray-900 text-gray-300 py-16 mt-20">
      <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-12">

        <!-- COL 1 -->
        <div>
          <h3 class="text-white text-2xl font-bold mb-4">DAVEA Academy</h3>
          <p class="text-gray-400 leading-relaxed">
            Platformă premium de formare în programare, creată pentru cei care aspiră la excelență.
          </p>

          <!-- EMAIL OFICIAL -->
          <p class="text-gray-400 mt-4">
            Email:
            <a href="mailto:contact@davea.ro" class="hover:text-white transition">
              contact@davea.ro
            </a>
          </p>
        </div>

        <!-- COL 2 -->
        <div>
          <h3 class="text-white text-xl font-semibold mb-4">Linkuri utile</h3>
          <ul class="space-y-2 text-gray-400">
            <li><Link href="/" class="hover:text-white transition">Acasă</Link></li>
            <li><Link href="/cursuri" class="hover:text-white transition">Cursuri</Link></li>
            <li><Link href="/despre-noi" class="hover:text-white transition">Despre noi</Link></li>
            <li><Link href="/cum-functioneaza" class="hover:text-white transition">Cum funcționează</Link></li>

            <!-- Link către instrucțiuni bancare (pagina corectă) -->
            <li><Link href="/cum-functioneaza#plata" class="hover:text-white transition">Plată & Instrucțiuni bancare</Link></li>

            <li><Link href="/testimoniale" class="hover:text-white transition">Testimoniale</Link></li>
            <li><Link href="/contact" class="hover:text-white transition">Contact</Link></li>
            <li><Link href="/faq" class="hover:text-white transition">FAQ</Link></li>
          </ul>
        </div>

        <!-- COL 3 -->
        <div>
          <h3 class="text-white text-xl font-semibold mb-4">Legal</h3>
          <ul class="space-y-2 text-gray-400">
            <li><Link href="/termeni-si-conditii" class="hover:text-white transition">Termeni și condiții</Link></li>
            <li><Link href="/politica-de-confidentialitate" class="hover:text-white transition">Politica de confidențialitate</Link></li>
            <li><Link href="/politica-de-rambursare" class="hover:text-white transition">Politica de rambursare</Link></li>
          </ul>
        </div>

      </div>

      <div class="text-center text-gray-500 mt-12 text-sm">
        © {{ new Date().getFullYear() }} DAVEA Academy — Toate drepturile rezervate.
      </div>
    </footer>

  </div>
</template>