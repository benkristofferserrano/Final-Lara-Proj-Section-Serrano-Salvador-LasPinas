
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
                            <label for="start_date" class="block text-gray-700 font-semibold mb-2">
                                Start Date and Time
                            </label>

                            <input type="datetime-local"
                                   name="start_date"
                                   id="start_date"
                                   value="{{ old('start_date', $event->start_date->format('Y-m-d\TH:i')) }}"
                                   required
                                   class="w-full border-gray-300 rounded-lg">

                            @error('start_date')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="end_date" class="block text-gray-700 font-semibold mb-2">
                                End Date and Time
                            </label>

                            <input type="datetime-local"
                                   name="end_date"
                                   id="end_date"
                                   value="{{ old('end_date', $event->end_date->format('Y-m-d\TH:i')) }}"
                                   required
                                   class="w-full border-gray-300 rounded-lg">

                            @error('end_date')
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

                            <option value="draft" {{ old('status', $event->status) === 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>

                            <option value="published" {{ old('status', $event->status) === 'published' ? 'selected' : '' }}>
                                Published
                            </option>

                            <option value="cancelled" {{ old('status', $event->status) === 'cancelled' ? 'selected' : '' }}>
                                Cancelled
                            </option>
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
