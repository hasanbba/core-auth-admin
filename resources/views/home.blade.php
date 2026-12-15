<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>

        {{-- Self-contained page: no build assets, so it renders even before `npm run build`. --}}
        <style>
            html, body {
                margin: 0;
                height: 100%;
                background: #000;
            }

            body {
                display: grid;
                place-items: center;
                overflow: hidden;
            }

            .home-name {
                margin: 0;
                padding: 0 1rem;
                font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Nirmala UI", "Noto Sans Bengali", "Vrinda", sans-serif;
                font-size: clamp(2.5rem, 9vw, 7rem);
                font-weight: 800;
                letter-spacing: 0.02em;
                text-align: center;
                line-height: 1.15;
                background: linear-gradient(90deg, #ff004c, #ffb300, #00e5ff, #76ff03, #d500f9, #ff004c);
                background-size: 300% 100%;
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
                animation: home-shift 6s linear infinite, home-pulse 2.4s ease-in-out infinite;
            }

            @keyframes home-shift {
                from { background-position: 0% 50%; }
                to   { background-position: 300% 50%; }
            }

            @keyframes home-pulse {
                0%, 100% { filter: drop-shadow(0 0 0.15em rgb(255 255 255 / 0.15)); }
                50%      { filter: drop-shadow(0 0 0.6em rgb(255 255 255 / 0.45)); }
            }

            @media (prefers-reduced-motion: reduce) {
                .home-name {
                    animation: none;
                    background-position: 0% 50%;
                }
            }
        </style>
    </head>
    <body>
        <h1 class="home-name">Mhamudul Hasan</h1>
    </body>
</html>
