<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="color-scheme" content="light">
        <meta name="theme-color" content="#ffffff">

        <style>
            html { background-color: #fff; color-scheme: light; }
        </style>

        {{-- Single, synchronous, one-shot light-mode enforcer. No intervals, no observers. --}}
        <script>
            (function () {
                var d = document.documentElement;
                if (d) {
                    d.classList.remove('dark');
                    if (!d.classList.contains('light')) d.classList.add('light');
                }
            })();
        </script>

        <script>
            (function () {
                try {
                    if (window.top !== window.self) {
                        window.top.location = window.self.location.href;
                    }
                } catch (e) {
                    window.self.location = window.location.href;
                }
            })();
        </script>

        <title inertia>{{ config('app.name', 'bylaa') }}</title>

        <link rel="icon" href="/assets/web/images/logo/fav_icon.png" type="image/png">
        <link rel="apple-touch-icon" href="/assets/web/images/logo/fav_icon.png">

        {{-- Non-blocking Google Fonts: preload as style, then swap to stylesheet --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            rel="preload"
            as="style"
            href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
            onload="this.onload=null;this.rel='stylesheet'"
        />
        <noscript>
            <link
                rel="stylesheet"
                href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
            />
        </noscript>

        @vite(['resources/js/app.ts'])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
