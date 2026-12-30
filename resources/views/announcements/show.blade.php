<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">
            Announcement Details
        </h2>
    </x-slot>

    <div class="min-h-screen bg-orange-50 py-10">
        <div class="max-w-4xl mx-auto px-6">
            <div class="bg-white p-8 rounded-xl shadow-sm">

                <div class="flex justify-between items-start mb-6">
                    <div>
                        <span class="text-sm text-orange-600 font-semibold">
                            {{ $announcement->category ?? 'General' }}
                        </span>

                        <h1 class="text-3xl font-bold text-gray-800 mt-2">
                            {{ $announcement->title }}
                        </h1>

                        <p class="text-sm text-gray-500 mt-2">
                            Created {{ $announcement->created_at->format('F d, Y') }}
                        </p>
                    </div>

                    <span class="px-3 py-1 rounded-full text-sm bg-orange-100 text-orange-700">
                        {{ ucfirst($announcement->status) }}
                    </span>
                </div>

                <div class="border-t pt-6 text-gray-700 leading-relaxed whitespace-pre-line">
                    {{ $announcement->content }}
                </div>

                <div class="mt-8 flex gap-3">
                    <a href="{{ route((auth()->user()->role === 'staff' ? 'staff' : 'admin') . '.announcements.edit', $announcement) }}"
                       class="bg-orange-600 text-white px-5 py-2 rounded-lg">
                        Edit
                    </a>

                    <a href="{{ route((auth()->user()->role === 'staff' ? 'staff' : 'admin') . '.announcements.index') }}"
                       class="bg-gray-200 text-gray-700 px-5 py-2 rounded-lg">
                        Back
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
