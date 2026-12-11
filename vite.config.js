import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    base: './',
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/css/frontend/site.css', 'resources/js/frontend/navigation.js', 'resources/js/frontend/hero.js'],
            refresh: true,
        }),
    ],
});
