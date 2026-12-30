
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Feedback Details
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded mb-5">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-lg p-6">

                <div class="mb-5">
                    <p class="text-sm text-gray-500">Submitted by</p>

                    <h3 class="text-lg font-semibold">
                        {{ $feedback->user->name ?? 'Unknown Student' }}
                    </h3>

                    <p class="text-gray-600">
                        {{ $feedback->user->email ?? '' }}
                    </p>
                </div>

                <hr class="my-5">

                <div class="mb-5">
                    <p class="text-sm text-gray-500">Subject</p>

                    <h2 class="text-2xl font-bold">
                        {{ $feedback->subject }}
                    </h2>
                </div>

                <div class="mb-5">
                    <p class="text-sm text-gray-500">Message</p>

                    <p class="mt-2 whitespace-pre-line">
                        {{ $feedback->message }}
                    </p>
                </div>

                <div class="mb-5">
                    <p class="text-sm text-gray-500">Date Submitted</p>

                    <p>
                        {{ $feedback->created_at->format('F d, Y h:i A') }}
                    </p>
                </div>

                <div class="mb-6">
                    <p class="text-sm text-gray-500">Status</p>

                    <span class="font-semibold">
                        {{ ucfirst($feedback->status) }}
                    </span>
                </div>

                @if ($feedback->status === 'pending')
                    <form
                        action="{{ route(auth()->user()->role . '.feedback.review', $feedback) }}"
                        method="POST">

                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700">
                            Mark as Reviewed
                        </button>

                    </form>
                @else
                    <p class="text-green-700 font-semibold">
                        This feedback has already been reviewed.
                    </p>
                @endif

                <div class="mt-6">
                    <a
                        href="{{ route(auth()->user()->role . '.feedback.index') }}"
                        class="text-blue-600 hover:underline">
                        ← Back to Feedback List
                    </a>
                </div>

            </div>
        </div>
    </div>

</x-app-layout>
