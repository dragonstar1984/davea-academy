<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
defineOptions({ layout: AdminLayout })

import { useForm, usePage, Link } from '@inertiajs/vue3'

const moduleData = usePage().props.module

const form = useForm({
    title: '',
    slug: '',
    content_type: 'text',
    content_path: '',
    is_free: false,
    order: '',
    file: null,
})

function submit() {
    form.post(route('admin.modules.lessons.store', moduleData.id), {
        forceFormData: true
    })
}
</script>

<template>
    <div class="p-6 max-w-3xl mx-auto text-white space-y-6">

        <h1 class="text-3xl font-bold">
            Adaugă lecție pentru modulul:
            <span class="text-purple-300">{{ moduleData.title }}</span>
        </h1>

        <form @submit.prevent="submit" class="space-y-6">

            <div>
                <label class="block mb-1 text-purple-200">Titlu lecție</label>
                <input
                    v-model="form.title"
                    class="w-full border border-purple-300/30 bg-white/10 text-white p-2 rounded"
                />
            </div>

            <div>
                <label class="block mb-1 text-purple-200">Slug</label>
                <input
                    v-model="form.slug"
                    class="w-full border border-purple-300/30 bg-white/10 text-white p-2 rounded"
                />
            </div>

            <div>
                <label class="block mb-1 text-purple-200">Tip conținut</label>
                <select
                    v-model="form.content_type"
                    class="w-full border border-purple-300/30 bg-white/10 text-white p-2 rounded"
                >
                    <option value="text" class="text-black">Text</option>
                    <option value="pdf" class="text-black">PDF</option>
                    <option value="audio" class="text-black">Audio</option>
                    <option value="video" class="text-black">Video</option>
                </select>
            </div>

            <div>
                <label class="block mb-1 text-purple-200">Fișier (PDF / Video / Audio)</label>
                <input
                    type="file"
                    @change="form.file = $event.target.files[0]"
                    class="text-white"
                />
            </div>

            <div>
                <label class="block mb-1 text-purple-200">Ordine</label>
                <input
                    type="number"
                    v-model="form.order"
                    class="w-full border border-purple-300/30 bg-white/10 text-white p-2 rounded"
                />
            </div>

            <div class="flex items-center gap-4">
                <button
                    class="px-6 py-2 bg-green-600 hover:bg-green-700 transition rounded-xl text-white font-semibold"
                    :disabled="form.processing"
                >
                    Salvează lecția
                </button>

                <Link
                    :href="route('admin.modules.lessons.index', moduleData.id)"
                    class="px-6 py-2 bg-gray-600 hover:bg-gray-700 transition rounded-xl text-white"
                >
                    Înapoi
                </Link>
            </div>

        </form>
    </div>
</template>