
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">
            Events & Activities
        </h2>
    </x-slot>

    <div class="min-h-screen bg-orange-50 py-10">
        <div class="max-w-7xl mx-auto px-6">

            <div class="flex justify-between items-center mb-6">
                <p class="text-gray-600">
                    Manage BITS events and activities.
                </p>

                <a href="{{ route(auth()->user()->role . '.events.create') }}"
                   class="bg-orange-600 text-white px-5 py-2 rounded-lg hover:bg-orange-700">
                    + Create Event
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-orange-100">
                        <tr>
                            <th class="p-4">Title</th>
                            <th class="p-4">Venue</th>
                            <th class="p-4">Start</th>
                            <th class="p-4">End</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($events as $event)
                            <tr class="border-t">
                                <td class="p-4">{{ $event->title }}</td>
                                <td class="p-4">{{ $event->venue }}</td>
                                <td class="p-4">
                                    {{ $event->start_date->format('M d, Y h:i A') }}
                                </td>
                                <td class="p-4">
                                    {{ $event->end_date->format('M d, Y h:i A') }}
                                </td>
                                <td class="p-4">
                                    {{ ucfirst($event->status) }}
                                </td>

                                <td class="p-4 whitespace-nowrap">
                                    <a href="{{ route(auth()->user()->role . '.events.show', $event) }}"
                                       class="text-blue-600 mr-3">
                                        View
                                    </a>

                                    <a href="{{ route(auth()->user()->role . '.events.edit', $event) }}"
                                       class="text-orange-600 mr-3">
                                        Edit
                                    </a>

                                    <form action="{{ route(auth()->user()->role . '.events.destroy', $event) }}"
                                          method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('Delete this event?')"
                                                class="text-red-600">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6"
                                    class="p-6 text-center text-gray-500">
                                    No events have been created yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="p-4">
                    {{ $events->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
