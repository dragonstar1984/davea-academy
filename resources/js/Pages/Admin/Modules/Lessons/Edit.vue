<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
defineOptions({ layout: AdminLayout })

import { useForm, usePage, Link } from '@inertiajs/vue3'

const moduleData = usePage().props.module
const lesson = usePage().props.lesson
const fileUrl = usePage().props.fileUrl

const form = useForm({
    title: lesson.title,
    slug: lesson.slug,
    content_type: lesson.content_type,
    content_path: lesson.content_path,
    is_free: lesson.is_free,
    order: lesson.order,
    file: null,
})

function submit() {
    form.post(route('admin.modules.lessons.update', [moduleData.id, lesson.id]), {
        forceFormData: true,
        _method: 'put'
    })
}
</script>

<template>
    <div class="p-6 max-w-3xl mx-auto text-white space-y-6">

        <h1 class="text-3xl font-bold">
            Editează lecția:
            <span class="text-purple-300">{{ lesson.title }}</span>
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
                <label class="block mb-1 text-purple-200">Fișier nou (opțional)</label>
                <input
                    type="file"
                    @change="form.file = $event.target.files[0]"
                    class="text-white"
                />
            </div>

            <div v-if="fileUrl" class="mt-6 p-4 border border-purple-300/20 bg-white/5 rounded-xl">

                <h2 class="font-semibold mb-3 text-purple-200">Fișier existent:</h2>

                <iframe
                    v-if="lesson.content_type === 'pdf'"
                    :src="fileUrl"
                    class="w-full h-96 border rounded"
                ></iframe>

                <video
                    v-if="lesson.content_type === 'video'"
                    controls
                    class="w-full rounded shadow"
                >
                    <source :src="fileUrl" type="video/mp4">
                </video>

                <audio
                    v-if="lesson.content_type === 'audio'"
                    controls
                    class="w-full mt-4"
                >
                    <source :src="fileUrl" type="audio/mpeg">
                </audio>

                <div
                    v-if="lesson.content_type === 'text'"
                    class="p-3 bg-white/10 border border-purple-300/20 rounded text-purple-100"
                >
                    {{ lesson.content_path }}
                </div>

                <a
                    :href="fileUrl"
                    download
                    class="inline-block mt-4 px-4 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition"
                >
                    Descarcă fișierul
                </a>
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
                    class="px-6 py-2 bg-blue-600 hover:bg-blue-700 transition rounded-xl text-white font-semibold"
                    :disabled="form.processing"
                >
                    Salvează modificările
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