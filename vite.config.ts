import { wayfinder } from '@laravel/vite-plugin-wayfinder';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { defineConfig } from 'vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/js/app.ts',
                'resources/css/app.css',
                'resources/css/admin_main.css',
            ],
            ssr: 'resources/js/ssr.ts',
            refresh: true,
        }),
        tailwindcss(),
        wayfinder({
            formVariants: true,
            // Use full path to php so wayfinder works when PATH is not set (e.g. when started from some IDEs)
            command: '/usr/bin/php artisan wayfinder:generate',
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
    build: {
        rollupOptions: {
            output: {
                // Group large/3rd-party deps into stable chunks so admin-only libraries
                // (apex/fullcalendar/jsvectormap/quill/dropzone/vuedraggable) never bloat
                // the public/home bundle, and shared deps are fetched once and cached.
                manualChunks(id: string) {
                    if (!id.includes('node_modules')) return undefined;

                    if (id.includes('apexcharts') || id.includes('vue3-apexcharts')) return 'admin-charts';
                    if (id.includes('@fullcalendar')) return 'admin-calendar';
                    if (id.includes('jsvectormap')) return 'admin-vectormap';
                    if (id.includes('quill') || id.includes('@vueup/vue-quill')) return 'admin-editor';
                    if (id.includes('dropzone')) return 'admin-dropzone';
                    if (id.includes('vuedraggable') || id.includes('sortablejs')) return 'admin-draggable';
                    if (id.includes('flatpickr') || id.includes('vue-flatpickr-component')) return 'admin-flatpickr';
                    if (id.includes('heic2any')) return 'admin-heic';

                    if (id.includes('laravel-echo') || id.includes('@laravel/echo-vue') || id.includes('pusher-js')) return 'realtime';
                    if (id.includes('sweetalert2')) return 'sweetalert';
                    if (id.includes('lucide-vue-next')) return 'icons';
                    if (id.includes('reka-ui')) return 'ui-reka';

                    if (id.includes('@inertiajs')) return 'inertia';
                    if (id.includes('/vue/') || id.includes('@vue/')) return 'vue';

                    return undefined;
                },
            },
        },
    },
});
