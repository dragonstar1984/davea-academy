<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
defineOptions({ layout: AdminLayout })

import { useForm, usePage, Link } from '@inertiajs/vue3'

const course = usePage().props.course

const form = useForm({
    title: '',
    order: '',
})

function submit() {
    form.post(route('admin.courses.modules.store', course.id))
}
</script>

<template>
    <div class="p-6 max-w-2xl mx-auto text-white space-y-6">

        <h1 class="text-3xl font-bold">
            Adaugă modul pentru cursul:
            <span class="text-purple-300">{{ course.title }}</span>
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
                    class="px-6 py-2 bg-green-600 hover:bg-green-700 transition rounded-xl text-white font-semibold"
                    :disabled="form.processing"
                >
                    Salvează modul
                </button>

                <Link
                    :href="route('admin.courses.modules.index', course.id)"
                    class="px-6 py-2 bg-gray-600 hover:bg-gray-700 transition rounded-xl text-white"
                >
                    Înapoi
                </Link>
            </div>

        </form>
    </div>
</template>