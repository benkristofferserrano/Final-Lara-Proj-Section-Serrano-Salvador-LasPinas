@extends('layouts.public')

@section('content')
<div class="student-feedback-page">

    <div class="student-feedback-heading">
        <div>
            <h1>My Feedback</h1>
            <p>View your submissions and responses from the BITS team.</p>
        </div>

        <a href="{{ route('student.feedback.create') }}" class="student-feedback-primary">
            Submit Feedback
        </a>
    </div>

    @if (session('success'))
        <div class="feedback-alert feedback-alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    @forelse ($feedbacks as $feedback)
        <article class="student-feedback-card">

            <div class="student-feedback-card-heading">
                <h2>{{ $feedback->subject }}</h2>

                <span class="feedback-status-badge {{ $feedback->status === 'reviewed' ? 'is-reviewed' : 'is-pending' }}">
                    <span aria-hidden="true"></span>{{ ucfirst($feedback->status) }}
                </span>
            </div>

            <div class="student-feedback-message">
                {{ $feedback->message }}
            </div>

            <div class="student-feedback-meta">
                Submitted: {{ $feedback->created_at->format('F d, Y h:i A') }}

                @if ($feedback->edited_at)
                    <span class="feedback-edited-note">
                        Edited: {{ $feedback->edited_at->format('F d, Y h:i A') }}
                    </span>
                @endif
            </div>

            @if ($feedback->reply)
                <section class="student-feedback-reply">
                    <h3>Response from BITS</h3>

                    <p>{{ $feedback->reply }}</p>

                    <span>
                        {{ $feedback->repliedBy->name ?? 'BITS Staff' }}
                        @if ($feedback->replied_at)
                            · {{ $feedback->replied_at->format('F d, Y h:i A') }}
                        @endif
                    </span>
                </section>
            @else
                <p class="student-feedback-awaiting">
                    Awaiting response from the BITS team.
                </p>
            @endif

            <div class="student-feedback-actions">
                <a href="{{ route('student.feedback.edit', $feedback) }}" class="student-feedback-secondary">
                    Edit Feedback
                </a>
            </div>

        </article>
    @empty
        <div class="student-feedback-empty">
            <h2>No feedback submissions yet</h2>
            <p>Your submitted feedback will appear here.</p>
        </div>
    @endforelse

    <div class="student-feedback-pagination">
        {{ $feedbacks->links() }}
    </div>

</div>
@endsection