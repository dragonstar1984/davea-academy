<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
defineOptions({ layout: AdminLayout })

import { Link, usePage, router } from '@inertiajs/vue3'
import draggable from 'vuedraggable'

const moduleData = usePage().props.module
const lessons = usePage().props.lessons

function updateOrder() {
    const ordered = lessons.map((l, index) => ({
        id: l.id,
        order: index + 1
    }))

    router.post(route('admin.modules.lessons.reorder', moduleData.id), {
        ordered
    })
}
</script>

<template>
    <div class="p-6 space-y-6 text-white">

        <h1 class="text-3xl font-bold">
            Lecții pentru modulul:
            <span class="text-purple-300">{{ moduleData.title }}</span>
        </h1>

        <div>
            <Link
                :href="route('admin.modules.lessons.create', moduleData.id)"
                class="px-4 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition"
            >
                + Adaugă lecție
            </Link>
        </div>

        <div class="bg-white/10 backdrop-blur-xl border border-purple-300/20 shadow-xl rounded-xl p-6">

            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-purple-300/20">
                        <th class="py-3">Titlu</th>
                        <th class="py-3">Tip conținut</th>
                        <th class="py-3">Ordine</th>
                        <th class="py-3">Acțiuni</th>
                    </tr>
                </thead>

                <draggable
                    v-model="lessons"
                    item-key="id"
                    @end="updateOrder"
                    tag="tbody"
                >
                    <template #item="{ element: lesson }">
                        <tr class="border-b border-purple-300/10 hover:bg-white/5 transition cursor-move">

                            <td class="py-3">{{ lesson.title }}</td>
                            <td class="py-3 capitalize">{{ lesson.content_type }}</td>
                            <td class="py-3">{{ lesson.order }}</td>

                            <td class="py-3 space-x-3">

                                <Link
                                    :href="route('admin.modules.lessons.edit', [moduleData.id, lesson.id])"
                                    class="text-yellow-400 hover:underline"
                                >
                                    Editare
                                </Link>

                                <Link
                                    :href="route('admin.modules.lessons.destroy', [moduleData.id, lesson.id])"
                                    method="delete"
                                    as="button"
                                    class="text-red-400 hover:underline"
                                >
                                    Ștergere
                                </Link>

                            </td>
                        </tr>
                    </template>
                </draggable>

                <tr v-if="lessons.length === 0">
                    <td colspan="4" class="py-6 text-center text-purple-200">
                        Nu există lecții în acest modul încă.
                    </td>
                </tr>

            </table>

        </div>

    </div>
</template>