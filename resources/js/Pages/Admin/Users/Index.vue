<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Link } from '@inertiajs/vue3'

defineOptions({ layout: AdminLayout })

const props = defineProps({
    users: Array
})
</script>

<template>
    <div class="p-6 text-white space-y-6">

        <div class="flex justify-between items-center">
            <h1 class="text-3xl font-bold">Gestionare utilizatori</h1>

            <Link
                :href="route('admin.users.create')"
                class="px-6 py-3 rounded-xl bg-purple-600 hover:bg-purple-700 transition"
            >
                Adaugă utilizator
            </Link>
        </div>

        <table class="w-full bg-white/10 border border-purple-300/20 rounded-xl">
            <thead>
                <tr class="border-b border-purple-300/20">
                    <th class="py-3 px-4">ID</th>
                    <th class="py-3 px-4">Nume</th>
                    <th class="py-3 px-4">Email</th>
                    <th class="py-3 px-4">Rol</th>
                    <th class="py-3 px-4 text-right">Acțiuni</th>
                </tr>
            </thead>

            <tbody>
                <tr v-for="user in users" :key="user.id" class="border-b border-purple-300/10">
                    <td class="py-3 px-4">{{ user.id }}</td>
                    <td class="py-3 px-4">{{ user.name }}</td>
                    <td class="py-3 px-4">{{ user.email }}</td>
                    <td class="py-3 px-4 capitalize">{{ user.role }}</td>

                    <td class="py-3 px-4 text-right space-x-4">

                        <Link
                            :href="route('admin.users.edit', user.id)"
                            class="text-blue-300 hover:text-blue-400 font-semibold"
                        >
                            Editează
                        </Link>

                        <Link
                            :href="route('admin.users.destroy', user.id)"
                            method="post"
                            as="button"
                            class="text-red-300 hover:text-red-400 font-semibold"
                        >
                            Șterge
                        </Link>

                    </td>
                </tr>
            </tbody>
        </table>

    </div>
</template>