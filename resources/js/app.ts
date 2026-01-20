import '../css/app.css';
import 'sweetalert2/dist/sweetalert2.min.css';

// Conditionally load admin CSS for admin pages
if (window.location.pathname.startsWith('/admin')) {
    import('../css/admin_main.css');
}

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import type { DefineComponent } from 'vue';
import { createApp, h } from 'vue';
import { initializeTheme } from './composables/useAppearance';

const appName = import.meta.env.VITE_APP_NAME || 'bylaa';

createInertiaApp({
    title: (title) => title || appName,
    resolve: (name) =>
        resolvePageComponent(
            `./pages/${name}.vue`,
            import.meta.glob<DefineComponent>('./pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});

// Force light mode for web pages (non-admin)
if (!window.location.pathname.startsWith('/admin')) {
    // Remove dark class immediately
    document.documentElement.classList.remove('dark');

    // Override any system preference for web pages
    const style = document.createElement('style');
    style.id = 'force-light-mode';
    style.textContent = 'html { color-scheme: light !important; } html.dark { color-scheme: light !important; }';
    document.head.appendChild(style);

    // Prevent dark mode from being added - continuous monitoring
    const preventDarkMode = () => {
        if (document.documentElement.classList.contains('dark')) {
            document.documentElement.classList.remove('dark');
        }
    };

    // Run immediately
    preventDarkMode();

    // Set up aggressive observer
    const observer = new MutationObserver(() => {
        preventDarkMode();
    });

    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['class']
    });

    // Periodic check as backup
    setInterval(preventDarkMode, 100);
} else {
    // This will set light / dark mode on page load for admin pages...
    initializeTheme();
}
