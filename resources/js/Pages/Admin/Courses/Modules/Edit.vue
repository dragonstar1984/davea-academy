<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
defineOptions({ layout: AdminLayout })

import { useForm, usePage, Link } from '@inertiajs/vue3'

// 🔥 Luăm toate props-urile trimise din controller
const page = usePage()

const course = page.props.course
const moduleData = page.props.module
const lessons = page.props.lessons   // lecțiile modulului

// 🔥 Formularul pentru editarea modulului
const form = useForm({
    title: moduleData.title,
    order: moduleData.order,
})

// 🔥 Submit pentru update modul
function submit() {
    form.post(route('admin.courses.modules.update', [course.id, moduleData.id]), {
        _method: 'put'
    })
}
</script>

<template>
    <div class="p-6 max-w-2xl mx-auto text-white space-y-6">

        <h1 class="text-3xl font-bold">
            Editează modulul:
            <span class="text-purple-300">{{ moduleData.title }}</span>
        </h1>

        <form @submit.prevent="submit" class="space-y-6">

            <div>
                <label class="block mb-1 text-purple-200">Titlu modul</label>
                <input
                    v-model="form.title"
                    class="w-full border border-purple-300/30 bg-white/10 text-white p-2 rounded"
                />
                <div v-if="form.errors.title" class="text-red-400 text-sm mt-1">
                    {{ form.errors.title }}
                </div>
            </div>

            <div>
                <label class="block mb-1 text-purple-200">Ordine</label>
                <input
                    type="number"
                    v-model="form.order"
                    class="w-full border border-purple-300/30 bg-white/10 text-white p-2 rounded"
                />
                <div v-if="form.errors.order" class="text-red-400 text-sm mt-1">
                    {{ form.errors.order }}
                </div>
            </div>

            <div class="flex items-center gap-4">
                <button
                    class="px-6 py-2 bg-blue-600 hover:bg-blue-700 transition rounded-xl text-white font-semibold"
                    :disabled="form.processing"
                >
                    Salvează modificările
                </button>

                <Link
                    :href="route('admin.courses.modules.index', course.id)"
                    class="px-6 py-2 bg-gray-600 hover:bg-gray-700 transition rounded-xl text-white"
                >
                    Înapoi
                </Link>
            </div>

        </form>

        <!-- 🔥 SECȚIUNEA DE LECȚII -->
        <h2 class="text-2xl font-bold mt-10 mb-4">
            Lecțiile acestui modul
        </h2>

        <!-- 🔥 BUTONUL DE ADĂUGARE LECȚIE (ruta corectă) -->
        <Link
            :href="route('admin.modules.lessons.create', moduleData.id)"
            class="px-4 py-2 bg-green-600 hover:bg-green-700 rounded text-white inline-block mb-4"
        >
            + Adaugă lecție
        </Link>

        <div v-if="lessons && lessons.length">
            <ul class="space-y-2">
                <li
                    v-for="lesson in lessons"
                    :key="lesson.id"
                    class="border border-purple-300/30 rounded px-3 py-2 bg-white/5 flex justify-between items-center"
                >
                    <div>
                        <div class="font-semibold">{{ lesson.title }}</div>
                        <div class="text-sm text-purple-200">
                            Ordine: {{ lesson.order ?? '—' }}
                        </div>
                    </div>

                    <!-- 🔥 LINK EDITARE LECȚIE (corect, fără 404) -->
                    <Link
                        :href="route('admin.modules.lessons.edit', [moduleData.id, lesson.id])"
                        class="text-blue-400 hover:underline"
                    >
                        Editează
                    </Link>
                </li>
            </ul>
        </div>

        <div v-else class="text-purple-200 italic">
            Acest modul nu are încă nicio lecție.
        </div>

    </div>
</template>