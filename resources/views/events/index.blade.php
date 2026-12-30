<x-app-layout>
    <x-slot name="header">
        <h2 class="portal-event-heading text-2xl font-bold text-gray-800">
            Events &amp; Activities
        </h2>
    </x-slot>

    <div class="portal-events-page min-h-screen py-8 sm:py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="portal-event-muted text-gray-600">
                    Manage BITS events and activities.
                </p>

                @if(in_array(auth()->user()->role, ['admin', 'staff'], true))
                    <a href="{{ route(auth()->user()->role . '.events.create') }}"
                       class="inline-flex items-center justify-center rounded-lg bg-orange-600 px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2">
                        + Create Event
                    </a>
                @endif
            </div>

            <form class="feedback-toolbar events-toolbar" method="GET" action="{{ route(auth()->user()->role . '.events.index') }}">
                <label class="feedback-search" for="events-search-input">
                    <span aria-hidden="true">⌕</span>
                    <input id="events-search-input" type="search" name="search" value="{{ $search }}" placeholder="Search event title, venue, or description..." autocomplete="off">
                </label>
                <label class="feedback-filter-label" for="events-status-filter">Status</label>
                <select id="events-status-filter" name="status" class="feedback-status-filter">
                    <option value="all" @selected($status === 'all')>All statuses</option>
                    <option value="upcoming" @selected($status === 'upcoming')>Upcoming</option>
                    <option value="ongoing" @selected($status === 'ongoing')>Ongoing</option>
                    <option value="completed" @selected($status === 'completed')>Completed</option>
                </select>
                <button class="feedback-filter-button" type="submit">Apply filters</button>
                @if ($search !== '' || $status !== 'all')
                    <a class="feedback-clear-button" href="{{ route(auth()->user()->role . '.events.index') }}">Clear</a>
                @endif
            </form>

            @if(session('success'))
                <div class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-green-800" role="status">
                    {{ session('success') }}
                </div>
            @endif

            <div class="portal-events-table-wrap overflow-x-auto rounded-xl bg-white shadow-sm">
                <table class="w-full min-w-[760px] border-collapse text-left">
                    <thead class="portal-events-table-head">
                        <tr>
                            <th scope="col" class="p-4 font-semibold">Title</th>
                            <th scope="col" class="p-4 font-semibold">Venue</th>
                            <th scope="col" class="p-4 font-semibold">Start</th>
                            <th scope="col" class="p-4 font-semibold">End</th>
                            <th scope="col" class="p-4 font-semibold">Status</th>
                            <th scope="col" class="p-4 font-semibold">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($events as $event)
                            <tr class="portal-events-table-row">
                                <td class="p-4">{{ $event->title }}</td>
                                <td class="p-4">{{ $event->venue }}</td>
                                <td class="p-4">{{ $event->starts_at->format('M d, Y h:i A') }}</td>
                                <td class="p-4">{{ $event->ends_at?->format('M d, Y h:i A') }}</td>
                                <td class="p-4">{{ ucfirst($event->status) }}</td>
                                <td class="p-4 whitespace-nowrap">
                                    <a href="{{ route(auth()->user()->role . '.events.show', $event) }}"
                                       class="mr-3 font-medium text-blue-600 hover:underline">
                                        View
                                    </a>

                                    @if(in_array(auth()->user()->role, ['admin', 'staff'], true))
                                        <a href="{{ route(auth()->user()->role . '.events.edit', $event) }}"
                                           class="mr-3 font-medium text-orange-600 hover:underline">
                                            Edit
                                        </a>

                                        <form action="{{ route(auth()->user()->role . '.events.destroy', $event) }}"
                                              method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    onclick="return confirm('Delete this event?')"
                                                    class="font-medium text-red-600 hover:underline">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr class="portal-events-table-row">
                                <td colspan="6" class="p-7 text-center text-gray-500">
                                    {{ $search !== '' || $status !== 'all' ? 'No matching events found. Try another search term or status filter.' : 'No events have been created yet.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                @if($events->hasPages())
                    <div class="border-t border-gray-200 p-4">
                        {{ $events->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
