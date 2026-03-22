import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true, // sorgt dafür, dass Blade + JS Änderungen live reloaden
        }),
    ],
    server: {
        watch: {
            // Beobachtet auch die Tailwind-Config
            ignored: [],
        },
    },
});
