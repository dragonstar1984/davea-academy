<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, usePage, router } from '@inertiajs/vue3'
import { computed, ref } from 'vue'

const page = usePage()
const myCourses = page.props.myCourses ?? []
const courses = page.props.allCourses ?? []
const user = page.props.auth.user

const startedCourses = page.props.startedCourses ?? 0
const completedLessons = page.props.completedLessons ?? 0
const totalTime = page.props.totalTime ?? 0

const open = ref(false)
const toggle = () => (open.value = !open.value)
const close = () => (open.value = false)
const logout = () => router.post('/logout')

const baseUrl = typeof window !== 'undefined' ? window.location.origin : ''
const defaultImages = [
    `${baseUrl}/courses/course1.jpg?v=2`,
    `${baseUrl}/courses/course2.jpg?v=2`,
    `${baseUrl}/courses/course3.jpg?v=2`,
    `${baseUrl}/courses/course4.jpg?v=2`,
    `${baseUrl}/courses/course5.jpg?v=2`,
]

/** Statistici „avansate” bazate pe ce ai deja */
const totalCourses = computed(() => myCourses.length)
const totalLessons = computed(() => completedLessons)
const totalProgressPercent = computed(() => {
    if (!startedCourses || !completedLessons) return 0
    return Math.min(100, Math.round((completedLessons / (startedCourses * 10)) * 100))
})
const topCourseTitle = computed(() => {
    if (!myCourses.length) return 'Încă niciun curs început'
    return myCourses[0].title
})
const streakDays = computed(() => {
    // până ai date reale de streak, îl ținem simplu
    return completedLessons ? Math.min(7, Math.max(1, Math.floor(completedLessons / 3))) : 0
})

/** Progres pe curs (pentru „graficul” tip doughnut simplu) */
const courseProgress = computed(() =>
    myCourses.map((course) => {
        const percent = course.progress_percent ?? 0 // când vei avea câmp real, îl mapezi aici
        return {
            id: course.id,
            title: course.title,
            percent: Math.max(0, Math.min(100, percent)),
        }
    })
)

/** Recomandări „AI” bazate pe progres */
const aiRecommendations = computed(() => {
    const recs = []

    if (!startedCourses) {
        recs.push('Începe cu un singur curs și propune-ți să finalizezi prima lecție azi.')
    } else {
        recs.push('Continuă cursul în care ai cel mai mare progres pentru un sentiment rapid de realizare.')
    }

    if (completedLessons < 5) {
        recs.push('Setează-ți un obiectiv mic: 1 lecție pe zi timp de 5 zile.')
    } else if (completedLessons < 20) {
        recs.push('Ești pe drumul cel bun. Încearcă să menții un ritm constant de 2–3 lecții pe săptămână.')
    } else {
        recs.push('Ai deja multe lecții finalizate. Încearcă să finalizezi un curs complet în următoarele 7 zile.')
    }

    if (streakDays.value >= 3) {
        recs.push(`Ai un streak frumos de ${streakDays.value} zile. Nu-l rupe azi.`)
    }

    return recs
})
</script>

<template>
    <Head title="Dashboard Student" />

    <AuthenticatedLayout>
        <div class="min-h-screen bg-gradient-to-b from-purple-700 to-purple-900 p-6 space-y-20 relative">
            <!-- DROPDOWN USER -->
            <div class="absolute top-6 right-6 z-50">
                <div class="relative">
                    <button
                        @click.stop="toggle"
                        class="px-5 h-12 rounded-full bg-white/20 backdrop-blur text-white font-semibold flex items-center justify-center shadow-lg hover:scale-105 transition"
                    >
                        {{ user.name }}
                    </button>

                    <transition
                        enter-active-class="transition ease-out duration-200"
                        enter-from-class="opacity-0 -translate-y-2"
                        enter-to-class="opacity-100 translate-y-0"
                        leave-active-class="transition ease-in duration-150"
                        leave-from-class="opacity-100 translate-y-0"
                        leave-to-class="opacity-0 -translate-y-2"
                    >
                        <div
                            v-if="open"
                            @click.outside="close"
                            class="absolute right-0 mt-3 w-64 bg-white rounded-xl shadow-2xl overflow-hidden border border-purple-200/40"
                        >
                            <div class="px-5 py-4 border-b bg-purple-50/40">
                                <p class="font-semibold text-gray-800">{{ user.name }}</p>
                                <p class="text-sm text-gray-500">{{ user.email }}</p>
                            </div>

                            <div class="py-2">
                                <Link
                                    :href="route('student.courses.index')"
                                    class="block px-5 py-3 text-gray-700 hover:bg-purple-100 transition"
                                    @click="close"
                                >
                                    Cursurile mele
                                </Link>

                                <Link
                                    :href="route('profile.edit')"
                                    class="block px-5 py-3 text-gray-700 hover:bg-purple-100 transition"
                                    @click="close"
                                >
                                    Profilul meu
                                </Link>
                            </div>

                            <div class="border-t">
                                <button
                                    @click="logout"
                                    class="w-full text-left px-5 py-3 text-red-600 hover:bg-red-100 transition font-semibold"
                                >
                                    Logout
                                </button>
                            </div>
                        </div>
                    </transition>
                </div>
            </div>

            <!-- HERO -->
            <div class="relative rounded-3xl overflow-hidden shadow-2xl h-[320px]">
                <img
                    :src="`${baseUrl}/images/default/hero.jpg?v=2`"
                    class="absolute inset-0 w-full h-full object-cover scale-105 opacity-50"
                />
                <div class="absolute inset-0 bg-gradient-to-r from-purple-900/90 via-purple-800/70 to-purple-600/40"></div>

                <div class="relative z-10 p-12 text-white flex flex-col justify-center h-full">
                    <h1 class="text-5xl font-extrabold drop-shadow-xl">
                        Salut, {{ user.name }} 👋
                    </h1>

                    <p class="text-xl mt-3 opacity-90">
                        Ești cu un pas mai aproape de următorul nivel. Continuăm în stil premium.
                    </p>

                    <div class="mt-6 inline-block bg-white/20 backdrop-blur px-6 py-3 rounded-2xl text-lg font-semibold shadow-lg">
                        Progres total:
                        <span class="text-yellow-300">
                            {{ completedLessons }} lecții finalizate
                        </span>
                    </div>

                    <div class="mt-4 text-purple-100 text-sm">
                        Curs cu cel mai mare progres:
                        <span class="font-semibold">{{ topCourseTitle }}</span>
                    </div>
                </div>
            </div>

            <!-- STATISTICI AVANSATE -->
            <div>
                <h3 class="text-3xl font-bold mb-8 text-purple-100">Statistici avansate</h3>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="p-6 bg-white/10 backdrop-blur-xl rounded-3xl border border-purple-300/20 shadow-2xl text-center">
                        <p class="text-sm text-purple-100 uppercase tracking-wide">Cursuri cumpărate</p>
                        <p class="text-4xl font-extrabold text-white mt-2">{{ totalCourses }}</p>
                    </div>

                    <div class="p-6 bg-white/10 backdrop-blur-xl rounded-3xl border border-purple-300/20 shadow-2xl text-center">
                        <p class="text-sm text-purple-100 uppercase tracking-wide">Lecții finalizate</p>
                        <p class="text-4xl font-extrabold text-white mt-2">{{ totalLessons }}</p>
                    </div>

                    <div class="p-6 bg-white/10 backdrop-blur-xl rounded-3xl border border-purple-300/20 shadow-2xl text-center">
                        <p class="text-sm text-purple-100 uppercase tracking-wide">Progres total estimat</p>
                        <p class="text-4xl font-extrabold text-white mt-2">{{ totalProgressPercent }}%</p>
                    </div>

                    <div class="p-6 bg-white/10 backdrop-blur-xl rounded-3xl border border-purple-300/20 shadow-2xl text-center">
                        <p class="text-sm text-purple-100 uppercase tracking-wide">Zile consecutive</p>
                        <p class="text-4xl font-extrabold text-white mt-2">{{ streakDays }}</p>
                    </div>
                </div>
            </div>

            <!-- PROGRESUL TĂU (CARDURI) -->
            <div>
                <h3 class="text-3xl font-bold mb-8 text-purple-100">Progresul tău</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="p-8 bg-white/10 backdrop-blur-xl rounded-3xl border border-purple-300/20 shadow-2xl hover:scale-[1.03] transition-all duration-300 text-center">
                        <div class="w-20 h-20 mx-auto rounded-2xl bg-gradient-to-br from-purple-600 to-purple-800 flex items-center justify-center shadow-xl mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.4" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M3 6.75A2.75 2.75 0 015.75 4h9.5A2.75 2.75 0 0118 6.75v10.5A2.75 2.75 0 0115.25 20h-9.5A2.75 2.75 0 013 17.25V6.75zM18 7h1.25A2.75 2.75 0 0122 9.75v8.5A2.75 2.75 0 0119.25 21H18" />
                            </svg>
                        </div>
                        <h4 class="text-xl font-semibold text-purple-100">Cursuri începute</h4>
                        <p class="text-5xl font-extrabold mt-2 text-white drop-shadow-lg">
                            {{ startedCourses }}
                        </p>
                    </div>

                    <div class="p-8 bg-white/10 backdrop-blur-xl rounded-3xl border border-purple-300/20 shadow-2xl hover:scale-[1.03] transition-all duration-300 text-center">
                        <div class="w-20 h-20 mx-auto rounded-2xl bg-gradient-to-br from-purple-600 to-purple-800 flex items-center justify-center shadow-xl mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.4" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M8 21h8m-4-4v4m7-14h1v2a5 5 0 01-5 5H8a5 5 0 01-5-5V7h1m12 0V4H8v3" />
                            </svg>
                        </div>
                        <h4 class="text-xl font-semibold text-purple-100">Lecții finalizate</h4>
                        <p class="text-5xl font-extrabold mt-2 text-white drop-shadow-lg">
                            {{ completedLessons }}
                        </p>
                    </div>

                    <div class="p-8 bg-white/10 backdrop-blur-xl rounded-3xl border border-purple-300/20 shadow-2xl hover:scale-[1.03] transition-all duration-300 text-center">
                        <div class="w-20 h-20 mx-auto rounded-2xl bg-gradient-to-br from-purple-600 to-purple-800 flex items-center justify-center shadow-xl mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.4" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z" />
                            </svg>
                        </div>
                        <h4 class="text-xl font-semibold text-purple-100">Timp total învățat</h4>
                        <p class="text-5xl font-extrabold mt-2 text-white drop-shadow-lg">
                            {{ totalTime }}h
                        </p>
                    </div>
                </div>
            </div>

            <!-- „GRAFIC” PROGRES PE CURS (DOUGHNUT SIMPLU) -->
            <div v-if="courseProgress.length">
                <h3 class="text-3xl font-bold mb-8 text-purple-100">Progres pe curs</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div
                        v-for="course in courseProgress"
                        :key="course.id"
                        class="p-6 bg-white/10 backdrop-blur-xl rounded-3xl border border-purple-300/20 shadow-2xl flex flex-col items-center text-center"
                    >
                        <div class="relative w-32 h-32 mb-4">
                            <svg viewBox="0 0 36 36" class="w-full h-full">
                                <path
                                    class="text-purple-900/40"
                                    stroke-width="3.8"
                                    stroke="currentColor"
                                    fill="none"
                                    d="M18 2.0845
                                       a 15.9155 15.9155 0 0 1 0 31.831
                                       a 15.9155 15.9155 0 0 1 0 -31.831"
                                />
                                <path
                                    class="text-yellow-300"
                                    stroke-width="3.8"
                                    :stroke-dasharray="`${course.percent}, 100`"
                                    stroke-linecap="round"
                                    stroke="currentColor"
                                    fill="none"
                                    d="M18 2.0845
                                       a 15.9155 15.9155 0 0 1 0 31.831
                                       a 15.9155 15.9155 0 0 1 0 -31.831"
                                />
                            </svg>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <span class="text-xl font-bold text-white">
                                    {{ course.percent }}%
                                </span>
                            </div>
                        </div>
                        <p class="text-white font-semibold line-clamp-2">
                            {{ course.title }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- RECOMANDĂRI „AI” -->
            <div>
                <h3 class="text-3xl font-bold mb-4 text-purple-100">Recomandări pentru tine</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div
                        v-for="(rec, index) in aiRecommendations"
                        :key="index"
                        class="p-5 bg-white/10 backdrop-blur-xl rounded-2xl border border-purple-300/20 shadow-xl text-purple-50 text-sm leading-relaxed"
                    >
                        {{ rec }}
                    </div>
                </div>
            </div>

            <!-- CURSURILE TALE -->
            <div>
                <h3 class="text-3xl font-bold mb-8 text-purple-100">Cursurile tale</h3>

                <div v-if="myCourses.length === 0" class="text-purple-200 text-lg">
                    Nu ai cumpărat încă niciun curs.
                </div>

                <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <Link
                        v-for="course in myCourses"
                        :key="course.id"
                        :href="route('student.courses.show', course.id)"
                        class="relative rounded-3xl overflow-hidden shadow-xl hover:shadow-purple-500/40 transition group"
                    >
                        <img
                            :src="course.image
                                ? `${baseUrl}/storage/${course.image}?v=2`
                                : defaultImages[course.id % defaultImages.length]"
                            class="w-full h-52 object-cover transition duration-500 group-hover:scale-110 group-hover:blur-[1px]"
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-purple-900/80 to-transparent opacity-80 group-hover:opacity-90 transition"></div>
                        <div class="absolute bottom-5 left-5 text-white">
                            <h4 class="text-2xl font-bold">{{ course.title }}</h4>
                            <p class="opacity-90">{{ course.category?.name }}</p>
                        </div>
                    </Link>
                </div>
            </div>

            <!-- CURSURI DISPONIBILE -->
            <div>
                <h3 class="text-3xl font-bold mb-8 text-purple-100">Cursuri disponibile</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    <div
                        v-for="(course, index) in courses"
                        :key="course.id"
                        class="rounded-3xl overflow-hidden shadow-xl hover:shadow-purple-500/40 transition group bg-white/90 backdrop-blur"
                    >
                        <img
                            :src="course.image
                                ? `${baseUrl}/storage/${course.image}?v=2`
                                : defaultImages[index % defaultImages.length]"
                            class="w-full h-44 object-cover transition duration-500 group-hover:scale-110 group-hover:blur-[1px]"
                        />
                        <div class="p-6 relative z-10">
                            <h4 class="text-xl font-semibold text-purple-800">{{ course.title }}</h4>
                            <p class="text-gray-600 mt-2 line-clamp-2">
                                {{ course.description }}
                            </p>
                            <Link
                                :href="route('courses.show', course.slug)"
                                class="inline-block mt-5 px-5 py-3 bg-purple-700 text-white rounded-xl hover:bg-purple-800 transition"
                            >
                                Explorează →
                            </Link>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <Link
                        :href="route('courses.index')"
                        class="inline-block px-8 py-4 bg-purple-700 text-white rounded-xl hover:bg-purple-800 transition"
                    >
                        Vezi toate cursurile
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>