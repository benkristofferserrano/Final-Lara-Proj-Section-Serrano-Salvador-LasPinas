<nav class="bits-top-nav" x-data="{ open: false, updatesOpen: false, accountOpen: false }">
    <div class="bits-nav-inner">
        <a href="{{ auth()->check() ? route('home') : route('student-hub.index') }}" class="bits-nav-brand">
            <img src="{{ asset('images/bits-logo.png') }}" alt="BITS logo">
            <span><b>BITS</b><small>OFFICIAL PORTAL</small></span>
        </a>

        <div class="bits-nav-links">
            @auth
                <a class="{{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}">Home</a>
                <a href="{{ route('home') }}#about">About</a>
                <div class="bits-nav-dropdown">
                    <button type="button" @click="updatesOpen = !updatesOpen" :aria-expanded="updatesOpen.toString()">Updates &amp; Activities</button>
                    <div class="bits-nav-dropdown-menu" x-show="updatesOpen" @click.outside="updatesOpen = false" x-cloak>
                        <a href="{{ route('home') }}#announcements">Announcements</a>
                        <a href="{{ route('home') }}#events">Upcoming Events</a>
                    </div>
                </div>
                <a href="{{ route('home') }}#feedback">Feedback</a>
                <a class="{{ request()->routeIs('student-hub.*') ? 'is-active' : '' }}" href="{{ route('student-hub.index') }}">Student Hub</a>
            @else
                <a href="{{ route('login') }}">Home</a>
                <a href="{{ route('login') }}">About</a>
                <a href="{{ route('login') }}">Updates &amp; Activities</a>
                <a href="{{ route('login') }}">Feedback</a>
                <a href="{{ route('login') }}">Student Hub</a>
            @endauth
        </div>

        <div class="bits-nav-actions">
            <button class="portal-theme-toggle" type="button" data-theme-toggle aria-label="Switch theme" title="Switch theme">
                <span data-theme-icon aria-hidden="true">☀</span>
                <span class="portal-theme-label">Light Mode</span>
            </button>
            @auth
                <div class="bits-account-wrap">
                    <button class="bits-account-button" type="button" @click="accountOpen = !accountOpen" :aria-expanded="accountOpen.toString()">My Account</button>
                    <div class="bits-account-menu" x-show="accountOpen" @click.outside="accountOpen = false" x-cloak>
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                        <a href="{{ route('profile.edit') }}">Profile Settings</a>
                        <a href="{{ route('student-hub.index') }}">Student Hub</a>
                        @if(in_array(auth()->user()->role, ['admin', 'staff'], true))
                            <a href="{{ route('attendance.events') }}">Event Attendance</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Log Out</button></form>
                    </div>
                </div>
            @else
                <a class="bits-account-button" href="{{ route('login') }}">My Account</a>
            @endauth
        </div>

        <button class="bits-mobile-toggle" type="button" @click="open = !open" :aria-expanded="open.toString()" aria-label="Open menu">☰</button>
    </div>

    <div class="bits-mobile-nav" x-show="open" x-cloak>
        @auth
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('home') }}#about">About</a>
            <button type="button" class="bits-mobile-submenu-toggle" @click="updatesOpen = !updatesOpen">Updates &amp; Activities</button>
            <div class="bits-mobile-submenu" x-show="updatesOpen" x-cloak>
                <a href="{{ route('home') }}#announcements">Announcements</a>
                <a href="{{ route('home') }}#events">Upcoming Events</a>
            </div>
            <a href="{{ route('home') }}#feedback">Feedback</a>
            <a href="{{ route('student-hub.index') }}">Student Hub</a>
        @else
            <a href="{{ route('login') }}">Home</a>
            <a href="{{ route('login') }}">About</a>
            <a href="{{ route('login') }}">Updates &amp; Activities</a>
            <a href="{{ route('login') }}">Feedback</a>
            <a href="{{ route('login') }}">Student Hub</a>
        @endauth
        @auth
            <a href="{{ route('dashboard') }}">My Account</a>
            <a href="{{ route('profile.edit') }}">Profile Settings</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Log Out</button></form>
        @else
            <a href="{{ route('login') }}">My Account</a>
        @endauth
        <button class="portal-theme-toggle" type="button" data-theme-toggle aria-label="Switch theme" title="Switch theme">
            <span data-theme-icon aria-hidden="true">☀</span><span class="portal-theme-label">Light Mode</span>
        </button>
    </div>
</nav>
