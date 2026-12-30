@extends('layouts.public')

@section('title', 'Events & Activities')

@section('content')
<div class="portal-student-events mx-auto max-w-7xl px-6 py-10">
    <div class="mb-8">
        <h1 class="portal-student-events-title text-3xl font-bold">Events &amp; Activities</h1>
        <p class="mt-2" style="color: var(--portal-muted);">Discover the latest activities and events of BITS.</p>
    </div>

    <section class="portal-student-events-panel" aria-label="BITS events and activities">
        <div class="portal-student-events-table-wrap">
            <table class="portal-student-events-table">
                <thead>
                    <tr>
                        <th scope="col">Title</th>
                        <th scope="col">Venue</th>
                        <th scope="col">Start</th>
                        <th scope="col">End</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                        <tr>
                            <td class="portal-student-events-name">{{ $event->title }}</td>
                            <td>{{ $event->venue ?: '—' }}</td>
                            <td>{{ $event->starts_at?->format('M d, Y · h:i A') ?? '—' }}</td>
                            <td>{{ $event->ends_at?->format('M d, Y · h:i A') ?? '—' }}</td>
                            <td>
                                <span class="portal-student-event-status is-{{ $event->status }}">
                                    {{ ucfirst($event->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="portal-student-events-empty">No events have been published yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<style>
    .portal-student-events { color: var(--portal-text); }
    .portal-student-events-title { color: var(--portal-text); }
    .portal-student-events-panel { overflow: hidden; border: 1px solid var(--portal-line); border-radius: 14px; background: var(--portal-surface); box-shadow: var(--portal-shadow); }
    .portal-student-events-table-wrap { width: 100%; overflow-x: auto; }
    .portal-student-events-table { width: 100%; min-width: 680px; border-collapse: collapse; color: var(--portal-text); font-size: 13px; text-align: left; }
    .portal-student-events-table th { border: 1px solid var(--portal-line); background: var(--portal-surface-2); padding: 14px 16px; color: var(--portal-text); font-size: 12px; font-weight: 750; text-align: center; }
    .portal-student-events-table td { border: 1px solid var(--portal-line); padding: 15px 16px; color: var(--portal-text); vertical-align: middle; }
    .portal-student-events-table .portal-student-events-name { font-weight: 750; }
    .portal-student-events-empty { padding: 28px 16px !important; color: var(--portal-muted) !important; text-align: center; }
    .portal-student-event-status { display: inline-flex; align-items: center; border-radius: 999px; padding: 5px 10px; background: var(--portal-surface-2); color: var(--portal-text); font-size: 11px; font-weight: 750; white-space: nowrap; }
    .portal-student-event-status.is-upcoming { background: #fff1df; color: #a85c12; }
    .portal-student-event-status.is-ongoing { background: #e7f6ee; color: #187447; }
    .portal-student-event-status.is-completed { background: var(--portal-surface-2); color: var(--portal-muted); }
    html[data-theme="dark"] .portal-student-event-status.is-upcoming { background: #3b2b1d; color: #ffc184; }
    html[data-theme="dark"] .portal-student-event-status.is-ongoing { background: #1d3529; color: #8cdbad; }
</style>
@endsection
