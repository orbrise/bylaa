<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
    <head>
        {{-- Force light mode + matchMedia override: single script, no polling (saves main-thread work). --}}
        <script>
            (function () {
                'use strict';
                if (typeof window !== 'undefined') {
                    var originalMatchMedia = window.matchMedia || function () { return { matches: false }; };
                    Object.defineProperty(window, 'matchMedia', {
                        writable: true,
                        configurable: true,
                        value: function (query) {
                            if (query === '(prefers-color-scheme: dark)' || (typeof query === 'string' && query.indexOf('prefers-color-scheme: dark') !== -1)) {
                                return {
                                    matches: false,
                                    media: query,
                                    onchange: null,
                                    addListener: function () {},
                                    removeListener: function () {},
                                    addEventListener: function () {},
                                    removeEventListener: function () {},
                                    dispatchEvent: function () { return false; }
                                };
                            }
                            return originalMatchMedia.call(window, query);
                        }
                    });
                }
                function forceLightMode() {
                    if (document.documentElement) {
                        document.documentElement.classList.remove('dark');
                        document.documentElement.classList.add('light');
                    }
                }
                function observeHtmlClass() {
                    if (!document.documentElement) {
                        return;
                    }
                    forceLightMode();
                    var observer = new MutationObserver(function () {
                        forceLightMode();
                    });
                    observer.observe(document.documentElement, {
                        attributes: true,
                        attributeFilter: ['class']
                    });
                }
                forceLightMode();
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', function onReady() {
                        document.removeEventListener('DOMContentLoaded', onReady);
                        observeHtmlClass();
                    });
                } else {
                    observeHtmlClass();
                }
            })();
        </script>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="color-scheme" content="light">
        <meta name="theme-color" content="#ffffff">

        <style>
            html {
                background-color: oklch(1 0 0) !important;
                color-scheme: light !important;
            }
            html.dark {
                color-scheme: light !important;
                background-color: oklch(1 0 0) !important;
            }
            .dark,
            .dark *,
            html.dark,
            html.dark * {
                color-scheme: light !important;
            }
        </style>
    
        <title inertia>{{ config('app.name', 'bylaa') }}</title>

        <link rel="icon" href="/assets/web/images/logo/fav_icon.png" type="image/png">
        <link rel="apple-touch-icon" href="/assets/web/images/logo/fav_icon.png">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
            rel="stylesheet"
        />

        @vite(['resources/js/app.ts'])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
