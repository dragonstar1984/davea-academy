<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
defineOptions({ layout: AdminLayout })

import { Link, usePage } from '@inertiajs/vue3'
import { onMounted, ref } from 'vue'

const courses = usePage().props.courses ?? []

const firstCourse = courses.length > 0 ? courses[0] : null
const firstModule = firstCourse && firstCourse.modules.length > 0
    ? firstCourse.modules[0]
    : null

const baseUrl = typeof window !== 'undefined'
    ? window.location.origin
    : ''

const defaultImages = [
    `${baseUrl}/courses/course1.jpg?v=2`,
    `${baseUrl}/courses/course2.jpg?v=2`,
    `${baseUrl}/courses/course3.jpg?v=2`,
    `${baseUrl}/courses/course4.jpg?v=2`,
    `${baseUrl}/courses/course5.jpg?v=2`,
]

const stats = {
    courses: courses.length,
    modules: courses.reduce((sum, c) => sum + c.modules.length, 0),
    lessons: courses.reduce((sum, c) => sum + c.modules.reduce((s, m) => s + m.lessons.length, 0), 0),
    users: usePage().props.users   // ← MODIFICAREA CERUTĂ
}

const animated = {
    courses: ref(0),
    modules: ref(0),
    lessons: ref(0),
    users: ref(0)
}

onMounted(() => {
    animateValue(animated.courses, stats.courses)
    animateValue(animated.modules, stats.modules)
    animateValue(animated.lessons, stats.lessons)
    animateValue(animated.users, stats.users)
})

function animateValue(target, end) {
    let start = 0
    const duration = 1200
    const step = Math.max(1, Math.floor(end / 60))
    const interval = setInterval(() => {
        start += step
        if (start >= end) {
            target.value = end
            clearInterval(interval)
        } else {
            target.value = start
        }
    }, duration / (end / step))
}
</script>

<template>
    <div class="p-6 space-y-16">

        <!-- HERO -->
        <div class="relative rounded-3xl overflow-hidden shadow-2xl h-[260px]">
            <img
                :src="`${baseUrl}/images/default/hero.jpg?v=2`"
                class="absolute inset-0 w-full h-full object-cover scale-105 opacity-50"
            />

            <div class="absolute inset-0 bg-gradient-to-r from-purple-900/90 via-purple-800/70 to-purple-600/40"></div>

            <div class="relative z-10 p-10 text-white">
                <h1 class="text-4xl font-extrabold drop-shadow-xl">Admin Dashboard</h1>
                <p class="text-lg opacity-90">Controlezi platforma într-un stil premium.</p>

                <div class="mt-6 inline-block bg-white/20 backdrop-blur px-6 py-3 rounded-2xl text-lg font-semibold shadow-lg">
                    Total cursuri: <span class="text-yellow-300">{{ animated.courses }}</span>
                </div>
            </div>
        </div>

        <!-- STATISTICI -->
        <div>
            <h3 class="text-2xl font-bold mb-6 text-purple-100">Statistici generale</h3>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

                <div class="p-8 bg-white/10 backdrop-blur-xl rounded-3xl border border-purple-300/20 shadow-xl text-center">
                    <div class="text-yellow-300 text-5xl mb-4">📚</div>
                    <h4 class="text-purple-100 text-lg font-semibold">Cursuri</h4>
                    <p class="text-5xl font-extrabold text-white mt-2">{{ animated.courses }}</p>
                </div>

                <div class="p-8 bg-white/10 backdrop-blur-xl rounded-3xl border border-purple-300/20 shadow-xl text-center">
                    <div class="text-blue-300 text-5xl mb-4">🧩</div>
                    <h4 class="text-purple-100 text-lg font-semibold">Module</h4>
                    <p class="text-5xl font-extrabold text-white mt-2">{{ animated.modules }}</p>
                </div>

                <div class="p-8 bg-white/10 backdrop-blur-xl rounded-3xl border border-purple-300/20 shadow-xl text-center">
                    <div class="text-green-300 text-5xl mb-4">🎥</div>
                    <h4 class="text-purple-100 text-lg font-semibold">Lecții</h4>
                    <p class="text-5xl font-extrabold text-white mt-2">{{ animated.lessons }}</p>
                </div>

                <div class="p-8 bg-white/10 backdrop-blur-xl rounded-3xl border border-purple-300/20 shadow-xl text-center">
                    <div class="text-red-300 text-5xl mb-4">👥</div>
                    <h4 class="text-purple-100 text-lg font-semibold">Utilizatori</h4>
                    <p class="text-5xl font-extrabold text-white mt-2">{{ animated.users }}</p>
                </div>

            </div>
        </div>

        <!-- ADMINISTRARE RAPIDĂ -->
        <div>
            <h3 class="text-2xl font-bold mb-6 text-purple-100">Administrare rapidă</h3>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

                <!-- UTILIZATORI -->
                <Link
                    :href="route('admin.users.index')"
                    class="relative rounded-3xl overflow-hidden shadow-xl hover:shadow-purple-500/40 transition group pointer-events-auto"
                >
                    <img
                        :src="defaultImages[0]"
                        class="w-full h-40 object-cover transition duration-500 group-hover:scale-110 group-hover:blur-[1px]"
                    />
                    <div class="absolute inset-0 bg-black/50 group-hover:bg-black/60 transition"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <h4 class="text-xl font-semibold">Gestionare utilizatori</h4>
                    </div>
                </Link>

                <!-- CURSURI -->
                <Link
                    :href="route('admin.courses.index')"
                    class="relative rounded-3xl overflow-hidden shadow-xl hover:shadow-purple-500/40 transition group pointer-events-auto"
                >
                    <img
                        :src="defaultImages[1]"
                        class="w-full h-40 object-cover transition duration-500 group-hover:scale-110 group-hover:blur-[1px]"
                    />
                    <div class="absolute inset-0 bg-black/50 group-hover:bg-black/60 transition"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <h4 class="text-xl font-semibold">Gestionare cursuri</h4>
                    </div>
                </Link>

                <!-- MODULE -->
                <Link
                    v-if="firstCourse"
                    :href="route('admin.courses.modules.index', { course: firstCourse.id })"
                    class="relative rounded-3xl overflow-hidden shadow-xl hover:shadow-purple-500/40 transition group pointer-events-auto"
                >
                    <img
                        :src="defaultImages[2]"
                        class="w-full h-40 object-cover transition duration-500 group-hover:scale-110 group-hover:blur-[1px]"
                    />
                    <div class="absolute inset-0 bg-black/50 group-hover:bg-black/60 transition"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <h4 class="text-xl font-semibold">Gestionare module</h4>
                    </div>
                </Link>

                <div
                    v-else
                    class="relative rounded-3xl overflow-hidden shadow-xl opacity-50 cursor-not-allowed group pointer-events-none"
                >
                    <img
                        :src="defaultImages[2]"
                        class="w-full h-40 object-cover"
                    />
                    <div class="absolute inset-0 bg-black/50"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <h4 class="text-xl font-semibold">Gestionare module</h4>
                    </div>
                </div>

                <!-- LECȚII -->
                <Link
                    v-if="firstModule"
                    :href="route('admin.modules.lessons.index', { module: firstModule.id })"
                    class="relative rounded-3xl overflow-hidden shadow-xl hover:shadow-purple-500/40 transition group pointer-events-auto"
                >
                    <img
                        :src="defaultImages[3]"
                        class="w-full h-40 object-cover transition duration-500 group-hover:scale-110 group-hover:blur-[1px]"
                    />
                    <div class="absolute inset-0 bg-black/50 group-hover:bg-black/60 transition"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <h4 class="text-xl font-semibold">Gestionare lecții</h4>
                    </div>
                </Link>

                <div
                    v-else
                    class="relative rounded-3xl overflow-hidden shadow-xl opacity-50 cursor-not-allowed group pointer-events-none"
                >
                    <img
                        :src="defaultImages[3]"
                        class="w-full h-40 object-cover"
                    />
                    <div class="absolute inset-0 bg-black/50"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <h4 class="text-xl font-semibold">Gestionare lecții</h4>
                    </div>
                </div>

            </div>
        </div>

    </div>
</template>