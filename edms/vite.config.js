import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    resolve: {
        alias: {
            vue: 'vue/dist/vue.esm-bundler.js', // 👈 critical line
        },
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        vue(), // 👈 enable Vue single-file components (.vue)
    ],
    server: {
        host: 'local.edms.depdevcar.gov.ph', // optional for your custom domain
        cors: true,
        hmr: {
            host: 'local.edms.depdevcar.gov.ph',
        },
    },
});
