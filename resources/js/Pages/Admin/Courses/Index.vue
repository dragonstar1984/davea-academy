<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
defineOptions({ layout: AdminLayout })

import { Link } from '@inertiajs/vue3'

defineProps({
    courses: Object
})
</script>

<template>
    <div class="p-6">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-white">Cursuri</h1>

            <Link
                :href="route('admin.courses.create')"
                class="px-4 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition"
            >
                Adaugă curs
            </Link>
        </div>

        <table class="w-full bg-white/10 backdrop-blur-xl border border-purple-300/20 shadow-xl rounded-xl text-white">
            <thead>
                <tr class="border-b border-purple-300/20">
                    <th class="p-3 text-left">Titlu</th>
                    <th class="p-3 text-left">Categorie</th>
                    <th class="p-3 text-left">Preț</th>
                    <th class="p-3 text-left">Promo</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left">Acțiuni</th>
                </tr>
            </thead>

            <tbody>
                <tr
                    v-for="item in courses.data"
                    :key="item.id"
                    class="border-b border-purple-300/10 hover:bg-white/5 transition"
                >
                    <!-- TITLU -->
                    <td class="p-3 font-semibold">
                        {{ item.title }}
                    </td>

                    <!-- CATEGORIE -->
                    <td class="p-3">
                        {{ item.category?.name }}
                    </td>

                    <!-- PREȚ -->
                    <td class="p-3">
                        <template v-if="item.is_promo_active">
                            <span class="line-through text-gray-300">{{ item.price }} lei</span>
                            <br>
                            <span class="text-green-300 font-bold">{{ item.discounted_price }} lei</span>
                        </template>

                        <template v-else>
                            {{ item.price ?? 'Gratuit' }}
                        </template>
                    </td>

                    <!-- PROMO INFO -->
                    <td class="p-3">

                        <!-- Dacă promo este activă -->
                        <div v-if="item.is_promo_active" class="space-y-1">

                            <span class="px-3 py-1 bg-red-600 text-white rounded-full text-xs font-bold">
                                -{{ item.promo_percent }}%
                            </span>

                            <div class="text-xs text-gray-300">
                                <span v-if="item.promo_limit">
                                    Folosite: {{ item.promo_used }} / {{ item.promo_limit }}
                                </span>
                            </div>

                            <div v-if="item.promo_expires_at" class="text-xs text-yellow-300">
                                Expiră: {{ new Date(item.promo_expires_at).toLocaleDateString() }}
                            </div>

                        </div>

                        <!-- Dacă promo este expirată -->
                        <div v-else-if="item.promo_percent && item.promo_expires_at && new Date(item.promo_expires_at) < new Date()">
                            <span class="px-3 py-1 bg-gray-600 text-white rounded-full text-xs font-bold">
                                Expirată
                            </span>
                        </div>

                        <!-- Dacă promo este epuizată -->
                        <div v-else-if="item.promo_limit && item.promo_used >= item.promo_limit">
                            <span class="px-3 py-1 bg-gray-600 text-white rounded-full text-xs font-bold">
                                Epuizată
                            </span>
                        </div>

                        <!-- Dacă nu există promo -->
                        <div v-else>
                            <span class="text-gray-400 text-xs">—</span>
                        </div>

                    </td>

                    <!-- STATUS CURS -->
                    <td class="p-3 capitalize">
                        {{ item.status }}
                    </td>

                    <!-- ACȚIUNI -->
                    <td class="p-3 flex gap-2">

                        <Link
                            :href="route('admin.courses.show', { course: item.id })"
                            class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition"
                        >
                            Administrează
                        </Link>

                        <Link
                            :href="route('admin.courses.edit', { course: item.id })"
                            class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition"
                        >
                            Editează
                        </Link>

                        <Link
                            :href="route('admin.courses.destroy', { course: item.id })"
                            method="delete"
                            as="button"
                            class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition"
                        >
                            Șterge
                        </Link>

                    </td>
                </tr>
            </tbody>
        </table>

    </div>
</template>