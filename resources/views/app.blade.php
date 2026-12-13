<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"  @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        {{-- Inline script to detect system dark mode preference and apply it immediately --}}
        <script>
            (function() {
                const appearance = '{{ $appearance ?? "system" }}';

                if (appearance === 'system') {
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                    if (prefersDark) {
                        document.documentElement.classList.add('dark');
                    }
                }
            })();
        </script>

        {{-- Paint the canvas before the bundle loads to avoid a flash/shift. --}}
        <style>
            html {
                background-color: #f8fafc;
            }

            html.dark {
                background-color: #0b1210;
            }

            html.dark #app-splash {
                background-color: #0b1210 !important;
            }
        </style>

        <title inertia>{{ config('app.name', 'Laravel') }}</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        {{-- Self-hosted variable font; preload the single subset. --}}
        <link
            rel="preload"
            href="/fonts/plus-jakarta-sans-latin.woff2"
            as="font"
            type="font/woff2"
            crossorigin
        />

        @routes
        @vite(['resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        {{-- Instant first paint while the Inertia bundle hydrates (removed on mount). --}}
        <div
            id="app-splash"
            aria-hidden="true"
            style="
                position: fixed;
                inset: 0;
                z-index: 50;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-direction: column;
                gap: 0.75rem;
                background: #f8fafc;
                font-family: ui-sans-serif, system-ui, sans-serif;
            "
        >
            <div
                style="
                    width: 44px;
                    height: 44px;
                    border-radius: 12px;
                    background: #005a2b;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #fff;
                    font-weight: 700;
                    font-size: 18px;
                "
            >
                S
            </div>
            <p style="margin: 0; font-size: 12px; letter-spacing: 0.08em; text-transform: uppercase; color: #64748b">
                Presensi PDM
            </p>
        </div>
        @inertia
    </body>
</html>
