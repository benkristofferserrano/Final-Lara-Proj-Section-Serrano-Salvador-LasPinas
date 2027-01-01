@extends('layouts.public')

@section('content')
<div class="student-feedback-page">

    <a href="{{ route('student.feedback.index') }}" class="feedback-back-link">
        ← Back to my feedback
    </a>

    <div class="student-feedback-form-card">

        <h1>Edit Feedback</h1>
        <p>Update the subject or message of your submitted feedback.</p>

        @if ($errors->any())
            <div class="feedback-alert" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('student.feedback.update', $feedback) }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="student-feedback-field">
                <label for="subject">Subject</label>
                <input
                    id="subject"
                    type="text"
                    name="subject"
                    maxlength="255"
                    required
                    value="{{ old('subject', $feedback->subject) }}"
                >
                @error('subject')
                    <p class="feedback-form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="student-feedback-field">
                <label for="message">Message</label>
                <textarea
                    id="message"
                    name="message"
                    rows="7"
                    maxlength="5000"
                    required
                >{{ old('message', $feedback->message) }}</textarea>
                @error('message')
                    <p class="feedback-form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="student-feedback-form-actions">
                <button type="submit" class="student-feedback-primary">
                    Save Changes
                </button>

                <a href="{{ route('student.feedback.index') }}" class="student-feedback-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>

</div>
@endsection