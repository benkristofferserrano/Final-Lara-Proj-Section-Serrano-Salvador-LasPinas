@extends('layouts.public')

@section('title', 'Announcements')

@section('content')
    <section class="bg-white">
        <div class="mx-auto max-w-7xl px-6 py-12">
            <p class="text-sm font-semibold uppercase tracking-wide text-orange-600">
                Stay informed
            </p>
            <h1 class="mt-2 text-3xl font-bold text-gray-900 sm:text-4xl">
                Announcements
            </h1>
            <p class="mt-3 max-w-2xl text-gray-600">
                Read the latest news, reminders, and updates from the student organization.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-10">
        @forelse ($announcements as $announcement)
            <article class="mb-5 rounded-xl border border-orange-100 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">
                        {{ $announcement->category ?? 'General' }}
                    </span>
                    @if ($announcement->published_at)
                        <span class="text-sm text-gray-500">
                            {{ $announcement->published_at->format('F d, Y') }}
                        </span>
                    @endif
                </div>

                <h2 class="mt-3 text-xl font-bold text-gray-900">
                    {{ $announcement->title }}
                </h2>

                <p class="mt-2 whitespace-pre-line text-gray-600">
                    {{ \Illuminate\Support\Str::limit($announcement->content, 220) }}
                </p>

                <a href="{{ route('public.announcements.show', $announcement) }}"
                   class="mt-4 inline-flex font-semibold text-orange-700 hover:text-orange-800">
                    Read announcement <span aria-hidden="true" class="ml-1">→</span>
                </a>
            </article>
        @empty
            <div class="rounded-xl border border-orange-100 bg-white px-6 py-14 text-center shadow-sm">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-orange-100 text-orange-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M7 8h10M7 12h10M7 16h6M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                    </svg>
                </div>
                <h2 class="mt-4 text-xl font-bold text-gray-900">
                    No announcements yet
                </h2>
                <p class="mt-2 text-gray-600">
                    There are currently no published announcements. Please check back later for updates.
                </p>
            </div>
        @endforelse

        @if ($announcements->hasPages())
            <div class="mt-8">
                {{ $announcements->links() }}
            </div>
        @endif
    </section>
@endsection
