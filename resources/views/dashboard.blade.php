<x-app-layout>
    <x-slot name="header">
        <div class="portal-heading-copy">
            <p class="portal-kicker">BITS MEMBER SPACE</p>
            <h2 class="text-2xl font-extrabold">Dashboard</h2>
        </div>
    </x-slot>

    <main class="portal-dashboard min-h-screen px-4 py-9 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <section class="portal-welcome-panel">
                <div class="portal-welcome-copy">
                    <span class="portal-welcome-tag">BUILDERS IN INFORMATION TECHNOLOGY SOCIETY</span>
                    <h1>Welcome back, {{ auth()->user()->name }}.</h1>
                    <p>Your BITS workspace for organization updates, activities, and student services.</p>
                    <div class="portal-welcome-meta"><span class="portal-live-dot"></span>{{ ucfirst(auth()->user()->role) }} account <span class="portal-meta-divider">•</span> Caraga State University</div>
                </div>
                <div class="portal-welcome-mark" aria-hidden="true"><span>B</span><small>BITS</small></div>
            </section>

            <div class="portal-section-heading">
                <div><p class="portal-kicker">YOUR ORGANIZATION</p><h2>Quick access</h2><p>Jump into the tools and information you need.</p></div>
            </div>

            <section class="portal-quick-grid">
                <a href="{{ route('home') }}" class="portal-quick-card">
                    <span class="portal-quick-icon">⌂</span><span class="portal-card-arrow">↗</span>
                    <h3>Organization Home</h3><p>Visit the BITS homepage and explore the latest highlights.</p><span class="portal-card-link">Explore homepage <b>→</b></span>
                </a>
                <a href="{{ route('public.announcements.index') }}" class="portal-quick-card">
                    <span class="portal-quick-icon">▤</span><span class="portal-card-arrow">↗</span>
                    <h3>Announcements</h3><p>Stay informed about official notices and organization updates.</p><span class="portal-card-link">View announcements <b>→</b></span>
                </a>
                @if(in_array(auth()->user()->role, ['admin','staff']))
                    <a href="{{ route('attendance.events') }}" class="portal-quick-card">
                        <span class="portal-quick-icon">▦</span><span class="portal-card-arrow">↗</span>
                        <h3>Event Attendance</h3><p>Manage event attendance and record student time-in and time-out.</p><span class="portal-card-link">Manage attendance <b>→</b></span>
                    </a>
                @endif
                @if(auth()->user()->role === 'student')
                    <a href="{{ route('student-hub.index') }}" class="portal-quick-card">
                        <span class="portal-quick-icon">◎</span><span class="portal-card-arrow">↗</span>
                        <h3>Student Hub</h3><p>Review your participation and event attendance history.</p><span class="portal-card-link">Open student hub <b>→</b></span>
                    </a>
                @endif
                <a href="{{ route('profile.edit') }}" class="portal-quick-card">
                    <span class="portal-quick-icon">◉</span><span class="portal-card-arrow">↗</span>
                    <h3>Profile Settings</h3><p>Review your account information and update your profile.</p><span class="portal-card-link">Manage profile <b>→</b></span>
                </a>
            </section>

            <section class="portal-dashboard-note">
                <div class="portal-note-icon">✦</div><div><h3>Built for the BITS community</h3><p>One space for communication, participation, and the work that brings our organization together.</p></div>
                <span class="portal-note-year">A.Y. 2026–2027</span>
            </section>
        </div>
    </main>
</x-app-layout>
