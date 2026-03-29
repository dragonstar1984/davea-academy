<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
defineOptions({ layout: AdminLayout })

import { useForm, Link } from '@inertiajs/vue3'

const props = defineProps({
    categories: Array,
    course: Object
})

const form = useForm({
    category_id: props.course.category_id,
    title: props.course.title,
    slug: props.course.slug,
    description: props.course.description,
    price: props.course.price,
    image: null,
    status: props.course.status,

    promo_percent: props.course.promo_percent ?? '',
    promo_limit: props.course.promo_limit ?? '',
    promo_expires_at: props.course.promo_expires_at
        ? props.course.promo_expires_at.substring(0, 10)
        : '',
})

function submit() {
    form.put(route('admin.courses.update', { course: props.course.id }))
}
</script>

<template>
    <div class="p-6 max-w-3xl mx-auto text-white">

        <h1 class="text-3xl font-bold mb-6">Editează cursul</h1>

        <form @submit.prevent="submit" enctype="multipart/form-data" class="space-y-6">

            <!-- TITLU -->
            <div>
                <label class="block mb-1 text-purple-200">Titlu</label>
                <input
                    v-model="form.title"
                    class="w-full border border-purple-300/30 bg-white/10 text-white p-2 rounded"
                />
            </div>

            <!-- SLUG -->
            <div>
                <label class="block mb-1 text-purple-200">Slug</label>
                <input
                    v-model="form.slug"
                    class="w-full border border-purple-300/30 bg-white/10 text-white p-2 rounded"
                />
            </div>

            <!-- DESCRIERE -->
            <div>
                <label class="block mb-1 text-purple-200">Descriere</label>
                <textarea
                    v-model="form.description"
                    rows="6"
                    class="w-full border border-purple-300/30 bg-white/10 text-white p-2 rounded"
                ></textarea>
            </div>

            <!-- PREȚ -->
            <div>
                <label class="block mb-1 text-purple-200">Preț</label>
                <input
                    type="number"
                    step="0.01"
                    v-model="form.price"
                    class="w-full border border-purple-300/30 bg-white/10 text-white p-2 rounded"
                />
            </div>

            <!-- 🔥 PROMO PERCENT -->
            <div>
                <label class="block mb-1 text-purple-200">Promo Percent (%)</label>
                <input
                    type="number"
                    v-model="form.promo_percent"
                    min="1"
                    max="100"
                    class="w-full border border-purple-300/30 bg-white/10 text-white p-2 rounded"
                />
            </div>

            <!-- 🔥 PROMO LIMIT -->
            <div>
                <label class="block mb-1 text-purple-200">Promo Limit</label>
                <input
                    type="number"
                    v-model="form.promo_limit"
                    min="1"
                    class="w-full border border-purple-300/30 bg-white/10 text-white p-2 rounded"
                />
            </div>

            <!-- 🔥 PROMO EXPIRATION -->
            <div>
                <label class="block mb-1 text-purple-200">Promo Expiră La</label>
                <input
                    type="date"
                    v-model="form.promo_expires_at"
                    class="w-full border border-purple-300/30 bg-white/10 text-white p-2 rounded"
                />
            </div>

            <!-- CATEGORIE -->
            <div>
                <label class="block mb-1 text-purple-200">Categorie</label>
                <select
                    v-model="form.category_id"
                    class="w-full border border-purple-300/30 bg-white/10 text-white p-2 rounded"
                >
                    <option disabled value="">Selectează categoria</option>

                    <option
                        v-for="cat in categories"
                        :value="cat.id"
                        :key="cat.id"
                        class="text-black"
                    >
                        {{ cat.name }}
                    </option>
                </select>
            </div>

            <!-- IMAGINE NOUĂ -->
            <div>
                <label class="block mb-1 text-purple-200">Imagine nouă (opțional)</label>
                <input
                    type="file"
                    @change="form.image = $event.target.files[0]"
                    class="text-white"
                />
            </div>

            <!-- STATUS -->
            <div>
                <label class="block mb-1 text-purple-200">Status</label>
                <select
                    v-model="form.status"
                    class="w-full border border-purple-300/30 bg-white/10 text-white p-2 rounded"
                >
                    <option value="draft" class="text-black">Draft</option>
                    <option value="published" class="text-black">Publicat</option>
                </select>
            </div>

            <!-- SUBMIT -->
            <button
                class="px-6 py-2 bg-purple-600 hover:bg-purple-700 transition rounded-xl text-white font-semibold"
            >
                Salvează modificările
            </button>

        </form>
    </div>
</template>