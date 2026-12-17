import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            // Fonts are downloaded at build time and served from our own domain
            // (no third-party font request on the live site).
            fonts: [
                bunny('Outfit', {
                    alias: 'display',
                    variable: '--font-outfit',
                    weights: [500, 600],
                    preload: [{ weight: 600 }],
                    fallbacks: ['system-ui', 'sans-serif'],
                }),
                bunny('Albert Sans', {
                    alias: 'sans',
                    variable: '--font-albert-sans',
                    weights: [400, 500, 700],
                    preload: [{ weight: 400 }],
                    fallbacks: ['system-ui', 'sans-serif'],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
