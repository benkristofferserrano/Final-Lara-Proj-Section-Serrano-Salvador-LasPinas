
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">
            Create Announcement
        </h2>
    </x-slot>

    <div class="min-h-screen bg-orange-50 py-10">
        <div class="max-w-4xl mx-auto px-6">

            <div class="bg-white p-8 rounded-xl shadow-sm">
                <form action="{{ route((auth()->user()->role === 'staff' ? 'staff' : 'admin') . '.announcements.store') }}" method="POST">
                    @csrf

                    <div class="mb-5">
                        <label class="block font-semibold mb-2">Announcement Title</label>
                        <input type="text" name="title"
                            value="{{ old('title') }}"
                            class="w-full border-gray-300 rounded-lg"
                            placeholder="Enter announcement title" required>
                        @error('title')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label class="block font-semibold mb-2">Category</label>
                        <select name="category" class="w-full border-gray-300 rounded-lg">
                            <option value="">Select Category</option>
                            <option value="General">General</option>
                            <option value="Academic">Academic</option>
                            <option value="Events">Events</option>
                            <option value="Organization">Organization</option>
                        </select>
                    </div>

                    <div class="mb-5">
                        <label class="block font-semibold mb-2">Content</label>
                        <textarea name="content" rows="7"
                            class="w-full border-gray-300 rounded-lg"
                            placeholder="Write your announcement here..."
                            required>{{ old('content') }}</textarea>
                        @error('content')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block font-semibold mb-2">Status</label>
                        <select name="status" class="w-full border-gray-300 rounded-lg" required>
                            <option value="draft">Save as Draft</option>
                            <option value="published">Publish Announcement</option>
                        </select>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                            class="bg-orange-600 text-white px-6 py-2 rounded-lg hover:bg-orange-700">
                            Save Announcement
                        </button>

                        <a href="{{ route((auth()->user()->role === 'staff' ? 'staff' : 'admin') . '.announcements.index') }}"
                            class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
