<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Link, useForm } from '@inertiajs/vue3'

defineOptions({ layout: AdminLayout })

const form = useForm({
    name: '',
    email: '',
    password: '',
    role: 'student'
})

function submit() {
    form.post(route('admin.users.store'))
}
</script>

<template>
    <div class="p-6 text-white space-y-6">

        <h1 class="text-3xl font-bold mb-6">Adaugă utilizator nou</h1>

        <div class="bg-white/10 p-6 rounded-2xl border border-purple-300/20 shadow-xl space-y-6">

            <!-- NUME -->
            <div>
                <label class="block mb-1 text-purple-200">Nume</label>
                <input
                    v-model="form.name"
                    type="text"
                    class="w-full p-3 rounded-xl bg-white/20 text-white border border-purple-300/20"
                />
                <div v-if="form.errors.name" class="text-red-400 text-sm mt-1">{{ form.errors.name }}</div>
            </div>

            <!-- EMAIL -->
            <div>
                <label class="block mb-1 text-purple-200">Email</label>
                <input
                    v-model="form.email"
                    type="email"
                    class="w-full p-3 rounded-xl bg-white/20 text-white border border-purple-300/20"
                />
                <div v-if="form.errors.email" class="text-red-400 text-sm mt-1">{{ form.errors.email }}</div>
            </div>

            <!-- PAROLĂ -->
            <div>
                <label class="block mb-1 text-purple-200">Parolă</label>
                <input
                    v-model="form.password"
                    type="password"
                    class="w-full p-3 rounded-xl bg-white/20 text-white border border-purple-300/20"
                />
                <div v-if="form.errors.password" class="text-red-400 text-sm mt-1">{{ form.errors.password }}</div>
            </div>

            <!-- ROL -->
            <div>
                <label class="block mb-1 text-purple-200">Rol</label>
                <select
                    v-model="form.role"
                    class="w-full p-3 rounded-xl bg-white/20 text-white border border-purple-300/20"
                >
                    <option value="admin">Admin</option>
                    <option value="student">Student</option>
                </select>
                <div v-if="form.errors.role" class="text-red-400 text-sm mt-1">{{ form.errors.role }}</div>
            </div>

            <!-- BUTOANE -->
            <div class="flex justify-between mt-6">

                <Link
                    :href="route('admin.users.index')"
                    class="px-6 py-3 rounded-xl bg-gray-600 hover:bg-gray-700 transition"
                >
                    Înapoi
                </Link>

                <button
                    @click="submit"
                    class="px-6 py-3 rounded-xl bg-purple-600 hover:bg-purple-700 transition"
                >
                    Creează utilizator
                </button>

            </div>

        </div>

    </div>
</template>