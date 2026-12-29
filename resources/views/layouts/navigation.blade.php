<nav class="bits-top-nav" x-data="{ open: false, aboutOpen: false, updatesOpen: false, accountOpen: false }">
    @php
        $role = auth()->user()->role;
    @endphp

    <div class="bits-nav-inner">

        {{-- BITS Logo and Brand --}}
        <a href="{{ route('home') }}" class="bits-nav-brand">
            <img src="{{ asset('images/bits-logo.png') }}" alt="BITS logo">
            <span>
                <b>BITS</b>
                <small>OFFICIAL PORTAL</small>
            </span>
        </a>

        {{-- Desktop Navigation --}}
        <div class="bits-nav-links">

            <a class="{{ request()->routeIs('home') ? 'is-active' : '' }}"
               href="{{ route('home') }}">
                Home
            </a>

            <div class="bits-nav-dropdown">
                <button type="button" @click="aboutOpen = !aboutOpen">
                    About <span>⌄</span>
                </button>

                <div class="bits-nav-dropdown-menu"
                     x-show="aboutOpen"
                     @click.outside="aboutOpen = false"
                     x-cloak>
                    <a href="{{ route('home') }}#about">About BITS</a>
                </div>
            </div>

            <div class="bits-nav-dropdown">
                <button type="button" @click="updatesOpen = !updatesOpen">
                    Updates &amp; Activities <span>⌄</span>
                </button>

                <div class="bits-nav-dropdown-menu"
                     x-show="updatesOpen"
                     @click.outside="updatesOpen = false"
                     x-cloak>
                    <a href="{{ route('public.announcements.index') }}">Announcements</a>

                    @if ($role === 'student')
                        <a href="{{ route('student.events.index') }}">Events</a>
                    @elseif (in_array($role, ['admin', 'staff']))
                        <a href="{{ route($role . '.events.index') }}">Manage Events</a>
                    @endif
                </div>
            </div>

            <a href="{{ route('home') }}#feedback">Feedback</a>

            @if ($role === 'student')
                <a href="{{ route('student.feedback.index') }}">My Feedback</a>
            @elseif (in_array($role, ['admin', 'staff']))
                <a href="{{ route($role . '.feedback.index') }}">Student Feedback</a>
            @endif

        </div>

        {{-- Desktop Actions --}}
        <div class="bits-nav-actions">

            <a class="bits-account-button"
               style="display:inline-flex;align-items:center;text-decoration:none"
               href="{{ route('student-hub.index') }}">
                Student Hub
            </a>

            @if (request()->routeIs('home'))
                <button class="bits-theme-button"
                        type="button"
                        data-theme-toggle
                        aria-label="Toggle dark mode"
                        title="Toggle dark mode">
                    <span data-theme-icon aria-hidden="true">☼</span>
                </button>
            @else
                <button class="portal-theme-toggle"
                        type="button"
                        data-theme-toggle
                        aria-label="Switch theme"
                        title="Switch theme">
                    <span data-theme-icon aria-hidden="true">☾</span>
                    <span class="portal-theme-label">Dark mode</span>
                </button>
            @endif

            <div class="bits-account-wrap">
                <button class="bits-account-button"
                        type="button"
                        @click="accountOpen = !accountOpen">
                    My Account
                </button>

                <div class="bits-account-menu"
                     x-show="accountOpen"
                     @click.outside="accountOpen = false"
                     x-cloak>

                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="{{ route('profile.edit') }}">Profile Settings</a>
                    <a href="{{ route('student-hub.index') }}">Student Hub</a>

                    @if (in_array($role, ['admin', 'staff']))
                        <a href="{{ route('attendance.events') }}">Event Attendance</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Log Out</button>
                    </form>

                </div>
            </div>

        </div>

        {{-- Mobile Menu Button --}}
        <button class="bits-mobile-toggle"
                type="button"
                @click="open = !open"
                :aria-expanded="open"
                aria-label="Toggle navigation">
            <span x-show="!open">☰</span>
            <span x-show="open" x-cloak>✕</span>
        </button>

    </div>

    {{-- Mobile Navigation --}}
    <div class="bits-mobile-nav" x-show="open" x-cloak>

        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('home') }}#about">About BITS</a>
        <a href="{{ route('public.announcements.index') }}">Announcements</a>

        @if ($role === 'student')
            <a href="{{ route('student.events.index') }}">Events</a>
            <a href="{{ route('student.feedback.index') }}">My Feedback</a>
        @elseif (in_array($role, ['admin', 'staff']))
            <a href="{{ route($role . '.events.index') }}">Manage Events</a>
            <a href="{{ route($role . '.feedback.index') }}">Student Feedback</a>
        @endif

        <a href="{{ route('home') }}#feedback">Feedback</a>
        <a href="{{ route('student-hub.index') }}">Student Hub</a>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('profile.edit') }}">Profile Settings</a>

        @if (in_array($role, ['admin', 'staff']))
            <a href="{{ route('attendance.events') }}">Event Attendance</a>
        @endif

        @if (!request()->routeIs('home'))
            <button class="portal-theme-toggle"
                    type="button"
                    data-theme-toggle
                    aria-label="Switch theme">
                <span data-theme-icon aria-hidden="true">☾</span>
                <span class="portal-theme-label">Dark mode</span>
            </button>
        @endif

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Log Out</button>
        </form>

    </div>
</nav>