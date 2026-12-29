<x-app-layout>
    <main class="bits-page">
        <section class="bits-hero">
            <div class="bits-hero-inner">
                <div class="bits-eyebrow"><span>✧</span> Official BITS Organization Portal</div>
                <h1>Connecting IT Students Through<br><span>Innovation, Leadership &amp; Service</span></h1>
                <p class="bits-hero-copy">
                    Welcome to the official digital gateway of the Builders in Information Technology Society.
                    Stay informed about organization announcements, upcoming activities, and important updates for the BITS community.
                </p>
                <div class="bits-hero-actions">
                    <a class="bits-btn bits-btn-orange" href="{{ route('public.announcements.index') }}">⚑&nbsp; Latest Announcements <span>↓</span></a>
                    <a class="bits-btn bits-btn-white" href="#about">✥&nbsp; About BITS</a>
                </div>
                <div class="bits-stats">
                    <div class="bits-stat"><strong>{{ $publishedAnnouncementCount }}</strong><span>Published Announcements</span></div>
                    <div class="bits-stat bits-stat-accent"><strong>{{ $upcomingEventCount }}</strong><span>Upcoming Events Listed</span></div>
                    <div class="bits-stat"><strong>5</strong><span>Portal Sections</span></div>
                </div>
            </div>
        </section>

        <section class="bits-content-area">
            <div class="bits-content-grid">
                <section class="bits-announcements" id="announcements">
                    <div class="bits-heading-row">
                        <div><h2>Announcements</h2><p>Official news, notices, and updates from BITS.</p></div>
                        <a href="{{ route('public.announcements.index') }}">View All Announcements <span>⟶</span></a>
                    </div>
                    <div class="bits-announcement-box">
                        @forelse($latestAnnouncements as $announcement)
                            <article class="bits-announcement-entry">
                                <div class="bits-announcement-symbol">▤</div>
                                <div class="bits-announcement-text">
                                    <small>{{ strtoupper($announcement->category ?: 'ORGANIZATION NOTICE') }}</small>
                                    <h3>{{ $announcement->title }}</h3>
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($announcement->content), 145) }}</p>
                                    <a href="{{ route('public.announcements.show', $announcement) }}">Read announcement →</a>
                                </div>
                                <time>{{ optional($announcement->published_at)->format('M d, Y') }}</time>
                            </article>
                        @empty
                            <div class="bits-empty-announcements">
                                <span class="bits-empty-icon">▤</span>
                                <h3>No announcements published yet</h3>
                                <p>There are no published BITS announcements at the moment.</p>
                                <p>Please check back for the latest organization updates.</p>
                            </div>
                        @endforelse
                    </div>
                </section>

                <aside class="bits-sidebar" id="events">
                    <section class="bits-side-card">
                        <div class="bits-side-heading"><h3>▣ &nbsp; Upcoming Events</h3><a href="#events">View All ⟶</a></div>
                        <div class="bits-upcoming-list">
                            @forelse($upcomingEvents as $event)
                                <article class="bits-upcoming-event">
                                    <div class="bits-event-date"><b>{{ $event->starts_at->format('d') }}</b><span>{{ $event->starts_at->format('M') }}</span></div>
                                    <div><h4>{{ $event->title }}</h4><p>{{ $event->starts_at->format('M d, Y · h:i A') }}</p></div>
                                </article>
                            @empty
                                <div class="bits-empty-small"><b>No upcoming events listed</b><p>Check back later for new BITS activities and schedules.</p></div>
                            @endforelse
                        </div>
                    </section>

                    <section class="bits-side-card bits-bulletin">
                        <div class="bits-side-heading"><h3>▥ &nbsp; BITS Bulletin Board</h3></div>
                        <div class="bits-bulletin-note">
                            <small>ORGANIZATION NOTICE</small>
                            <p>New BITS notices and reminders will appear here when published.</p>
                        </div>
                    </section>
                </aside>
            </div>

            <div class="bits-info-grid">
                <section class="bits-info-card" id="about">
                    <h2>About Builders in Information Technology Society</h2>
                    <p>
                        The Builders in Information Technology Society (BITS) is the organization representing Information Technology
                        students of the College of Computing and Information Sciences at Caraga State University. This portal brings
                        organization information, announcements, events, and member updates together in one place.
                    </p>
                    <a href="#top" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;">Back to Home ↑</a>
                </section>
                <section class="bits-info-card" id="feedback">
                    <h2>Feedback &amp; Suggestions</h2>
                    <p>
                        BITS members can use the organization’s private feedback channel to share suggestions.
                        The feedback submission feature will be connected here when its module is implemented.
                    </p>
                </section>
            </div>
        </section>

        <footer class="bits-footer">
            <div class="bits-footer-main">
                <div class="bits-footer-brand">
                    <img src="{{ asset('images/bits-logo.png') }}" alt="BITS official logo">
                    <div><strong>BITS OFFICIAL PORTAL</strong><span>Builders in Information Technology Society</span></div>
                    <p>The official organizational portal for BITS members of the College of Computing and Information Sciences, Caraga State University.</p>
                    <small>Connecting IT Minds, Building Digital Futures.</small>
                </div>
                <div class="bits-footer-column">
                    <h3>DISCOVER</h3>
                    <a href="{{ route('home') }}">Home</a>
                    <a href="#about">About BITS</a>
                    <a href="{{ route('public.announcements.index') }}">Announcements</a>
                    <a href="#events">Events &amp; Activities</a>
                    <a href="#feedback">Feedback</a>
                </div>
                <div class="bits-footer-column">
                    <h3>MEMBER ACCESS</h3>
                    <a href="{{ route('dashboard') }}">My Account</a>
                    <a href="{{ route('profile.edit') }}">Profile Settings</a>
                    @if(auth()->user()->role === 'student')
                        <a href="{{ route('student-hub.index') }}">Student Hub</a>
                    @elseif(in_array(auth()->user()->role, ['admin', 'staff']))
                        <a href="{{ route('attendance.events') }}">Event Attendance</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Log Out</button></form>
                </div>
            </div>
            <div class="bits-footer-bottom"><span>© 2026 Builders in Information Technology Society (BITS). All rights reserved.</span><span>Caraga State University · CCIS · AY 2026–2027</span></div>
        </footer>
    </main>
</x-app-layout>
