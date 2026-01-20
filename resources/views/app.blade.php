<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
    <head>
        {{-- CRITICAL: Force light mode - MUST be first to prevent any dark mode --}}
        <script>
            // Run IMMEDIATELY before anything else - even before DOM is ready
            (function() {
                'use strict';
                // Override matchMedia BEFORE any code can use it
                if (typeof window !== 'undefined') {
                    const originalMatchMedia = window.matchMedia || (() => ({ matches: false }));
                    Object.defineProperty(window, 'matchMedia', {
                        writable: true,
                        configurable: true,
                        value: function(query) {
                            if (query === '(prefers-color-scheme: dark)' || query.includes('prefers-color-scheme: dark')) {
                                return {
                                    matches: false, // ALWAYS return false
                                    media: query,
                                    onchange: null,
                                    addListener: function() {},
                                    removeListener: function() {},
                                    addEventListener: function() {},
                                    removeEventListener: function() {},
                                    dispatchEvent: function() { return false; }
                                };
                            }
                            return originalMatchMedia.call(window, query);
                        }
                    });
                }
                
                // Remove dark class as soon as DOM is available
                function forceLightMode() {
                    if (document.documentElement) {
                        document.documentElement.classList.remove('dark');
                        document.documentElement.classList.add('light');
                    }
                }
                
                // Run immediately if DOM is ready, otherwise wait
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', forceLightMode);
                } else {
                    forceLightMode();
                }
                
                // Also run immediately
                forceLightMode();
                
                // Console log for verification
                console.log('[app.blade.php] Dark mode prevention script loaded - matchMedia overridden');
            })();
        </script>
        
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        {{-- Force light mode - prevent browser from applying dark mode --}}
        <meta name="color-scheme" content="light">
        <meta name="theme-color" content="#ffffff">

        {{-- Inline style to set the HTML background color and force light mode --}}
        <style>
            html {
                background-color: oklch(1 0 0) !important;
                color-scheme: light !important;
            }
            html.dark {
                color-scheme: light !important;
                background-color: oklch(1 0 0) !important;
            }
            /* Aggressively prevent dark mode styles from applying */
            .dark,
            .dark *,
            html.dark,
            html.dark * {
                color-scheme: light !important;
            }
        </style>
        
        {{-- Additional script to prevent dark mode after page load --}}
        <script>
            (function() {
                'use strict';
                // Prevent dark mode from being added - aggressive observer
                const preventDarkMode = function() {
                    if (document.documentElement) {
                        if (document.documentElement.classList.contains('dark')) {
                            document.documentElement.classList.remove('dark');
                        }
                        if (!document.documentElement.classList.contains('light')) {
                            document.documentElement.classList.add('light');
                        }
                    }
                };
                
                // Run immediately
                preventDarkMode();
                
                // Set up observer to watch for dark class
                const observer = new MutationObserver(function(mutations) {
                    mutations.forEach(function(mutation) {
                        if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                            preventDarkMode();
                        }
                    });
                    preventDarkMode(); // Also run on any mutation
                });
                
                // Wait for DOM
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', function() {
                        if (document.documentElement) {
                            observer.observe(document.documentElement, {
                                attributes: true,
                                attributeFilter: ['class'],
                                childList: false,
                                subtree: true // Watch entire subtree
                            });
                        }
                        preventDarkMode();
                    });
                } else {
                    if (document.documentElement) {
                        observer.observe(document.documentElement, {
                            attributes: true,
                            attributeFilter: ['class'],
                            childList: false,
                            subtree: true
                        });
                    }
                    preventDarkMode();
                }
                
                // Also check periodically as a backup - very frequent
                setInterval(function() {
                    preventDarkMode();
                    // Console log for debugging
                    if (document.documentElement && document.documentElement.classList.contains('dark')) {
                        console.warn('[app.blade.php] Dark class detected and removed by interval check');
                    }
                }, 50);
                
                // Console log for verification
                console.log('[app.blade.php] Dark mode observer initialized');
            })();
        </script>

        <title inertia>{{ config('app.name', 'bylaa') }}</title>

        <link rel="icon" href="/assets/web/images/logo/fav_icon.png" type="image/png">
        <link rel="apple-touch-icon" href="/assets/web/images/logo/fav_icon.png">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
             href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
             rel="stylesheet"
        />

        @vite(['resources/js/app.ts'])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
