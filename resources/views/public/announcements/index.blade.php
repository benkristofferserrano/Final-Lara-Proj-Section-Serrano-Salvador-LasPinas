@extends('layouts.public')

@section('title', 'Announcements')

@section('content')
    @php($canManageAnnouncements = in_array(auth()->user()->role, ['admin', 'staff'], true))
    @php($announcementRoute = auth()->user()->role === 'staff' ? 'staff.announcements' : 'admin.announcements')

    <section class="portal-announcements-hero">
        <div class="mx-auto flex max-w-7xl flex-wrap items-end justify-between gap-5 px-6 py-12">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-orange-600">Stay informed</p>
                <h1 class="mt-2 text-3xl font-bold text-gray-900 sm:text-4xl">Announcements</h1>
                <p class="mt-3 max-w-2xl text-gray-600">Read the latest news, reminders, and updates from the student organization.</p>
            </div>
            @if ($canManageAnnouncements)
                <a href="{{ route($announcementRoute . '.create') }}" class="portal-announcement-create">+ Create Announcement</a>
            @endif
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-10">
        @if (session('success'))
            <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-5 py-3 text-sm font-medium text-green-800">{{ session('success') }}</div>
        @endif

        @forelse ($announcements as $announcement)
            <article class="portal-announcement-card mb-5 rounded-xl border p-6 shadow-sm">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">{{ $announcement->category ?? 'General' }}</span>
                    @if ($announcement->published_at)
                        <span class="text-sm text-gray-500">{{ $announcement->published_at->format('F d, Y') }}</span>
                    @else
                        <span class="text-sm text-gray-500">Created {{ $announcement->created_at->format('F d, Y') }}</span>
                    @endif
                    @if ($canManageAnnouncements)
                        <span class="portal-announcement-status {{ $announcement->status === 'published' ? 'is-published' : 'is-draft' }}">{{ ucfirst($announcement->status) }}</span>
                    @endif
                </div>

                <h2 class="mt-3 text-xl font-bold text-gray-900">{{ $announcement->title }}</h2>
                <p class="mt-2 whitespace-pre-line text-gray-600">{{ \Illuminate\Support\Str::limit($announcement->content, 220) }}</p>

                <div class="mt-4 flex flex-wrap items-center gap-4">
                    @if ($canManageAnnouncements)
                        <a href="{{ route($announcementRoute . '.show', $announcement) }}" class="font-semibold text-orange-700 hover:text-orange-800">View announcement →</a>
                        <a href="{{ route($announcementRoute . '.edit', $announcement) }}" class="font-semibold text-orange-700 hover:text-orange-800">Edit</a>
                        <form action="{{ route($announcementRoute . '.destroy', $announcement) }}" method="POST" onsubmit="return confirm('Delete this announcement?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="font-semibold text-red-600 hover:text-red-700">Delete</button>
                        </form>
                    @else
                        <a href="{{ route('public.announcements.show', $announcement) }}" class="font-semibold text-orange-700 hover:text-orange-800">Read announcement →</a>
                    @endif
                </div>
            </article>
        @empty
            <div class="portal-announcement-card rounded-xl border px-6 py-14 text-center shadow-sm">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-orange-100 text-orange-700">▤</div>
                <h2 class="mt-4 text-xl font-bold text-gray-900">No announcements yet</h2>
                <p class="mt-2 text-gray-600">There are currently no announcements. Please check back later for updates.</p>
            </div>
        @endforelse

        @if ($announcements->hasPages())
            <div class="mt-8">{{ $announcements->links() }}</div>
        @endif
    </section>
@endsection
