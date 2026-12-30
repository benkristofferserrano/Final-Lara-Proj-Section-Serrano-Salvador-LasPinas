<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'BITS') | {{ config('app.name', 'BITS Portal') }}</title>

    <script>
        (() => {
            try {
                const saved = localStorage.getItem('bits-theme');
                document.documentElement.dataset.theme = saved || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            } catch (e) {
                document.documentElement.dataset.theme = 'light';
            }
        })();
    </script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-orange-50 font-sans antialiased text-gray-800 portal-public">

    @include('layouts.navigation')

    <main>
        @yield('content')
    </main>

    <footer class="mt-12 border-t border-orange-100 bg-white">
        <div class="mx-auto max-w-7xl px-6 py-6 text-center text-sm text-gray-500">
            BITS – Builders in Information Technology Society
        </div>
    </footer>

</body>
</html>
