<nav class="bits-top-nav" x-data="{ open: false, aboutOpen: false, updatesOpen: false, accountOpen: false }">
    <div class="bits-nav-inner">
        <a href="{{ route('home') }}" class="bits-nav-brand">
            <img src="{{ asset('images/bits-logo.png') }}" alt="BITS logo">
            <span><b>BITS</b><small>OFFICIAL PORTAL</small></span>
        </a>
        <div class="bits-nav-links">
            <a class="{{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}">Home</a>
            <div class="bits-nav-dropdown">
                <button type="button" @click="aboutOpen = !aboutOpen">About <span>⌄</span></button>
                <div class="bits-nav-dropdown-menu" x-show="aboutOpen" @click.outside="aboutOpen = false" x-cloak>
                    <a href="{{ route('home') }}#about">About BITS</a>
                </div>
            </div>
            <div class="bits-nav-dropdown">
                <button type="button" @click="updatesOpen = !updatesOpen">Updates &amp; Activities <span>⌄</span></button>
                <div class="bits-nav-dropdown-menu" x-show="updatesOpen" @click.outside="updatesOpen = false" x-cloak>
                    <a href="{{ route('home') }}#announcements">Announcements</a>
                    <a href="{{ route('home') }}#events">Upcoming Events</a>
                </div>
            </div>
            <a href="{{ route('home') }}#feedback">Feedback</a>
        </div>
        <div class="bits-nav-actions">
            <button class="bits-theme-button" type="button" onclick="document.querySelector('.bits-page')?.classList.toggle('bits-dark')" aria-label="Toggle dark mode">☼</button>
            <div class="bits-account-wrap">
                <button class="bits-account-button" type="button" @click="accountOpen = !accountOpen">My Account</button>
                <div class="bits-account-menu" x-show="accountOpen" @click.outside="accountOpen = false" x-cloak>
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="{{ route('profile.edit') }}">Profile Settings</a>
                    @if(auth()->user()->role === 'student')
                        <a href="{{ route('student-hub.index') }}">Student Hub</a>
                    @elseif(in_array(auth()->user()->role, ['admin', 'staff']))
                        <a href="{{ route('attendance.events') }}">Event Attendance</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Log Out</button></form>
                </div>
            </div>
        </div>
        <button class="bits-mobile-toggle" type="button" @click="open = !open" aria-label="Open menu">☰</button>
    </div>
    <div class="bits-mobile-nav" x-show="open" x-cloak>
        <a href="{{ route('home') }}">Home</a><a href="{{ route('home') }}#about">About</a>
        <a href="{{ route('home') }}#announcements">Announcements</a><a href="{{ route('home') }}#events">Events &amp; Activities</a>
        <a href="{{ route('home') }}#feedback">Feedback</a><a href="{{ route('dashboard') }}">My Account</a>
    </div>
</nav>
