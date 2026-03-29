<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
defineOptions({ layout: AdminLayout })

import { useForm, usePage, Link } from '@inertiajs/vue3'

const moduleData = usePage().props.module
const lesson = usePage().props.lesson

const form = useForm({
    title: lesson.title,
    content: lesson.content,
    order: lesson.order,
})

function submit() {
    form.put(route('admin.modules.lessons.update', {
        module: moduleData.id,
        lesson: lesson.id
    }))
}
</script>

<template>
    <div class="p-6 max-w-2xl mx-auto text-white space-y-6">

        <h1 class="text-3xl font-bold">
            Editează lecția:
            <span class="text-purple-300">{{ lesson.title }}</span>
        </h1>

        <form @submit.prevent="submit" class="space-y-6">

            <!-- TITLU -->
            <div>
                <label class="block mb-1 text-purple-200">Titlu lecție</label>
                <input
                    v-model="form.title"
                    class="w-full border border-purple-300/30 bg-white/10 text-white p-2 rounded"
                />
                <div v-if="form.errors.title" class="text-red-400 text-sm mt-1">
                    {{ form.errors.title }}
                </div>
            </div>

            <!-- CONȚINUT -->
            <div>
                <label class="block mb-1 text-purple-200">Conținut</label>
                <textarea
                    v-model="form.content"
                    rows="6"
                    class="w-full border border-purple-300/30 bg-white/10 text-white p-2 rounded"
                ></textarea>
                <div v-if="form.errors.content" class="text-red-400 text-sm mt-1">
                    {{ form.errors.content }}
                </div>
            </div>

            <!-- ORDINE -->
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

            <!-- BUTOANE -->
            <div class="flex items-center gap-4">
                <button
                    class="px-6 py-2 bg-blue-600 hover:bg-blue-700 transition rounded-xl text-white font-semibold"
                    :disabled="form.processing"
                >
                    Salvează modificările
                </button>

                <Link
                    :href="route('admin.modules.lessons.index', { module: moduleData.id })"
                    class="px-6 py-2 bg-gray-600 hover:bg-gray-700 transition rounded-xl text-white"
                >
                    Înapoi
                </Link>
            </div>

        </form>
    </div>
</template>