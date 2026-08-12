<script setup>
import { Link, usePage } from '@inertiajs/vue3'

const props = defineProps({
    course: Object,
    isEnrolled: Boolean,
    isLogged: Boolean,
    canBuy: Boolean,
    price: Number,
    finalPrice: Number
})

const page = usePage()
const user = page.props.auth.user

const hasAccess = props.isEnrolled
const isAdmin = user?.role === 'admin'
const isFreeCourse = props.course.price === 0

// Prima lecție gratuită
const firstFreeLesson = props.course.modules
    ?.flatMap(m => m.lessons)
    ?.find(l => l.is_free)
</script>

<template>
    <div class="max-w-4xl mx-auto py-10">

        <h1 class="text-3xl font-bold mb-2">{{ course.title }}</h1>
        <p class="text-gray-700 mb-6">{{ course.description }}</p>

        <!-- CTA -->
        <div class="mb-10 flex gap-4">

            <!-- ADMIN -->
            <template v-if="isAdmin">
                <Link
                    :href="route('courses.modules.index', course.id)"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg"
                >
                    Module
                </Link>

                <Link
                    :href="route('courses.edit', course.id)"
                    class="px-4 py-2 bg-gray-800 text-white rounded-lg"
                >
                    Editează cursul
                </Link>
            </template>

            <!-- CURS GRATUIT CU LECȚIE GRATUITĂ -->
            <template v-else-if="isFreeCourse && firstFreeLesson">
                <Link
                    :href="route('lessons.show', firstFreeLesson.id)"
                    class="px-6 py-3 bg-green-600 text-white rounded-lg"
                >
                    Accesează gratuit
                </Link>
            </template>

            <!-- CURS GRATUIT DAR FĂRĂ LECȚII -->
            <template v-else-if="isFreeCourse && !firstFreeLesson">
                <p class="text-red-600 font-semibold">
                    Cursul este gratuit, dar nu are lecții disponibile.
                </p>
            </template>

            <!-- STUDENT CU ACCES -->
            <template v-else-if="hasAccess">
                <Link
                    :href="route('student.courses.show', course.id)"
                    class="px-6 py-3 bg-green-600 text-white rounded-lg"
                >
                    Intră în curs
                </Link>
            </template>

            <!-- USER NORMAL -->
            <template v-else>
                <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-200">

                    <!-- PREȚ CURS -->
                    <div class="mb-6">
                        <p v-if="course.is_promo_active" class="text-2xl text-gray-500 line-through">
                            {{ course.price }} RON
                        </p>

                        <p class="text-3xl font-extrabold text-indigo-700">
                            {{ finalPrice }} RON
                        </p>

                        <p v-if="course.is_promo_active" class="text-green-600 font-semibold">
                            Promo activă: -{{ course.promo_percent }}%
                        </p>
                    </div>

                    <!-- BUTON CUMPĂRĂ -->
                    <template v-if="isLogged">
                        <Link
                            :href="route('checkout.session', course.id)"
                            class="px-6 py-3 bg-yellow-600 text-white text-xl rounded-lg shadow hover:bg-yellow-700 transition"
                        >
                            Cumpără cursul
                        </Link>
                    </template>

                    <!-- USER NELOGAT -->
                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="px-6 py-3 bg-indigo-600 text-white text-xl rounded-lg shadow hover:bg-indigo-700 transition"
                        >
                            Autentifică-te pentru a cumpăra
                        </Link>
                    </template>

                </div>
            </template>
        </div>

        <!-- MODULE + LECȚII -->
        <div v-for="module in course.modules" :key="module.id" class="mb-10">

            <h2 class="text-2xl font-semibold mb-4">{{ module.title }}</h2>

            <ul class="space-y-3">
                <li
                    v-for="lesson in module.lessons"
                    :key="lesson.id"
                    class="flex items-center justify-between p-4 border rounded-lg"
                >

                    <!-- TITLU LECȚIE -->
                    <div>
                        <Link
                            v-if="lesson.is_free"
                            :href="route('lessons.show', lesson.id)"
                            class="text-indigo-700 font-semibold hover:underline"
                        >
                            {{ lesson.title }}
                        </Link>

                        <Link
                            v-else-if="hasAccess"
                            :href="route('student.lessons.show', [course.id, lesson.id])"
                            class="text-indigo-700 font-semibold hover:underline"
                        >
                            {{ lesson.title }}
                        </Link>

                        <span v-else class="text-gray-500">
                            {{ lesson.title }}
                        </span>
                    </div>

                    <!-- BADGE -->
                    <div>
                        <span v-if="lesson.is_free" class="text-green-600 font-semibold">
                            Gratuit
                        </span>

                        <span v-else-if="hasAccess" class="text-blue-600 font-semibold">
                            Premium
                        </span>

                        <span v-else class="text-yellow-600 font-semibold">
                            Cumpără cursul
                        </span>
                    </div>

                </li>
            </ul>

        </div>

    </div>
</template>
