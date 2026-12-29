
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
    <header class="border-b border-orange-100 bg-white">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <a href="{{ url('/') }}" class="text-lg font-bold text-orange-700">
                BITS
                <span class="text-sm font-medium text-gray-600">
                    | Builders in Information Technology Society
                </span>
            </a>

            <div class="flex items-center gap-5 text-sm font-medium">
                <a href="{{ url('/') }}" class="text-gray-600 hover:text-orange-700">
                    Home
                </a>

                <a href="{{ route('public.announcements.index') }}" class="text-gray-600 hover:text-orange-700">
                    Announcements
                </a>

                <button type="button" class="portal-theme-toggle" data-theme-toggle aria-label="Switch theme">
                    <span data-theme-icon>☾</span>
                    <span class="portal-theme-label">Dark Mode</span>
                </button>

                @auth
                    @if (auth()->user()->role === 'student')
                        <a href="{{ route('student.events.index') }}" class="text-gray-600 hover:text-orange-700">
                            Events
                        </a>

                        <a href="{{ route('student.feedback.index') }}" class="text-gray-600 hover:text-orange-700">
                            Feedback
                        </a>
                    @endif

                    <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-orange-700">
                        Dashboard
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-orange-700">
                            Log Out
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-orange-700">
                        Log In
                    </a>
                @endauth
            </div>
        </nav>
    </header>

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
