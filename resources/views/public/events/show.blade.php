
@extends('layouts.public')

@section('title', $event->title)

@section('content')
<div class="max-w-4xl mx-auto px-6 py-10">

    <a href="{{ route('student.events.index') }}"
       class="text-orange-700 font-semibold hover:underline">
        ← Back to Events
    </a>

    <div class="bg-white rounded-xl shadow-sm border border-orange-100 p-8 mt-6">

        <p class="text-sm font-semibold text-orange-600 uppercase tracking-wide">
            BITS Event
        </p>

        <h1 class="text-3xl font-bold text-gray-800 mt-2">
            {{ $event->title }}
        </h1>

        <div class="mt-6 space-y-4 text-gray-600">

            <div>
                <h2 class="font-semibold text-gray-800">Description</h2>
                <p class="mt-1 whitespace-pre-line">
                    {{ $event->description }}
                </p>
            </div>

            <div>
                <h2 class="font-semibold text-gray-800">Venue</h2>
                <p class="mt-1">{{ $event->venue }}</p>
            </div>

            <div>
                <h2 class="font-semibold text-gray-800">Start Date and Time</h2>
                <p class="mt-1">
                    {{ $event->start_date->format('F d, Y - h:i A') }}
                </p>
            </div>

            <div>
                <h2 class="font-semibold text-gray-800">End Date and Time</h2>
                <p class="mt-1">
                    {{ $event->end_date->format('F d, Y - h:i A') }}
                </p>
            </div>

        </div>

    </div>
</div>
@endsection
