
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Student Feedback
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded mb-5">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-lg p-6">

                <h3 class="text-lg font-semibold mb-4">
                    Feedback Submissions
                </h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse">

                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-3 text-left">Student</th>
                                <th class="border p-3 text-left">Subject</th>
                                <th class="border p-3 text-left">Date Submitted</th>
                                <th class="border p-3 text-left">Status</th>
                                <th class="border p-3 text-left">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($feedbacks as $feedback)
                                <tr>
                                    <td class="border p-3">
                                        {{ $feedback->user->name ?? 'Unknown Student' }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $feedback->subject }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $feedback->created_at->format('M d, Y') }}
                                    </td>

                                    <td class="border p-3">
                                        {{ ucfirst($feedback->status) }}
                                    </td>

                                    <td class="border p-3">
                                        <a
                                            href="{{ route(auth()->user()->role . '.feedback.show', $feedback) }}"
                                            class="text-blue-600 hover:underline">
                                            View
                                        </a>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="5" class="border p-5 text-center text-gray-500">
                                        No feedback submissions yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="mt-5">
                    {{ $feedbacks->links() }}
                </div>

            </div>
        </div>
    </div>

</x-app-layout>
