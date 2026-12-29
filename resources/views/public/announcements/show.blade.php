@extends('layouts.public')

@section('title', $announcement->title)

@section('content')
    <section class="mx-auto max-w-4xl px-6 py-12">
        <article class="rounded-xl border border-orange-100 bg-white p-7 shadow-sm sm:p-10">
            <span class="text-sm font-semibold text-orange-700">
                {{ $announcement->category ?? 'General' }}
            </span>

            <h1 class="mt-3 text-3xl font-bold text-gray-900">
                {{ $announcement->title }}
            </h1>

            @if ($announcement->published_at)
                <p class="mt-3 text-sm text-gray-500">
                    Published {{ $announcement->published_at->format('F d, Y') }}
                </p>
            @endif

            <div class="mt-7 whitespace-pre-line border-t border-gray-100 pt-7 leading-7 text-gray-700">
                {{ $announcement->content }}
            </div>

            <a href="{{ route('public.announcements.index') }}"
               class="mt-8 inline-flex rounded-lg bg-orange-600 px-5 py-2.5 font-semibold text-white hover:bg-orange-700">
                Back to Announcements
            </a>
        </article>
    </section>
@endsection
