import { wayfinder } from '@laravel/vite-plugin-wayfinder';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { defineConfig } from 'vite';

export default defineConfig(({ isSsrBuild }) => ({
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
            command: 'php artisan wayfinder:generate',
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
        cssCodeSplit: true,
        chunkSizeWarningLimit: 800,
        rollupOptions: {
            output: {
                // SSR marks vue (and peers) as external; Rollup forbids listing
                // externals in manualChunks. Keep splitting for the client only.
                ...(isSsrBuild
                    ? {}
                    : {
                          // Split heavy admin-only / editor libs into separate chunks so the
                          // public site doesn't ship them in the entry bundle. Vue dynamic
                          // imports (`() => import('...')`) are required in pages that use
                          // them — see migration note in CLAUDE.md.
                          manualChunks: {
                              'vendor-vue': ['vue', '@inertiajs/vue3'],
                              'vendor-charts': ['apexcharts', 'vue3-apexcharts'],
                              'vendor-calendar': [
                                  '@fullcalendar/vue3',
                                  '@fullcalendar/daygrid',
                                  '@fullcalendar/timegrid',
                                  '@fullcalendar/interaction',
                              ],
                              'vendor-editor': ['@vueup/vue-quill', 'quill'],
                              'vendor-upload': ['dropzone', 'heic2any'],
                              'vendor-ui': ['reka-ui', 'lucide-vue-next'],
                              'vendor-alerts': ['sweetalert2'],
                              'vendor-input': ['vue-input-otp'],
                          },
                      }),
            },
        },
    },
}));
