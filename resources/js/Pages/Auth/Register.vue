<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const form = useForm({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
})

const submit = () => {
  form.post(route('register'), {
    onFinish: () => form.reset('password', 'password_confirmation'),
  })
}
</script>

<template>
  <GuestLayout>

    <Head title="Înregistrare" />

    <div class="min-h-screen flex flex-col lg:flex-row">

      <!-- ⭐ LEFT SIDE — PREMIUM GRADIENT -->
      <div class="relative hidden lg:flex items-center justify-center w-1/2 bg-gradient-to-br from-indigo-700 via-purple-700 to-indigo-900">

        <!-- Glow accents -->
        <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-purple-500/30 blur-3xl rounded-full"></div>
        <div class="absolute top-10 right-10 w-72 h-72 bg-indigo-400/20 blur-3xl rounded-full"></div>

        <!-- Content -->
        <div class="relative z-10 px-16 text-white">
          <h1 class="text-6xl font-extrabold mb-6 leading-tight drop-shadow-2xl">
            Învață tehnologia viitorului
          </h1>

          <p class="text-lg text-white/90 max-w-md leading-relaxed">
            Intră într-o platformă premium de programare, construită pentru performanță,
            claritate și rezultate reale. Transformă-ți cariera cu un mediu modern și profesionist.
          </p>
        </div>

      </div>

      <!-- ⭐ RIGHT SIDE — FORM -->
      <div class="flex items-center justify-center w-full lg:w-1/2 bg-gray-50 py-20 px-6">

        <div class="w-full max-w-xl bg-white shadow-2xl rounded-3xl p-12 border border-gray-200">

          <h2 class="text-4xl font-bold text-gray-900 text-center mb-10">
            Creează-ți contul
          </h2>

          <form @submit.prevent="submit" class="space-y-8">

            <!-- NAME -->
            <div>
              <InputLabel for="name" value="Nume complet" />
              <TextInput
                id="name"
                type="text"
                class="mt-1 block w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-indigo-600"
                v-model="form.name"
                required
                autofocus
                placeholder="Ex: Dragos Ionescu"
              />
              <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <!-- EMAIL -->
            <div>
              <InputLabel for="email" value="Email" />
              <TextInput
                id="email"
                type="email"
                class="mt-1 block w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-indigo-600"
                v-model="form.email"
                required
                placeholder="exemplu@email.com"
              />
              <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <!-- PASSWORD -->
            <div>
              <InputLabel for="password" value="Parolă" />
              <TextInput
                id="password"
                type="password"
                class="mt-1 block w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-indigo-600"
                v-model="form.password"
                required
                placeholder="********"
              />
              <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <!-- CONFIRM PASSWORD -->
            <div>
              <InputLabel for="password_confirmation" value="Confirmă parola" />
              <TextInput
                id="password_confirmation"
                type="password"
                class="mt-1 block w-full rounded-xl border-gray-300 focus:ring-2 focus:ring-indigo-600"
                v-model="form.password_confirmation"
                required
                placeholder="********"
              />
            </div>

            <!-- BUTTON -->
            <PrimaryButton
              class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold shadow-lg transition text-lg"
              :class="{ 'opacity-25': form.processing }"
              :disabled="form.processing"
            >
              Creează contul
            </PrimaryButton>

          </form>

          <p class="text-center text-gray-600 mt-12 text-lg">
            Ai deja cont?
            <Link href="/login" class="text-indigo-600 font-semibold hover:underline">
              Autentifică-te
            </Link>
          </p>

        </div>

      </div>

    </div>

  </GuestLayout>
</template>