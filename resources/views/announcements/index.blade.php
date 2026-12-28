<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">
            Announcements
        </h2>
    </x-slot>

    <div class="min-h-screen bg-orange-50 py-10">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center mb-6">
                <p class="text-gray-600">Manage organization announcements.</p>

                <a href="{{ route('admin.announcements.create') }}"
                   class="bg-orange-600 text-white px-5 py-2 rounded-lg hover:bg-orange-700">
                    + Create Announcement
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-orange-100">
                        <tr>
                            <th class="p-4">Title</th>
                            <th class="p-4">Category</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Date</th>
                            <th class="p-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($announcements as $announcement)
                            <tr class="border-t">
                                <td class="p-4">{{ $announcement->title }}</td>
                                <td class="p-4">{{ $announcement->category ?? 'General' }}</td>
                                <td class="p-4">{{ ucfirst($announcement->status) }}</td>
                                <td class="p-4">{{ $announcement->created_at->format('M d, Y') }}</td>
                                <td class="p-4">
                                    <a href="{{ route('admin.announcements.show', $announcement) }}"
                                       class="text-blue-600 mr-3">View</a>

                                    <a href="{{ route('admin.announcements.edit', $announcement) }}"
                                       class="text-orange-600 mr-3">Edit</a>

                                    <form action="{{ route('admin.announcements.destroy', $announcement) }}"
                                          method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('Delete this announcement?')"
                                                class="text-red-600">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-500">
                                    No announcements have been created yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="p-4">
                    {{ $announcements->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
