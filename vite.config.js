import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    server: {
        host: '0.0.0.0',
        port: 5175,
        hmr: {
            host: 'effective-space-yodel-g4p4jxrgjpr6hvp4q-5175.app.github.dev',
            protocol: 'https'
        },
        https: true
    },
    base: 'https://effective-space-yodel-g4p4jxrgjpr6hvp4q-5175.app.github.dev/',
});
