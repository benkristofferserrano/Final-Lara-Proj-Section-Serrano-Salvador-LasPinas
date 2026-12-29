<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'BITS Official Portal') }}</title>
        <script>(() => { try { const saved = localStorage.getItem('bits-theme'); document.documentElement.dataset.theme = saved || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'); } catch (e) { document.documentElement.dataset.theme = 'light'; } })();</script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased portal-guest">
        <div class="portal-guest-toolbar"><a href="{{ url('/') }}" class="portal-guest-brand">BITS <span>OFFICIAL PORTAL</span></a><button type="button" class="portal-theme-toggle" data-theme-toggle><span data-theme-icon>☾</span><span class="portal-theme-label">Dark Mode</span></button></div>
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 portal-guest-shell">
            <div>
                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 portal-guest-card shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
