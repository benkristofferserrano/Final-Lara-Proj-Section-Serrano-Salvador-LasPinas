<x-app-layout>
    <main class="student-record-page min-h-screen px-4 py-8 sm:px-6">
        <div class="mx-auto max-w-6xl">
            <section class="student-record-profile">
                <div class="student-record-avatar" aria-hidden="true">♙</div>
                <div class="student-record-identity">
                    <div class="student-record-badges">
                        <span class="student-record-id">▣ {{ $student->student_number }}</span>
                        <span class="student-record-verified"><span aria-hidden="true">●</span> Record Matched</span>
                    </div>
                    <h1>{{ $student->name }}</h1>
                    <p><span class="student-record-program-dot"></span> CCIS Student Record <span class="student-record-separator">•</span> Registered Student</p>
                </div>
                <a href="{{ route('student-hub.index') }}" class="student-record-search"><span aria-hidden="true">←</span> Search Another ID</a>
            </section>

            <nav class="student-record-tabs" aria-label="Student record sections">
                <a class="is-active" href="#overview">▦ <span>Overview</span></a>
                <a href="#clearances">♧ <span>Clearances</span></a>
                <a href="#attendance-list">◷ <span>Attendance ({{ $totalEvents }})</span></a>
                <a href="#payments">▤ <span>Payments</span></a>
                <a href="#borrows">♧ <span>Borrows</span></a>
            </nav>

            <section id="overview" class="student-record-section">
                <div class="student-record-stats">
                    <article class="student-record-stat"><div class="student-record-stat-top"><span>CLEARANCES</span><b>♧</b></div><strong class="student-record-na">Not connected</strong><small>Clearance records are not yet available.</small></article>
                    <article class="student-record-stat"><div class="student-record-stat-top"><span>ATTENDANCE</span><b>◷</b></div><strong>{{ $totalEvents }}</strong><small>{{ $completedEvents }} completed attendance record(s)</small></article>
                    <article class="student-record-stat"><div class="student-record-stat-top"><span>PAYMENTS</span><b>▤</b></div><strong class="student-record-na">Not connected</strong><small>Payment records are not yet available.</small></article>
                    <article class="student-record-stat"><div class="student-record-stat-top"><span>BORROWS</span><b>♧</b></div><strong class="student-record-na">Not connected</strong><small>Equipment borrow records are not yet available.</small></article>
                </div>

                <div class="student-record-overview-grid">
                    <section class="student-record-panel" id="clearances">
                        <div class="student-record-panel-heading"><div><h2>Clearance Requirements</h2><p>Student clearance status</p></div><span class="student-record-panel-link">Unavailable</span></div>
                        <div class="student-record-empty"><span aria-hidden="true">♧</span><div><strong>Clearance data is not connected yet</strong><p>The current portal database does not contain clearance records.</p></div></div>
                    </section>
                    <section class="student-record-panel" id="attendance">
                        <div class="student-record-panel-heading"><div><h2>Recent Attendances</h2><p>Event participation recorded by BITS staff</p></div><span class="student-record-panel-link">{{ $totalEvents }} record(s)</span></div>
                        @forelse($attendances->take(3) as $attendance)
                            <article class="student-record-attendance-item">
                                <div class="student-record-event-icon" aria-hidden="true">▣</div>
                                <div class="student-record-event-copy"><strong>{{ $attendance->event?->title ?? 'Event record' }}</strong><small>{{ $attendance->event?->starts_at?->format('M d, Y') ?? 'Date unavailable' }}@if($attendance->event?->venue) · {{ $attendance->event->venue }}@endif</small></div>
                                @if($attendance->time_out)<span class="student-record-status is-complete">Completed</span>@elseif($attendance->time_in)<span class="student-record-status is-pending">Time In</span>@else<span class="student-record-status">Pending</span>@endif
                            </article>
                        @empty
                            <div class="student-record-empty"><span aria-hidden="true">◷</span><div><strong>No attendance records yet</strong><p>Event attendance will appear here after the student ID is scanned by authorized staff.</p></div></div>
                        @endforelse
                        <a class="student-record-view-all" href="#attendance-list">View attendance history →</a>
                    </section>
                </div>
            </section>

            <section id="payments" class="student-record-panel student-record-detail-panel">
                <div class="student-record-panel-heading"><div><h2>Payment Transactions</h2><p>Receipts and transaction history</p></div><span class="student-record-panel-link">Unavailable</span></div>
                <div class="student-record-empty"><span aria-hidden="true">▤</span><div><strong>Payment data is not connected yet</strong><p>The current portal database does not contain payment or receipt records.</p></div></div>
            </section>

            <section id="borrows" class="student-record-panel student-record-detail-panel">
                <div class="student-record-panel-heading"><div><h2>Equipment Borrows</h2><p>Borrowed equipment and return status</p></div><span class="student-record-panel-link">Unavailable</span></div>
                <div class="student-record-empty"><span aria-hidden="true">♧</span><div><strong>Borrow data is not connected yet</strong><p>The current portal database does not contain equipment borrowing records.</p></div></div>
            </section>

            <section id="attendance-list" class="student-record-panel student-record-detail-panel">
                <div class="student-record-panel-heading"><div><h2>Attendance History</h2><p>All event attendance entries for this student</p></div><span class="student-record-panel-link">{{ $totalEvents }} record(s)</span></div>
                <div class="student-record-table-wrap">
                    <table class="student-record-table">
                        <thead><tr><th>Event</th><th>Date</th><th>Time In</th><th>Time Out</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($attendances as $attendance)
                                <tr>
                                    <td>{{ $attendance->event?->title ?? 'Event record' }}</td>
                                    <td>{{ $attendance->event?->starts_at?->format('M d, Y') ?? '—' }}</td>
                                    <td>{{ $attendance->time_in?->format('h:i A') ?? '—' }}</td>
                                    <td>{{ $attendance->time_out?->format('h:i A') ?? '—' }}</td>
                                    <td>@if($attendance->time_out)<span class="student-record-status is-complete">Completed</span>@elseif($attendance->time_in)<span class="student-record-status is-pending">Time In only</span>@else<span class="student-record-status">Pending</span>@endif</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="student-record-table-empty">No event attendance records are available.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="student-record-pagination">{{ $attendances->links() }}</div>
            </section>

            <p class="student-record-footnote">Student information shown here comes from the BITS portal account and attendance records. Clearance, payment, and equipment borrowing modules are not yet connected to the current database.</p>
        </div>
    </main>

    <style>
        .student-record-page{background:var(--portal-bg);color:var(--portal-text)}
        .student-record-profile{display:flex;align-items:center;gap:16px;padding:20px 22px;border:1px solid var(--portal-line);border-radius:17px;background:linear-gradient(110deg,var(--portal-surface),var(--portal-surface-2));box-shadow:var(--portal-shadow)}
        .student-record-avatar{display:grid;width:60px;height:60px;flex:none;place-items:center;border:1px solid #f2dfca;border-radius:15px;background:var(--portal-accent-soft);color:var(--portal-accent);font-size:27px}
        .student-record-identity{min-width:0;flex:1}
        .student-record-badges{display:flex;flex-wrap:wrap;align-items:center;gap:7px}
        .student-record-id,.student-record-verified{display:inline-flex;align-items:center;gap:5px;border:1px solid var(--portal-line);border-radius:999px;padding:4px 8px;color:var(--portal-muted);font-size:9px;font-weight:800}
        .student-record-verified{border-color:#c8ead9;background:#effaf4;color:#218653}
        .student-record-identity h1{margin:5px 0 3px;color:var(--portal-text);font-size:22px;font-weight:900;letter-spacing:-.035em}
        .student-record-identity p{display:flex;align-items:center;gap:6px;margin:0;color:var(--portal-muted);font-size:10px}
        .student-record-program-dot{width:7px;height:7px;border-radius:50%;background:#43b7a0}
        .student-record-separator{color:var(--portal-line)}
        .student-record-search{display:inline-flex;flex:none;align-items:center;gap:7px;border:1px solid var(--portal-line);border-radius:8px;background:var(--portal-surface);padding:9px 12px;color:var(--portal-text);font-size:10px;font-weight:800;text-decoration:none}
        .student-record-search:hover{border-color:var(--portal-accent);color:var(--portal-accent)}
        .student-record-tabs{display:flex;gap:8px;overflow-x:auto;margin:17px 0;padding-bottom:2px}
        .student-record-tabs a{display:inline-flex;min-width:max-content;align-items:center;justify-content:center;gap:7px;border:1px solid var(--portal-line);border-radius:8px;background:var(--portal-surface);padding:11px 16px;color:var(--portal-muted);font-size:11px;font-weight:800;text-decoration:none}
        .student-record-tabs a.is-active,.student-record-tabs a:hover{border-color:var(--portal-accent);background:var(--portal-accent);color:#fff}
        .student-record-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}
        .student-record-stat{min-width:0;border:1px solid var(--portal-line);border-radius:12px;background:var(--portal-surface);padding:15px 16px;box-shadow:0 4px 13px rgba(25,31,40,.025)}
        .student-record-stat-top{display:flex;align-items:center;justify-content:space-between;color:var(--portal-muted);font-size:9px;font-weight:900;letter-spacing:.06em}
        .student-record-stat-top b{display:grid;width:27px;height:27px;place-items:center;border-radius:8px;background:var(--portal-accent-soft);color:var(--portal-accent);font-size:14px}
        .student-record-stat>strong{display:block;margin:8px 0 3px;color:var(--portal-text);font-size:26px;font-weight:950;line-height:1.1}
        .student-record-stat>strong.student-record-na{font-size:14px}
        .student-record-stat>small{display:block;color:var(--portal-muted);font-size:9px;line-height:1.5}
        .student-record-overview-grid{display:grid;grid-template-columns:1fr 1fr;gap:13px;margin-top:14px}
        .student-record-panel{min-width:0;border:1px solid var(--portal-line);border-radius:13px;background:var(--portal-surface);padding:17px;box-shadow:0 4px 13px rgba(25,31,40,.025)}
        .student-record-panel-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:10px;margin-bottom:13px}
        .student-record-panel-heading h2{margin:0;color:var(--portal-text);font-size:13px;font-weight:900}
        .student-record-panel-heading p{margin:3px 0 0;color:var(--portal-muted);font-size:9px}
        .student-record-panel-link{color:var(--portal-accent);font-size:9px;font-weight:850;text-decoration:none;white-space:nowrap}
        .student-record-empty{display:flex;align-items:center;gap:11px;min-height:80px;border:1px dashed var(--portal-line);border-radius:9px;background:var(--portal-surface-2);padding:13px}
        .student-record-empty>span{display:grid;width:32px;height:32px;flex:none;place-items:center;border-radius:9px;background:var(--portal-accent-soft);color:var(--portal-accent);font-size:16px}
        .student-record-empty strong{display:block;color:var(--portal-text);font-size:10px}
        .student-record-empty p{margin:3px 0 0;color:var(--portal-muted);font-size:9px;line-height:1.5}
        .student-record-attendance-item{display:flex;align-items:center;gap:9px;border-top:1px solid var(--portal-line);padding:10px 0}
        .student-record-event-icon{display:grid;width:30px;height:30px;flex:none;place-items:center;border-radius:8px;background:var(--portal-accent-soft);color:var(--portal-accent)}
        .student-record-event-copy{min-width:0;flex:1}
        .student-record-event-copy strong{display:block;overflow:hidden;color:var(--portal-text);font-size:10px;text-overflow:ellipsis;white-space:nowrap}
        .student-record-event-copy small{display:block;margin-top:3px;color:var(--portal-muted);font-size:8px}
        .student-record-status{display:inline-flex;flex:none;border-radius:999px;background:var(--portal-surface-2);padding:4px 7px;color:var(--portal-muted);font-size:8px;font-weight:850;white-space:nowrap}
        .student-record-status.is-complete{background:#e8f8ef;color:#218653}
        .student-record-status.is-pending{background:#fff4df;color:#ad7416}
        .student-record-view-all{display:inline-block;margin-top:8px;color:var(--portal-accent);font-size:9px;font-weight:850;text-decoration:none}
        .student-record-detail-panel{margin-top:14px}
        .student-record-table-wrap{overflow-x:auto;border:1px solid var(--portal-line);border-radius:9px}
        .student-record-table{width:100%;min-width:620px;border-collapse:collapse;text-align:left;font-size:10px}
        .student-record-table th{border:1px solid var(--portal-line);padding:10px 9px;color:var(--portal-muted);font-size:8px;letter-spacing:.05em;text-align:center;text-transform:uppercase}
        .student-record-table td{border:1px solid var(--portal-line);padding:12px 9px;color:var(--portal-text)}
        .student-record-table td:first-child{font-weight:800}
        .student-record-table-empty{text-align:center!important;color:var(--portal-muted)!important;padding:25px!important}
        .student-record-pagination{margin-top:12px}
        .student-record-footnote{margin:15px 0 0;color:var(--portal-muted);font-size:9px;line-height:1.6}
        html[data-theme="dark"] .student-record-profile{background:linear-gradient(110deg,#1a1f26,#202630)}
        html[data-theme="dark"] .student-record-verified{border-color:#28543e;background:#1d3529;color:#81d7a5}
        html[data-theme="dark"] .student-record-status.is-complete{background:#1d3529;color:#81d7a5}
        html[data-theme="dark"] .student-record-status.is-pending{background:#3a3020;color:#f0c36a}
        @media(max-width:760px){.student-record-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.student-record-overview-grid{grid-template-columns:1fr}}
        @media(max-width:540px){.student-record-page{padding-top:22px}.student-record-profile{align-items:flex-start;flex-wrap:wrap;padding:15px}.student-record-avatar{width:48px;height:48px}.student-record-identity{width:calc(100% - 65px)}.student-record-identity h1{font-size:18px}.student-record-search{margin-left:63px}.student-record-tabs a{padding:10px 12px;font-size:10px}.student-record-stat{padding:12px}.student-record-stat>strong{font-size:22px}}
    </style>
</x-app-layout>
