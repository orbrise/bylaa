import '../css/app.css';
import 'sweetalert2/dist/sweetalert2.min.css';

// Bootstrap Echo + Reverb for live chat (must run before app so window.Echo is set)
import './echo';

// Conditionally load admin CSS for admin pages
if (window.location.pathname.startsWith('/admin')) {
    import('../css/admin_main.css');
}

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import type { DefineComponent } from 'vue';
import { createApp, h } from 'vue';
import { configureEcho } from '@laravel/echo-vue';

configureEcho({
    broadcaster: 'pusher',
});
// Dark mode disabled - no longer importing initializeTheme
// import { initializeTheme } from './composables/useAppearance';

const appName = import.meta.env.VITE_APP_NAME || 'bylaa';
const TAB_SESSION_KEY = 'bylaa:tab-auth-session';
const REMEMBER_PREFERENCE_KEY = 'bylaa:remember-preference';

const hasRememberPreference = (): boolean => localStorage.getItem(REMEMBER_PREFERENCE_KEY) === '1';

const hasAuthenticatedUser = (inertiaProps: unknown): boolean => {
    const typedProps = inertiaProps as { initialPage?: { props?: { auth?: { user?: unknown } } } };
    return Boolean(typedProps?.initialPage?.props?.auth?.user);
};

const getLoginUrl = (): string => (window.location.pathname.startsWith('/admin') ? '/admin/login' : '/login');
const getLogoutUrl = (): string => (window.location.pathname.startsWith('/admin') ? '/admin/logout' : '/logout');

const forceLogoutForTabSession = () => {
    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content') ?? '';

    fetch(getLogoutUrl(), {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
            Accept: 'application/json',
        },
    }).finally(() => {
        window.location.href = getLoginUrl();
    });
};

const enforceTabSessionForNonRememberedUsers = (inertiaProps: unknown) => {
    if (!hasAuthenticatedUser(inertiaProps) || hasRememberPreference()) {
        return;
    }

    const hasTabSession = sessionStorage.getItem(TAB_SESSION_KEY) === '1';
    if (!hasTabSession) {
        forceLogoutForTabSession();
    }
};

createInertiaApp({
    title: (title) => title || appName,
    resolve: (name) =>
        resolvePageComponent(
            `./pages/${name}.vue`,
            import.meta.glob<DefineComponent>('./pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        enforceTabSessionForNonRememberedUsers(props);

        const app = createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);

        // Prevent dark mode on every Inertia page change
        const preventDarkOnNavigate = () => {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
                console.log('[app.ts] Dark mode prevented on page navigation');
            }
        };

        // Watch for Inertia navigation events
        window.addEventListener('popstate', preventDarkOnNavigate);

        // Also check after a short delay to catch any async dark mode initialization
        setTimeout(preventDarkOnNavigate, 100);
        setTimeout(preventDarkOnNavigate, 500);
        setTimeout(preventDarkOnNavigate, 1000);

        return app;
    },
    // progress: {
    //     color: '#4B5563',
    // },
    progress: false,
});

// Force light mode for ALL pages (dark mode permanently disabled)
// This runs after DOM is ready as additional protection

// Override matchMedia again (in case it was reset)
const originalMatchMedia = window.matchMedia;
Object.defineProperty(window, 'matchMedia', {
    writable: true,
    configurable: true,
    value: function (query: string) {
        if (query === '(prefers-color-scheme: dark)' || query.includes('prefers-color-scheme: dark')) {
            return {
                matches: false, // ALWAYS return false
                media: query,
                onchange: null,
                addListener: function () { },
                removeListener: function () { },
                addEventListener: function () { },
                removeEventListener: function () { },
                dispatchEvent: function () { return false; }
            };
        }
        return originalMatchMedia.call(window, query);
    }
});

// Remove dark class immediately and add light class
const preventDarkMode = () => {
    if (document.documentElement) {
        if (document.documentElement.classList.contains('dark')) {
            document.documentElement.classList.remove('dark');
        }
        if (!document.documentElement.classList.contains('light')) {
            document.documentElement.classList.add('light');
        }
    }
};

// Override any system preference with CSS
const style = document.createElement('style');
style.id = 'force-light-mode';
style.textContent = `
    html {
        color-scheme: light !important;
        background-color: white !important;
    }
    html.dark {
        color-scheme: light !important;
        background-color: white !important;
    }
    .dark,
    .dark * {
        color-scheme: light !important;
    }
`;
document.head.appendChild(style);

// Run immediately
preventDarkMode();

// Set up aggressive observer with subtree watching
const observer = new MutationObserver(() => {
    preventDarkMode();
});

observer.observe(document.documentElement, {
    attributes: true,
    attributeFilter: ['class'],
    subtree: true // Watch entire subtree
});

// Periodic check as backup - very frequent
setInterval(() => {
    preventDarkMode();
    // Console log for debugging (remove in production if needed)
    if (document.documentElement.classList.contains('dark')) {
        console.warn('[app.ts] Dark class detected and removed');
    }
}, 50);

// Console log for verification
console.log('[app.ts] Dark mode prevention initialized - light mode enforced');
