<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Event Attendance</h2>
    </x-slot>

    <main class="min-h-screen bg-[#F8F6F0] px-4 py-10">
        <div class="mx-auto max-w-6xl">
            <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-bold uppercase tracking-widest text-orange-600">
                        Staff workspace
                    </p>
                    <h1 class="mt-1 text-3xl font-extrabold">Choose an Event</h1>
                    <p class="mt-2 text-gray-600">
                        Open an event scanner to record student Time In and Time Out.
                    </p>
                </div>

                <a href="{{ route('attendance.events.create') }}"
                   class="rounded-xl bg-orange-600 px-5 py-3 font-semibold text-white hover:bg-orange-700">
                    + Create Event
                </a>
            </div>

            @if(session('success'))
                <div class="mb-5 rounded-xl bg-green-50 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid gap-5 md:grid-cols-2">
                @forelse($events as $event)
                    <article class="rounded-2xl border border-orange-100 bg-white p-6 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <h2 class="text-xl font-bold">{{ $event->title }}</h2>

                            <span class="rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-orange-700">
                                {{ ucfirst($event->status) }}
                            </span>
                        </div>

                        <p class="mt-2 text-sm text-gray-500">
                            {{ $event->start_date->format('M d, Y · h:i A') }}
                            @if($event->venue)
                                · {{ $event->venue }}
                            @endif
                        </p>

                        <p class="mt-4 text-sm text-gray-600">
                            {{ $event->description }}
                        </p>

                        <p class="mt-4 text-sm font-semibold text-gray-700">
                            {{ $event->attendances_count }} attendance records
                        </p>

                        <a href="{{ route('attendance.scanner', $event) }}"
                           class="mt-5 inline-flex rounded-lg bg-[#171717] px-4 py-2.5 text-sm font-semibold text-white">
                            Open QR Scanner
                        </a>
                    </article>
                @empty
                    <div class="rounded-2xl bg-white p-10 text-center text-gray-500 md:col-span-2">
                        No events have been created yet. Create an event to begin recording attendance.
                    </div>
                @endforelse
            </div>
        </div>
    </main>
</x-app-layout>