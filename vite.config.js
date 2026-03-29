import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    publicDir: 'public', // 🔥 spune lui Vite să trateze public/ ca static

    resolve: {
        alias: {
            '/images': '/public/images', // 🔥 forțează rezolvarea corectă a imaginilor
        },
    },

    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        vue(),
    ],
});