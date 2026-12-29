
@extends('layouts.public')

@section('title', 'Events & Activities')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">

    <div class="mb-10">
        <h1 class="text-3xl font-bold text-orange-700">
            Events & Activities
        </h1>
        <p class="text-gray-600 mt-2">
            Discover the latest activities and events of BITS.
        </p>
    </div>

    {{-- Upcoming Events --}}
    <section class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-5">
            Upcoming Events
        </h2>

        @forelse($upcomingEvents as $event)
            <div class="bg-white rounded-xl shadow-sm p-6 mb-4 border border-orange-100">
                <h3 class="text-xl font-semibold text-orange-700">
                    {{ $event->title }}
                </h3>

                <p class="text-gray-600 mt-2">
                    {{ $event->description }}
                </p>

                <div class="mt-4 text-sm text-gray-500">
                    <p>Venue: {{ $event->venue }}</p>
                    <p>
                        Starts: {{ $event->start_date->format('M d, Y h:i A') }}
                    </p>
                    <p>
                        Ends: {{ $event->end_date->format('M d, Y h:i A') }}
                    </p>
                </div>

                <a href="{{ route('student.events.show', $event) }}"
                   class="inline-block mt-4 text-orange-700 font-semibold hover:underline">
                    View Details →
                </a>
            </div>
        @empty
            <p class="bg-white rounded-xl p-6 text-gray-500">
                No upcoming events at the moment.
            </p>
        @endforelse
    </section>

    {{-- Past Events --}}
    <section>
        <h2 class="text-2xl font-bold text-gray-800 mb-5">
            Past Events
        </h2>

        @forelse($pastEvents as $event)
            <div class="bg-white rounded-xl shadow-sm p-6 mb-4 border border-gray-100">
                <h3 class="text-xl font-semibold text-gray-800">
                    {{ $event->title }}
                </h3>

                <p class="text-gray-600 mt-2">
                    {{ $event->description }}
                </p>

                <div class="mt-4 text-sm text-gray-500">
                    <p>Venue: {{ $event->venue }}</p>
                    <p>
                        Date: {{ $event->start_date->format('M d, Y h:i A') }}
                    </p>
                </div>

                <a href="{{ route('student.events.show', $event) }}"
                   class="inline-block mt-4 text-orange-700 font-semibold hover:underline">
                    View Details →
                </a>
            </div>
        @empty
            <p class="bg-white rounded-xl p-6 text-gray-500">
                No past events to display.
            </p>
        @endforelse
    </section>

</div>
@endsection
