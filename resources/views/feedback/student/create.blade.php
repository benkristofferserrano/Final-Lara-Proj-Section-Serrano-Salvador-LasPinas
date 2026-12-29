
@extends('layouts.public')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">

    <h1 class="text-3xl font-bold mb-2">Submit Feedback</h1>

    <p class="text-gray-600 mb-6">
        Share your suggestions, concerns, or comments with the BITS team.
        Your feedback will only be visible to you and authorized Admin/Staff.
    </p>

    <form action="{{ route('student.feedback.store') }}"
          method="POST"
          class="bg-white border rounded-lg p-6">

        @csrf

        <div class="mb-5">
            <label for="subject" class="block font-semibold mb-2">
                Subject
            </label>

            <input
                type="text"
                name="subject"
                id="subject"
                value="{{ old('subject') }}"
                maxlength="255"
                required
                class="w-full border rounded px-3 py-2"
                placeholder="Enter feedback subject"
            >

            @error('subject')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5">
            <label for="message" class="block font-semibold mb-2">
                Message
            </label>

            <textarea
                name="message"
                id="message"
                rows="6"
                maxlength="5000"
                required
                class="w-full border rounded px-3 py-2"
                placeholder="Write your feedback here..."
            >{{ old('message') }}</textarea>

            @error('message')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-3">
            <button
                type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                Submit Feedback
            </button>

            <a href="{{ route('student.feedback.index') }}"
               class="border px-5 py-2 rounded hover:bg-gray-100">
                Cancel
            </a>
        </div>

    </form>
</div>
@endsection
