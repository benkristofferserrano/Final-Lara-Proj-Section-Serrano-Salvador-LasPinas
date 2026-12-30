<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">
            Edit Announcement
        </h2>
    </x-slot>

    <div class="min-h-screen bg-orange-50 py-10">
        <div class="max-w-4xl mx-auto px-6">
            <div class="bg-white p-8 rounded-xl shadow-sm">

                <form action="{{ route((auth()->user()->role === 'staff' ? 'staff' : 'admin') . '.announcements.update', $announcement) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label class="block font-semibold mb-2">Announcement Title</label>
                        <input type="text" name="title"
                            value="{{ old('title', $announcement->title) }}"
                            class="w-full border-gray-300 rounded-lg" required>
                        @error('title')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label class="block font-semibold mb-2">Category</label>
                        <select name="category" class="w-full border-gray-300 rounded-lg">
                            @foreach(['General', 'Academic', 'Events', 'Organization'] as $category)
                                <option value="{{ $category }}"
                                    {{ old('category', $announcement->category) === $category ? 'selected' : '' }}>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-5">
                        <label class="block font-semibold mb-2">Content</label>
                        <textarea name="content" rows="7"
                            class="w-full border-gray-300 rounded-lg" required>{{ old('content', $announcement->content) }}</textarea>
                        @error('content')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block font-semibold mb-2">Status</label>
                        <select name="status" class="w-full border-gray-300 rounded-lg" required>
                            <option value="draft" {{ old('status', $announcement->status) === 'draft' ? 'selected' : '' }}>
                                Save as Draft
                            </option>
                            <option value="published" {{ old('status', $announcement->status) === 'published' ? 'selected' : '' }}>
                                Publish Announcement
                            </option>
                        </select>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                            class="bg-orange-600 text-white px-6 py-2 rounded-lg hover:bg-orange-700">
                            Update Announcement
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
