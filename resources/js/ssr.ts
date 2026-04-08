import '../css/app.css';
import '../css/admin_main.css';

import { createInertiaApp } from '@inertiajs/vue3';
import createServer from '@inertiajs/vue3/server';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ConfigProvider } from 'reka-ui';
import { createSSRApp, DefineComponent, h } from 'vue';
import { renderToString } from 'vue/server-renderer';

const appName = import.meta.env.VITE_APP_NAME || 'bylaa';

createServer(
    (page) =>
        createInertiaApp({
            page,
            render: renderToString,
            title: (title) => title || appName,
            resolve: (name) =>
                resolvePageComponent(
                    `./pages/${name}.vue`,
                    import.meta.glob<DefineComponent>('./pages/**/*.vue'),
                ),
            setup: ({ App, props, plugin }) =>
                createSSRApp({
                    render: () =>
                        h(ConfigProvider, { scrollBody: false }, { default: () => h(App, props) }),
                }).use(plugin),
        }),
    { cluster: true },
);
