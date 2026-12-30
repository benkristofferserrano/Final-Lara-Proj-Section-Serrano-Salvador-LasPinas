
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">
            Edit Event
        </h2>
    </x-slot>

    <div class="min-h-screen bg-orange-50 py-10">
        <div class="max-w-3xl mx-auto px-6">

            <div class="bg-white rounded-xl shadow-sm p-8">

                <form action="{{ route(auth()->user()->role . '.events.update', $event) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label for="title" class="block text-gray-700 font-semibold mb-2">
                            Event Title
                        </label>

                        <input type="text"
                               name="title"
                               id="title"
                               value="{{ old('title', $event->title) }}"
                               required
                               class="w-full border-gray-300 rounded-lg">

                        @error('title')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="description" class="block text-gray-700 font-semibold mb-2">
                            Description
                        </label>

                        <textarea name="description"
                                  id="description"
                                  rows="5"
                                  required
                                  class="w-full border-gray-300 rounded-lg">{{ old('description', $event->description) }}</textarea>

                        @error('description')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="venue" class="block text-gray-700 font-semibold mb-2">
                            Venue
                        </label>

                        <input type="text"
                               name="venue"
                               id="venue"
                               value="{{ old('venue', $event->venue) }}"
                               required
                               class="w-full border-gray-300 rounded-lg">

                        @error('venue')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                        <div>
                            <label for="starts_at" class="block text-gray-700 font-semibold mb-2">
                                Start Date and Time
                            </label>

                            <input type="datetime-local"
                                   name="starts_at"
                                   id="starts_at"
                                   value="{{ old('starts_at', $event->starts_at->format('Y-m-d\TH:i')) }}"
                                   required
                                   class="w-full border-gray-300 rounded-lg">

                            @error('starts_at')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="ends_at" class="block text-gray-700 font-semibold mb-2">
                                End Date and Time
                            </label>

                            <input type="datetime-local"
                                   name="ends_at"
                                   id="ends_at"
                                   value="{{ old('ends_at', $event->ends_at?->format('Y-m-d\TH:i')) }}"
                                   required
                                   class="w-full border-gray-300 rounded-lg">

                            @error('ends_at')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-6">
                        <label for="status" class="block text-gray-700 font-semibold mb-2">
                            Status
                        </label>

                        <select name="status"
                                id="status"
                                required
                                class="w-full border-gray-300 rounded-lg">
                            <option value="upcoming" {{ old('status', $event->status) === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                            <option value="ongoing" {{ old('status', $event->status) === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                            <option value="completed" {{ old('status', $event->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>

                        @error('status')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route(auth()->user()->role . '.events.index') }}"
                           class="px-5 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100">
                            Cancel
                        </a>

                        <button type="submit"
                                class="bg-orange-600 text-white px-5 py-2 rounded-lg hover:bg-orange-700">
                            Update Event
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
