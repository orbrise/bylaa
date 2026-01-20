<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {{-- Inline style to set the HTML background color based on our theme in app.css --}}
        <style>
            html {
                background-color: oklch(1 0 0);
            }
        </style>
        {{-- Force light mode for website (non-admin pages) --}}
        @if(!request()->is('admin*'))
        <script>
            // Immediately prevent dark mode - must run before any other scripts
            (function() {
                'use strict';
                // Remove dark class immediately
                if (document.documentElement) {
                    document.documentElement.classList.remove('dark');
                }
                
                // Override matchMedia to always return light mode for web pages
                const originalMatchMedia = window.matchMedia;
                window.matchMedia = function(query) {
                    if (query === '(prefers-color-scheme: dark)') {
                        return {
                            matches: false, // Always return false for dark mode preference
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
                };
                
                // Prevent dark mode from being added - aggressive observer
                const preventDarkMode = function() {
                    if (document.documentElement.classList.contains('dark')) {
                        document.documentElement.classList.remove('dark');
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
                });
                
                if (document.documentElement) {
                    observer.observe(document.documentElement, {
                        attributes: true,
                        attributeFilter: ['class'],
                        childList: false,
                        subtree: false
                    });
                }
                
                // Also check periodically as a backup
                setInterval(preventDarkMode, 100);
            })();
        </script>
        @endif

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
