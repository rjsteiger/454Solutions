import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            '@images': '/resources/images',
            '@rcImg': '/resources/images/redcell',
            '@techImg': '/resources/images/surveillance/technical',
            '@physImg': '/resources/images/surveillance/physical',
            '@logos': '/resources/images/logos',
            '@banners': '/resources/images/banners',
        },
    }
});
