<script setup>
import Checkbox from '@/Components/Checkbox.vue'
import GuestLayout from '@/Layouts/GuestLayout.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import TextInput from '@/Components/TextInput.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

defineProps({
  canResetPassword: Boolean,
  status: String,
})

const form = useForm({
  email: '',
  password: '',
  remember: false,
})

const submit = () => {
  form.post('/login', {
    onFinish: () => form.reset('password'),
  })
}
</script>

<template>
  <GuestLayout>

    <Head title="Autentificare" />

    <div class="min-h-screen flex items-center justify-center relative overflow-hidden px-6 py-20 bg-gradient-to-br from-indigo-700 via-purple-700 to-indigo-900">

      <div class="absolute -top-20 -left-20 w-96 h-96 bg-purple-600/40 blur-3xl rounded-full animate-pulse"></div>
      <div class="absolute bottom-0 right-0 w-80 h-80 bg-indigo-500/30 blur-3xl rounded-full animate-pulse"></div>

      <div class="relative z-10 w-full max-w-md bg-white/10 backdrop-blur-xl rounded-3xl shadow-2xl p-10 border border-white/20 ring-1 ring-white/10
                  animate-[fadeInUp_0.6s_ease-out]">

        <img src="/images/contact/logo_davea.jpg" class="w-24 mx-auto mb-6 drop-shadow-lg opacity-100" />

        <h1 class="text-4xl font-extrabold text-center mb-4 bg-gradient-to-r from-white to-indigo-200 bg-clip-text text-transparent">
          Autentificare
        </h1>

        <p class="text-center text-white/70 mb-10">
          Bine ai revenit! Continuă-ți transformarea profesională.
        </p>

        <div v-if="status" class="mb-4 text-sm font-medium text-green-300 text-center">
          {{ status }}
        </div>

        <form @submit.prevent="submit" class="space-y-6">

          <div>
            <InputLabel for="email" value="Email" class="text-white" />
            <TextInput
              id="email"
              type="email"
              class="mt-1 block w-full rounded-xl bg-white/20 border-white/30 text-white placeholder-white/60 focus:ring-2 focus:ring-indigo-400"
              v-model="form.email"
              required
              autofocus
              autocomplete="username"
              placeholder="exemplu@email.com"
            />
            <InputError class="mt-2 text-red-300" :message="form.errors.email" />
          </div>

          <div>
            <InputLabel for="password" value="Parolă" class="text-white" />
            <TextInput
              id="password"
              type="password"
              class="mt-1 block w-full rounded-xl bg-white/20 border-white/30 text-white placeholder-white/60 focus:ring-2 focus:ring-indigo-400"
              v-model="form.password"
              required
              autocomplete="current-password"
              placeholder="********"
            />
            <InputError class="mt-2 text-red-300" :message="form.errors.password" />
          </div>

          <div class="flex items-center">
            <Checkbox name="remember" v-model:checked="form.remember" />
            <span class="ml-2 text-sm text-white/80">Ține-mă minte</span>
          </div>

          <div class="flex items-center justify-between">

            <Link
              v-if="canResetPassword"
              href="/forgot-password"
              class="text-sm text-white/80 hover:text-white underline"
            >
              Ai uitat parola?
            </Link>

            <PrimaryButton
              class="ml-4 w-full py-3 bg-indigo-600 hover:bg-indigo-700 rounded-xl font-semibold shadow-lg transition text-white
                     hover:-translate-y-0.5 hover:shadow-xl"
              :class="{ 'opacity-25': form.processing }"
              :disabled="form.processing"
            >
              Autentificare
            </PrimaryButton>

          </div>

        </form>

        <p class="text-center text-white/70 mt-8">
          Nu ai încă un cont?
          <Link href="/register" class="text-white font-semibold hover:underline">
            Creează unul
          </Link>
        </p>

      </div>

    </div>

  </GuestLayout>
</template>