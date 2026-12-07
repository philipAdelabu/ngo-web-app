import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    base: '/build/',        // force URLs to resolve under /cilk/build/
    build: {
        outDir: '../build',         // outputs to /var/www/html/cilk/build
        emptyOutDir: true,
        manifest: 'manifest.json',
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});