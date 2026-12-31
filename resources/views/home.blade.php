@extends('layouts.bits-home')

@section('title', 'Home')

@section('content')
<div
    class="bits-home"
    x-data="{ dark: false, mobileOpen: false, aboutOpen: false, updatesOpen: false }"
    :class="{ 'is-dark': dark }"
>
    <!-- Navigation -->
    <header class="bits-nav-wrap">
        <nav class="bits-container bits-nav" aria-label="Main navigation">
            <a href="{{ route('home') }}" class="bits-brand" aria-label="BITS homepage">
                <img src="{{ asset('images/bits-logo.png') }}" alt="BITS logo">
                <span class="bits-brand-copy">
                    <strong>BITS</strong>
                    <span>OFFICIAL PORTAL</span>
                </span>
            </a>

            <div class="bits-nav-links">
                <a href="#top" class="is-active">Home</a>

                <div class="bits-nav-dropdown"
                     @mouseenter="aboutOpen = true"
                     @mouseleave="aboutOpen = false">
                    <button type="button" class="bits-nav-button"
                            @click="aboutOpen = !aboutOpen"
                            :aria-expanded="aboutOpen">
                        About <span aria-hidden="true">⌄</span>
                    </button>

                    <div class="bits-dropdown-panel" x-cloak x-show="aboutOpen" x-transition>
                        <small>About BITS</small>
                        <a href="{{ route('about') }}" @click="aboutOpen = false">Organization Overview</a>
                        <a href="{{ route('about') }}#mission" @click="aboutOpen = false">Mission &amp; Vision</a>
                    </div>
                </div>

                <div class="bits-nav-dropdown"
                     @mouseenter="updatesOpen = true"
                     @mouseleave="updatesOpen = false">
                    <button type="button" class="bits-nav-button"
                            @click="updatesOpen = !updatesOpen"
                            :aria-expanded="updatesOpen">
                        Updates &amp; Activities <span aria-hidden="true">⌄</span>
                    </button>

                    <div class="bits-dropdown-panel" x-cloak x-show="updatesOpen" x-transition>
                        <small>Stay updated</small>
                        <a href="#announcements" @click="updatesOpen = false">Announcements</a>
                        <a href="#events" @click="updatesOpen = false">Events &amp; Activities</a>
                    </div>
                </div>

                <a href="#feedback">Feedback</a>
            </div>

            <div class="bits-nav-actions">
                <button type="button" class="bits-theme-toggle"
                        @click="dark = !dark"
                        :aria-label="dark ? 'Switch to light mode' : 'Switch to dark mode'"
                        :title="dark ? 'Switch to light mode' : 'Switch to dark mode'">
                    <span x-show="!dark" aria-hidden="true">☼</span>
                    <span x-cloak x-show="dark" aria-hidden="true">☾</span>
                </button>

                <a href="{{ route('dashboard') }}" class="bits-account">My Account</a>

                <button type="button" class="bits-menu-toggle"
                        @click="mobileOpen = !mobileOpen"
                        :aria-expanded="mobileOpen"
                        aria-label="Toggle navigation">
                    <span x-show="!mobileOpen" aria-hidden="true">☰</span>
                    <span x-cloak x-show="mobileOpen" aria-hidden="true">✕</span>
                </button>
            </div>
        </nav>

        <div class="bits-container bits-mobile-menu" x-cloak x-show="mobileOpen" x-transition>
            <a href="#top" @click="mobileOpen = false">Home</a>
            <a href="{{ route('about') }}" @click="mobileOpen = false">About BITS</a>
            <a href="#announcements" @click="mobileOpen = false">Announcements</a>
            <a href="#events" @click="mobileOpen = false">Events &amp; Activities</a>
            <a href="#feedback" @click="mobileOpen = false">Feedback</a>
            <a href="{{ route('dashboard') }}">My Account</a>
        </div>
    </header>

    <!-- Hero -->
    <section id="top" class="bits-hero">
        <div class="bits-container bits-hero-inner">
            <div class="bits-eyebrow">
                <span aria-hidden="true">✧</span>
                Official BITS Organization Portal
            </div>

            <h1>
                Connecting IT Students Through
                <span>Innovation, Leadership &amp; Service</span>
            </h1>

            <p class="bits-hero-copy">
                Welcome to the official digital gateway of the Builders in Information
                Technology Society. Stay informed about organization announcements,
                upcoming activities, and important updates for the BITS community.
            </p>

            <div class="bits-hero-actions">
                <a href="#announcements" class="bits-button-primary">
                    <span aria-hidden="true">⚑</span>
                    Latest Announcements
                    <span aria-hidden="true">↓</span>
                </a>

                <a href="#about" class="bits-button-secondary">
                    <span aria-hidden="true">◎</span>
                    About BITS
                </a>
            </div>

            <div class="bits-stats" aria-label="BITS portal statistics">
                <div class="bits-stat">
                    <strong>{{ $announcementCount }}</strong>
                    <span>Published Announcements</span>
                </div>

                <div class="bits-stat">
                    <strong>{{ $upcomingEventCount }}</strong>
                    <span>Upcoming Events Listed</span>
                </div>

                <div class="bits-stat">
                    <strong>5</strong>
                    <span>Portal Sections</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <main class="bits-container bits-content">

        <!-- Announcements -->
        <section id="announcements" aria-labelledby="announcements-heading">
            <div class="bits-section-heading">
                <div>
                    <h2 id="announcements-heading">Announcements</h2>
                    <p>Official news, notices, and updates from BITS.</p>
                </div>

                <a href="{{ route('public.announcements.index') }}" class="bits-text-link">
                    View All Announcements →
                </a>
            </div>

            <div class="bits-announcement-list">
                @forelse ($announcements as $announcement)
                    <article class="bits-announcement">
                        @if ($announcement->image_path)
                            <img
                                class="bits-announcement-image"
                                src="{{ asset('storage/' . $announcement->image_path) }}"
                                alt="Image for {{ $announcement->title }}"
                                loading="lazy"
                            >
                        @endif

                        <div class="bits-announcement-body">
                            <div class="bits-meta">
                                <span class="bits-category">
                                    {{ $announcement->category ?: 'Announcement' }}
                                </span>

                                @if ($announcement->published_at)
                                    <time datetime="{{ $announcement->published_at->toIso8601String() }}">
                                        {{ $announcement->published_at->format('M d, Y · g:i A') }}
                                    </time>
                                @endif
                            </div>

                            <h3>{{ $announcement->title }}</h3>

                            <p class="bits-announcement-copy">
                                {{ \Illuminate\Support\Str::limit(strip_tags($announcement->content), 260) }}
                            </p>

                            <a href="{{ route('public.announcements.show', $announcement) }}"
                               class="bits-read-more">
                                Read Full Announcement →
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="bits-empty">
                        <span class="bits-empty-icon" aria-hidden="true">▤</span>
                        <h3>No announcements published yet</h3>
                        <p>
                            There are no published BITS announcements at the moment.
                            Please check back for the latest organization updates.
                        </p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Sidebar -->
        <aside class="bits-sidebar" aria-label="BITS updates">

            <!-- Upcoming Events -->
            <section id="events" class="bits-side-card">
                <div class="bits-side-title">
                    <h3><span aria-hidden="true">▣</span> Upcoming Events</h3>

                    @if (auth()->user()->role === 'student')
                        <a href="{{ route('student.events.index') }}" class="bits-text-link">
                            View All →
                        </a>
                    @elseif (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.events.index') }}" class="bits-text-link">
                            Manage Events →
                        </a>
                    @elseif (auth()->user()->role === 'staff')
                        <a href="{{ route('staff.events.index') }}" class="bits-text-link">
                            Manage Events →
                        </a>
                    @endif
                </div>

                @forelse ($upcomingEvents as $event)
                    <article class="bits-bulletin-item">
                        <small>
                            {{ $event->start_date->format('M d, Y · g:i A') }}
                        </small>

                        @if (auth()->user()->role === 'student')
                            <a href="{{ route('student.events.show', $event) }}">
                                {{ $event->title }}
                            </a>
                        @else
                            <a href="{{ route(auth()->user()->role . '.events.show', $event) }}">
                                {{ $event->title }}
                            </a>
                        @endif

                        <p>{{ $event->venue }}</p>
                    </article>
                @empty
                    <div class="bits-event-empty">
                        <strong>No upcoming events listed</strong>
                        <p>Check back later for new BITS activities and schedules.</p>
                    </div>
                @endforelse
            </section>

            <!-- Bulletin Board -->
            <section class="bits-side-card">
                <div class="bits-side-title">
                    <h3><span aria-hidden="true">▤</span> BITS Bulletin Board</h3>
                </div>

                <div class="bits-bulletin">
                    @forelse ($announcements->take(2) as $notice)
                        <article class="bits-bulletin-item">
                            <small>{{ $notice->category ?: 'BITS Update' }}</small>

                            <a href="{{ route('public.announcements.show', $notice) }}">
                                {{ \Illuminate\Support\Str::limit($notice->title, 62) }}
                            </a>

                            <p>
                                {{ \Illuminate\Support\Str::limit(strip_tags($notice->content), 95) }}
                            </p>
                        </article>
                    @empty
                        <div class="bits-bulletin-item">
                            <small>Organization notice</small>
                            <p>New BITS notices and reminders will appear here when published.</p>
                        </div>
                    @endforelse
                </div>
            </section>

        </aside>
    </main>

    <!-- About and Feedback Panels -->
    <section class="bits-container bits-about-feedback">

        <article id="about" class="bits-info-panel">
            <h2>About Builders in Information Technology Society</h2>

            <p>
                The Builders in Information Technology Society (BITS) is the
                organization representing Information Technology students of the
                College of Computing and Information Sciences at Caraga State
                University. This portal brings organization information,
                announcements, events, and member updates together in one place.
            </p>

            <div style="display:flex;flex-wrap:wrap;gap:16px;align-items:center">
                <a href="{{ route('about') }}" class="bits-text-link">Learn More About BITS →</a>
                <a href="#top" class="bits-text-link">Back to Home ↑</a>
            </div>
        </article>

        <!-- Functional Feedback Panel -->
        <article id="feedback" class="bits-info-panel">
            <h2>Feedback &amp; Suggestions</h2>

            <p>
                BITS members can use the organization's private feedback
                channel to share suggestions and help improve the organization.
            </p>

            @if (auth()->user()->role === 'student')
                <a href="{{ route('student.feedback.create') }}" class="bits-text-link">
                    Submit Feedback →
                </a>
            @elseif (auth()->user()->role === 'admin')
                <a href="{{ route('admin.feedback.index') }}" class="bits-text-link">
                    Review Student Feedback →
                </a>
            @elseif (auth()->user()->role === 'staff')
                <a href="{{ route('staff.feedback.index') }}" class="bits-text-link">
                    Review Student Feedback →
                </a>
            @endif
        </article>

    </section>

    <!-- Footer -->
    <footer class="bits-footer">
        <div class="bits-container bits-footer-grid">

            <div>
                <div class="bits-footer-brand">
                    <img src="{{ asset('images/bits-logo.png') }}" alt="">

                    <div>
                        <strong>BITS OFFICIAL PORTAL</strong>
                        <span>Builders in Information Technology Society</span>
                    </div>
                </div>

                <p class="bits-footer-description">
                    The official organization portal for BITS members of the
                    College of Computing and Information Sciences, Caraga State University.
                </p>

                <p class="bits-footer-description">
                    Connecting IT Minds, Building Digital Futures.
                </p>
            </div>

            <div>
                <h4>Discover</h4>

                <div class="bits-footer-links">
                    <a href="#top">Home</a>
                    <a href="#about">About BITS</a>
                    <a href="#announcements">Announcements</a>
                    <a href="#events">Events &amp; Activities</a>
                    <a href="#feedback">Feedback</a>
                </div>
            </div>

            <div>
                <h4>Member Access</h4>

                <div class="bits-footer-links">
                    <a href="{{ route('dashboard') }}">My Account</a>
                    <a href="{{ route('profile.edit') }}">Profile Settings</a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" style="padding:0;border:0;background:none;color:inherit;font:inherit;cursor:pointer">
                            Log Out
                        </button>
                    </form>
                </div>
            </div>

        </div>

        <div class="bits-container bits-footer-bottom">
            <span>
                © {{ date('Y') }} Builders in Information Technology Society (BITS). All rights reserved.
            </span>

            <span>
                Caraga State University · CCIS · A.Y. 2026–2027
            </span>
        </div>
    </footer>

</div>
@endsection
