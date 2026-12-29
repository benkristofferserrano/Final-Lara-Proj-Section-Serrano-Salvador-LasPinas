
@extends('layouts.public')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">

    <h1 class="text-3xl font-bold mb-2">My Feedback</h1>

    <p class="text-gray-600 mb-6">
        Here you can see the feedback you have submitted.
    </p>

    <a href="{{ route('student.feedback.create') }}"
       class="inline-block bg-blue-600 text-white px-5 py-2 rounded mb-6">
        Submit Feedback
    </a>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @forelse ($feedbacks as $feedback)
        <div class="border rounded-lg p-5 mb-4">

            <div class="flex justify-between items-center gap-3">
                <h2 class="text-xl font-bold">
                    {{ $feedback->subject }}
                </h2>

                <span class="text-sm font-semibold">
                    {{ ucfirst($feedback->status) }}
                </span>
            </div>

            <p class="mt-3 whitespace-pre-line">
                {{ $feedback->message }}
            </p>

            <p class="text-sm text-gray-500 mt-4">
                Submitted: {{ $feedback->created_at->format('F d, Y h:i A') }}
            </p>

        </div>
    @empty
        <p class="text-gray-600 border rounded p-5">
            You have not submitted any feedback yet.
        </p>
    @endforelse

    <div class="mt-5">
        {{ $feedbacks->links() }}
    </div>

</div>
@endsection
