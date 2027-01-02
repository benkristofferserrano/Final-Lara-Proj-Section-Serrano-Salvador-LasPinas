<x-app-layout>
    <x-slot name="header">
        <div class="portal-heading-copy">
            <p class="portal-kicker">STUDENT ENGAGEMENT</p>
            <h2 class="font-semibold text-xl leading-tight">Feedback Management</h2>
        </div>
    </x-slot>

    <section class="feedback-page">
        <div class="feedback-page-intro">
            <div>
                <h1>Student Feedback</h1>
                <p>Review suggestions, comments, and concerns submitted by students.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="feedback-alert feedback-alert-success" role="status">
                <span class="feedback-alert-icon" aria-hidden="true">✓</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="feedback-stat-grid" aria-label="Feedback overview">
            <article class="feedback-stat-card">
                <span class="feedback-stat-label">Total submissions</span>
                <strong>{{ number_format($feedbackStats['total']) }}</strong>
                <span class="feedback-stat-note">All student feedback</span>
            </article>
            <article class="feedback-stat-card feedback-stat-pending">
                <span class="feedback-stat-label">Pending review</span>
                <strong>{{ number_format($feedbackStats['pending']) }}</strong>
                <span class="feedback-stat-note">Awaiting administrator review</span>
            </article>
            <article class="feedback-stat-card feedback-stat-reviewed">
                <span class="feedback-stat-label">Reviewed</span>
                <strong>{{ number_format($feedbackStats['reviewed']) }}</strong>
                <span class="feedback-stat-note">Already checked by the team</span>
            </article>
        </div>

        <section class="feedback-panel" aria-labelledby="feedback-list-heading">
            <div class="feedback-panel-heading">
                <div>
                    <h2 id="feedback-list-heading">Feedback submissions</h2>
                    <p>Browse and manage feedback received through the student portal.</p>
                </div>
                <span class="feedback-result-count">{{ $feedbacks->total() }} {{ \Illuminate\Support\Str::plural('submission', $feedbacks->total()) }}</span>
            </div>

            <form class="feedback-toolbar" method="GET" action="{{ route(auth()->user()->role . '.feedback.index') }}">
                <label class="feedback-search" for="feedback-search-input">
                    <span aria-hidden="true">⌕</span>
                    <input id="feedback-search-input" type="search" name="search" value="{{ $search }}" placeholder="Search student, subject, or message..." autocomplete="off">
                </label>
                <label class="feedback-filter-label" for="feedback-status-filter">Status</label>
                <select id="feedback-status-filter" name="status" class="feedback-status-filter">
                    <option value="all" @selected($status === 'all')>All statuses</option>
                    <option value="pending" @selected($status === 'pending')>Pending</option>
                    <option value="reviewed" @selected($status === 'reviewed')>Reviewed</option>
                </select>
                <button class="feedback-filter-button" type="submit">Apply filters</button>
                @if ($search !== '' || $status !== 'all')
                    <a class="feedback-clear-button" href="{{ route(auth()->user()->role . '.feedback.index') }}">Clear</a>
                @endif
            </form>

            <div class="feedback-table-wrap">
                <table class="feedback-table">
                    <thead>
                        <tr>
                            <th scope="col">Date submitted</th>
                            <th scope="col">Student</th>
                            <th scope="col">Feedback subject</th>
                            <th scope="col" class="feedback-messages-heading">Messages</th>
                            <th scope="col" class="feedback-status-heading">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($feedbacks as $feedback)
                            <tr>
                                <td data-label="Date submitted">
                                    <span class="feedback-date">{{ $feedback->created_at->format('M d, Y') }}</span>
                                    <span class="feedback-time">{{ $feedback->created_at->format('h:i A') }}</span>
                                    @if ($feedback->edited_at)
                                        <span class="feedback-edited-note">
                                            Edited {{ $feedback->edited_at->format('M d, Y h:i A') }}
                                        </span>
                                    @endif
                                </td>
                                <td data-label="Student">
                                    <div class="feedback-student-cell">
                                        <span class="feedback-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($feedback->user->name ?? 'U', 0, 1)) }}</span>
                                        <span class="feedback-student-name">{{ $feedback->user->name ?? 'Unknown Student' }}</span>
                                    </div>
                                </td>
                                <td data-label="Feedback subject">
                                    <span class="feedback-subject">{{ $feedback->subject }}</span>
                                </td>
                                <td data-label="Messages" class="feedback-messages-cell">
                                    <a class="feedback-view-link" href="{{ route(auth()->user()->role . '.feedback.show', $feedback) }}" aria-label="View feedback from {{ $feedback->user->name ?? 'student' }}: {{ $feedback->subject }}">
                                        View Details <span aria-hidden="true">→</span>
                                    </a>
                                </td>
                                <td data-label="Status" class="feedback-status-cell">
                                    <span class="feedback-status-badge {{ $feedback->status === 'reviewed' ? 'is-reviewed' : 'is-pending' }}">
                                        <span aria-hidden="true"></span>{{ ucfirst($feedback->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="feedback-empty-cell">
                                    <div class="feedback-empty-state">
                                        @if ($search !== '' || $status !== 'all')
                                            <h3>No matching feedback found</h3>
                                            <p>Try a different search term or change the status filter.</p>
                                            <a href="{{ route(auth()->user()->role . '.feedback.index') }}">Clear filters</a>
                                        @else
                                            <h3>No feedback submissions yet</h3>
                                            <p>Student submissions will appear here when they are received.</p>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($feedbacks->hasPages())
                <div class="feedback-pagination">{{ $feedbacks->links() }}</div>
            @endif
        </section>
    </section>
</x-app-layout>
