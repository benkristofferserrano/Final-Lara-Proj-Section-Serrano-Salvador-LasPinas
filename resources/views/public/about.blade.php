@extends('layouts.public')

@section('title', 'About BITS')

@section('content')
    {{-- Page Header --}}
    <section class="bg-white border-b border-orange-100">
        <div class="mx-auto max-w-7xl px-6 py-12">
            <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div class="max-w-3xl">
                    <p class="text-sm font-semibold uppercase tracking-wide text-orange-600">
                        About Our Organization
                    </p>
                    <h1 class="mt-2 text-3xl font-bold text-gray-900 sm:text-4xl">
                        Builders in Information Technology Society (BITS)
                    </h1>
                    <p class="mt-3 text-gray-600 leading-relaxed">
                        The official student organization representing Information Technology students of the
                        College of Computing and Information Sciences (CCIS) at Caraga State University.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('public.announcements.index') }}"
                       class="inline-flex items-center rounded-lg bg-orange-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-700">
                        Announcements
                    </a>
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center rounded-lg border border-orange-100 bg-orange-50 px-5 py-2.5 text-sm font-semibold text-orange-700 hover:bg-orange-100">
                        ← Back to Home
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-6 py-10 space-y-10">

        {{-- Organization Overview --}}
        <section id="overview" class="rounded-xl border border-orange-100 bg-white p-7 shadow-sm sm:p-9">
            <div class="flex flex-col gap-6 md:flex-row md:items-center">
                <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-xl border border-orange-100 bg-orange-50 p-3">
                    <img src="{{ asset('images/bits-logo.png') }}" alt="BITS logo" class="h-full w-full object-contain">
                </div>

                <div>
                    <span class="inline-block rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">
                        Organization Overview
                    </span>
                    <h2 class="mt-3 text-2xl font-bold text-gray-900">
                        Connecting IT Minds, Building Digital Futures
                    </h2>
                    <p class="mt-2 leading-relaxed text-gray-600">
                        BITS serves as the unified voice and community hub for Information Technology students in CCIS.
                        Through technical workshops, student-led initiatives, academic support, and community events,
                        the organization empowers future IT professionals to grow in competence, collaboration, and character.
                    </p>
                </div>
            </div>
        </section>

        {{-- Mission & Vision --}}
        <section id="mission" class="grid gap-6 md:grid-cols-2">
            <article class="rounded-xl border border-orange-100 bg-white p-7 shadow-sm">
                <span class="inline-block rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">
                    Our Mission
                </span>
                <h2 class="mt-3 text-xl font-bold text-gray-900">
                    Empowering IT Students
                </h2>
                <p class="mt-2 leading-relaxed text-gray-600">
                    To cultivate a collaborative environment for Information Technology students by providing
                    accessible academic resources, hands-on technical activities, transparent communication,
                    and meaningful leadership opportunities within Caraga State University.
                </p>
            </article>

            <article class="rounded-xl border border-orange-100 bg-white p-7 shadow-sm">
                <span class="inline-block rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">
                    Our Vision
                </span>
                <h2 class="mt-3 text-xl font-bold text-gray-900">
                    A Thriving Tech Community
                </h2>
                <p class="mt-2 leading-relaxed text-gray-600">
                    To be a dynamic, student-centered IT organization recognized for technical excellence,
                    responsible digital leadership, and active service to the College of Computing and
                    Information Sciences and the broader community.
                </p>
            </article>
        </section>

        {{-- Core Pillars --}}
        <section aria-labelledby="pillars-heading">
            <div class="mb-5">
                <p class="text-sm font-semibold uppercase tracking-wide text-orange-600">
                    What Drives Us
                </p>
                <h2 id="pillars-heading" class="mt-1 text-2xl font-bold text-gray-900">
                    Core Pillars of BITS
                </h2>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                <article class="rounded-xl border border-orange-100 bg-white p-6 shadow-sm">
                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-orange-100 text-lg font-bold text-orange-700">
                        ✦
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-gray-900">Innovation</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        Encouraging creative problem-solving, software building, and continuous learning in modern
                        computing and information technology.
                    </p>
                </article>

                <article class="rounded-xl border border-orange-100 bg-white p-6 shadow-sm">
                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-orange-100 text-lg font-bold text-orange-700">
                        ◎
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-gray-900">Leadership</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        Developing capable student leaders who represent IT learners, organize impactful events,
                        and uphold integrity and teamwork.
                    </p>
                </article>

                <article class="rounded-xl border border-orange-100 bg-white p-6 shadow-sm">
                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-orange-100 text-lg font-bold text-orange-700">
                        ⚑
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-gray-900">Service</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        Supporting fellow students through timely updates, transparent event attendance tracking,
                        and an open feedback channel.
                    </p>
                </article>
            </div>
        </section>

        {{-- Portal Features / Quick Links --}}
        <section aria-labelledby="portal-services-heading" class="rounded-xl border border-orange-100 bg-white p-7 shadow-sm">
            <div class="mb-6">
                <p class="text-sm font-semibold uppercase tracking-wide text-orange-600">
                    Inside the Portal
                </p>
                <h2 id="portal-services-heading" class="mt-1 text-2xl font-bold text-gray-900">
                    Explore BITS Services
                </h2>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <a href="{{ route('public.announcements.index') }}"
                   class="block rounded-xl border border-orange-100 bg-orange-50 p-5 transition hover:border-orange-300">
                    <h3 class="font-bold text-gray-900">Announcements</h3>
                    <p class="mt-1 text-sm text-gray-600">Official notices, memos, and updates from BITS.</p>
                    <span class="mt-3 inline-block text-xs font-semibold text-orange-700">View updates →</span>
                </a>

                @if (auth()->user()->role === 'student')
                    <a href="{{ route('student.events.index') }}"
                       class="block rounded-xl border border-orange-100 bg-orange-50 p-5 transition hover:border-orange-300">
                        <h3 class="font-bold text-gray-900">Events &amp; Activities</h3>
                        <p class="mt-1 text-sm text-gray-600">Browse upcoming and past organization activities.</p>
                        <span class="mt-3 inline-block text-xs font-semibold text-orange-700">Browse events →</span>
                    </a>
                @elseif (in_array(auth()->user()->role, ['admin', 'staff']))
                    <a href="{{ route(auth()->user()->role . '.events.index') }}"
                       class="block rounded-xl border border-orange-100 bg-orange-50 p-5 transition hover:border-orange-300">
                        <h3 class="font-bold text-gray-900">Manage Events</h3>
                        <p class="mt-1 text-sm text-gray-600">Create and coordinate organization activities.</p>
                        <span class="mt-3 inline-block text-xs font-semibold text-orange-700">Open events →</span>
                    </a>
                @endif

                <a href="{{ route('student-hub.index') }}"
                   class="block rounded-xl border border-orange-100 bg-orange-50 p-5 transition hover:border-orange-300">
                    <h3 class="font-bold text-gray-900">Student Hub</h3>
                    <p class="mt-1 text-sm text-gray-600">Check student participation and event attendance records.</p>
                    <span class="mt-3 inline-block text-xs font-semibold text-orange-700">Open hub →</span>
                </a>

                @if (auth()->user()->role === 'student')
                    <a href="{{ route('student.feedback.create') }}"
                       class="block rounded-xl border border-orange-100 bg-orange-50 p-5 transition hover:border-orange-300">
                        <h3 class="font-bold text-gray-900">Feedback</h3>
                        <p class="mt-1 text-sm text-gray-600">Share suggestions and concerns with BITS officers.</p>
                        <span class="mt-3 inline-block text-xs font-semibold text-orange-700">Submit feedback →</span>
                    </a>
                @elseif (in_array(auth()->user()->role, ['admin', 'staff']))
                    <a href="{{ route(auth()->user()->role . '.feedback.index') }}"
                       class="block rounded-xl border border-orange-100 bg-orange-50 p-5 transition hover:border-orange-300">
                        <h3 class="font-bold text-gray-900">Student Feedback</h3>
                        <p class="mt-1 text-sm text-gray-600">Review and respond to member suggestions.</p>
                        <span class="mt-3 inline-block text-xs font-semibold text-orange-700">Review feedback →</span>
                    </a>
                @endif
            </div>
        </section>

        {{-- Campus & Academic Year Strip --}}
        <section class="rounded-xl border border-orange-100 bg-white px-7 py-5 shadow-sm flex flex-wrap items-center justify-between gap-3">
            <div class="text-sm text-gray-600">
                <strong class="text-gray-900">Builders in Information Technology Society (BITS)</strong>
                · College of Computing and Information Sciences · Caraga State University
            </div>
            <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">
                A.Y. 2026–2027
            </span>
        </section>

    </div>
@endsection
