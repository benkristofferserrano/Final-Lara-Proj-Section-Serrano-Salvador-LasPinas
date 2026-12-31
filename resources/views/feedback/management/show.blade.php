<x-app-layout>
    <x-slot name="header">
        <div class="portal-heading-copy">
            <p class="portal-kicker">STUDENT ENGAGEMENT</p>
            <h2 class="font-semibold text-xl leading-tight">Feedback Details</h2>
        </div>
    </x-slot>

    <section class="feedback-page feedback-detail-page">
        @if (session('success'))
            <div class="feedback-alert feedback-alert-success" role="status">
                <span class="feedback-alert-icon" aria-hidden="true">✓</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="feedback-alert" role="alert">
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <a class="feedback-back-link" href="{{ route(auth()->user()->role . '.feedback.index') }}">← Back to feedback submissions</a>

        <article class="feedback-detail-card">
            <div class="feedback-detail-topline">
                <div>
                    <p class="portal-kicker">SUBMISSION DETAILS</p>
                    <h1>{{ $feedback->subject }}</h1>
                    <p class="feedback-detail-subtitle">
                        Submitted {{ $feedback->created_at->format('F d, Y \a\t h:i A') }}
                    </p>

                    @if ($feedback->edited_at)
                        <p class="feedback-edited-note">
                            Edited {{ $feedback->edited_at->format('F d, Y \a\t h:i A') }}
                        </p>
                    @endif
                </div>

                <span class="feedback-status-badge {{ $feedback->status === 'reviewed' ? 'is-reviewed' : 'is-pending' }}">
                    <span aria-hidden="true"></span>{{ ucfirst($feedback->status) }}
                </span>
            </div>

            <div class="feedback-detail-divider"></div>

            <section class="feedback-submitter-block" aria-labelledby="feedback-submitter-heading">
                <div class="feedback-avatar feedback-avatar-large" aria-hidden="true">
                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($feedback->user->name ?? 'U', 0, 1)) }}
                </div>
                <div>
                    <h2 id="feedback-submitter-heading">{{ $feedback->user->name ?? 'Unknown Student' }}</h2>
                    <p>{{ $feedback->user->email ?? 'No email address available' }}</p>
                    <span>Student submitter</span>
                </div>
            </section>

            <section class="feedback-message-block" aria-labelledby="feedback-message-heading">
                <h2 id="feedback-message-heading">Feedback message</h2>
                <p>{{ $feedback->message }}</p>
            </section>

            @if ($feedback->reply)
                <section class="feedback-reply-display" aria-labelledby="feedback-reply-heading">
                    <h2 id="feedback-reply-heading">Response to student</h2>
                    <p>{{ $feedback->reply }}</p>
                    <div class="feedback-reply-meta">
                        Replied by {{ $feedback->repliedBy->name ?? 'BITS Staff' }}
                        @if ($feedback->replied_at)
                            · {{ $feedback->replied_at->format('F d, Y \a\t h:i A') }}
                        @endif
                    </div>
                </section>
            @endif

            <section class="feedback-reply-editor" aria-labelledby="feedback-reply-form-heading">
                <h2 id="feedback-reply-form-heading">
                    {{ $feedback->reply ? 'Update your reply' : 'Reply to student' }}
                </h2>
                <p>Send a response that the student can view in their feedback page.</p>

                <form action="{{ route(auth()->user()->role . '.feedback.reply', $feedback) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <label for="feedback-reply" class="feedback-form-label">Your response</label>
                    <textarea
                        id="feedback-reply"
                        name="reply"
                        rows="5"
                        maxlength="5000"
                        required
                        placeholder="Write your response to the student..."
                    >{{ old('reply', $feedback->reply) }}</textarea>

                    @error('reply')
                        <p class="feedback-form-error">{{ $message }}</p>
                    @enderror

                    <button type="submit" class="feedback-mark-reviewed">
                        {{ $feedback->reply ? 'Update reply' : 'Send reply' }}
                    </button>
                </form>
            </section>

            <div class="feedback-detail-actions">
                @if ($feedback->status === 'pending')
                    <form action="{{ route(auth()->user()->role . '.feedback.review', $feedback) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="feedback-mark-reviewed">Mark as reviewed</button>
                    </form>
                @else
                    <p class="feedback-reviewed-note">
                        <span aria-hidden="true">✓</span> This submission has been reviewed.
                    </p>
                @endif

                <a class="feedback-secondary-button" href="{{ route(auth()->user()->role . '.feedback.index') }}">Return to list</a>
            </div>
        </article>
    </section>
</x-app-layout>