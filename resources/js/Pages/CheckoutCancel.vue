<script setup>
import { Head } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

defineProps({
  message: String,
})
</script>

<template>
  <Head title="Plată anulată" />
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Plată anulată</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">
            <p>{{ message }}</p>
            <p class="mt-4">
              Poți încerca din nou sau ne poți contacta dacă întâmpini probleme.
            </p>

            <a
              :href="route('courses.index')"
              class="mt-6 inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-900 focus:outline-none focus:border-red-900 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150"
            >
              Înapoi la Cursuri
            </a>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
