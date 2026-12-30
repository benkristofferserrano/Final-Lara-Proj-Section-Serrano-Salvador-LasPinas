
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">
            Event Details
        </h2>
    </x-slot>

    <div class="min-h-screen bg-orange-50 py-10">
        <div class="max-w-3xl mx-auto px-6">

            <div class="bg-white rounded-xl shadow-sm p-8">

                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="mb-6">
                    <p class="text-sm text-gray-500 mb-1">Event Title</p>
                    <h3 class="text-2xl font-bold text-gray-800">
                        {{ $event->title }}
                    </h3>
                </div>

                <div class="mb-6">
                    <p class="text-sm text-gray-500 mb-1">Description</p>
                    <p class="text-gray-700 whitespace-pre-line">
                        {{ $event->description }}
                    </p>
                </div>

                <div class="mb-6">
                    <p class="text-sm text-gray-500 mb-1">Venue</p>
                    <p class="text-gray-800">{{ $event->venue }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Start Date and Time</p>
                        <p class="text-gray-800">
                            {{ $event->starts_at->format('F d, Y - h:i A') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">End Date and Time</p>
                        <p class="text-gray-800">
                            {{ $event->ends_at?->format('F d, Y - h:i A') }}
                        </p>
                    </div>
                </div>

                <div class="mb-8">
                    <p class="text-sm text-gray-500 mb-1">Status</p>
                    <span class="inline-block px-3 py-1 rounded-full text-sm
                        {{ $event->status === 'upcoming' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $event->status === 'ongoing' ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $event->status === 'completed' ? 'bg-red-100 text-red-700' : '' }}">
                        {{ ucfirst($event->status) }}
                    </span>
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route(auth()->user()->role . '.events.index') }}"
                       class="px-5 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100">
                        Back
                    </a>

                    <a href="{{ route(auth()->user()->role . '.events.edit', $event) }}"
                       class="bg-orange-600 text-white px-5 py-2 rounded-lg hover:bg-orange-700">
                        Edit Event
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
