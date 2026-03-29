<script setup>
import { Link, usePage } from '@inertiajs/vue3'

const page = usePage()
const user = page.props.auth?.user

// Logout fără Inertia (compatibil Stripe)
const logout = async () => {
    await fetch(route('logout'), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
        },
    })

    window.location.href = '/'
}
</script>

<template>
    <div class="min-h-screen bg-gray-100 flex flex-col">

        <!-- NAVBAR -->
        <nav class="bg-white border-b shadow-sm">
            <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">

                <Link href="/" class="text-xl font-bold text-blue-600">
                    MyCourses
                </Link>

                <div class="flex items-center space-x-4">

                    <template v-if="user">
                        <Link
                            href="/dashboard"
                            class="text-gray-700 hover:text-gray-900"
                        >
                            Dashboard
                        </Link>

                        <button
                            @click="logout"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700"
                        >
                            Logout
                        </button>
                    </template>

                    <template v-else>
                        <Link href="/login" class="text-gray-700 hover:text-gray-900">
                            Login
                        </Link>

                        <Link
                            href="/register"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
                        >
                            Register
                        </Link>
                    </template>

                </div>
            </div>
        </nav>

        <!-- PAGE CONTENT -->
        <main class="flex-1 py-10">
            <!-- 🔥 AICI ESTE FIX-UL: PASĂM TOATE PROPS-URILE CĂTRE PAGINĂ -->
            <slot v-bind="page.props" />
        </main>

    </div>
</template>