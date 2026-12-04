import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/arena.css',
                'resources/js/arena.js',
            ],
            refresh: true,
        }),
    ],
});
