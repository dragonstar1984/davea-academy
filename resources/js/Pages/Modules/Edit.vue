<script setup>
import { useForm, Link } from '@inertiajs/vue3'

const props = defineProps({
    course: Object,
    module: Object
})

const form = useForm({
    title: props.module.title,
    order: props.module.order
})

function submit() {
    form.put(route('courses.modules.update', {
        course: props.course.id,
        module: props.module.id
    }))
}
</script>

<template>
    <div class="p-6 max-w-5xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">
            Editează modul:
            <span class="text-blue-600">{{ module.title }}</span>
        </h1>

        <div class="bg-white p-6 rounded-xl shadow-md border">
            <form @submit.prevent="submit" class="space-y-6">

                <div>
                    <label class="block mb-2 font-semibold text-gray-700">Titlu modul</label>
                    <input
                        v-model="form.title"
                        type="text"
                        class="border p-3 w-full rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Modifică titlul modulului"
                    />
                    <div v-if="form.errors.title" class="text-red-600 text-sm mt-1">
                        {{ form.errors.title }}
                    </div>
                </div>

                <div>
                    <label class="block mb-2 font-semibold text-gray-700">Ordine</label>
                    <input
                        v-model="form.order"
                        type="number"
                        class="border p-3 w-full rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Modifică ordinea"
                    />
                    <div v-if="form.errors.order" class="text-red-600 text-sm mt-1">
                        {{ form.errors.order }}
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <button
                        type="submit"
                        class="px-6 py-2.5 bg-green-600 hover:bg-green-700 transition text-white rounded-lg shadow"
                        :disabled="form.processing"
                    >
                        Actualizează modul
                    </button>

                    <Link
                        :href="route('courses.modules.index', { course: props.course.id })"
                        class="text-gray-700 hover:text-gray-900 underline"
                    >
                        Înapoi la module
                    </Link>
                </div>

            </form>
        </div>
    </div>
</template>