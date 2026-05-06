import '../css/app.css';
import 'sweetalert2/dist/sweetalert2.min.css';

if (window.location.pathname.startsWith('/admin')) {
    import('../css/admin_main.css');
}

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ConfigProvider } from 'reka-ui';
import type { DefineComponent } from 'vue';
import { createApp, h } from 'vue';

const appName = import.meta.env.VITE_APP_NAME || 'bylaa';

const preventDarkMode = () => {
    const d = document.documentElement;
    if (d.classList.contains('dark')) d.classList.remove('dark');
    if (!d.classList.contains('light')) d.classList.add('light');
};

preventDarkMode();

createInertiaApp({
    title: (title) => title || appName,
    resolve: (name) =>
        resolvePageComponent(
            `./pages/${name}.vue`,
            import.meta.glob<DefineComponent>('./pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        const app = createApp({
            render: () =>
                h(ConfigProvider, { scrollBody: false }, { default: () => h(App, props) }),
        })
            .use(plugin)
            .mount(el);

        window.addEventListener('popstate', preventDarkMode);

        return app;
    },
    progress: {
        color: '#323232',
        delay: 0,
        includeCSS: true,
        showSpinner: false,
    },
});

const startEcho = () => {
    void Promise.all([import('./echo'), import('@laravel/echo-vue')]).then(([, mod]) => {
        try {
            mod.configureEcho({ broadcaster: 'pusher' });
        } catch {
            // Echo already configured or unavailable; safe to ignore.
        }
    });
};

if (typeof window !== 'undefined') {
    const idle = (window as unknown as { requestIdleCallback?: (cb: () => void, opts?: { timeout: number }) => number }).requestIdleCallback;
    if (typeof idle === 'function') {
        idle(startEcho, { timeout: 3000 });
    } else {
        window.setTimeout(startEcho, 1500);
    }
}

