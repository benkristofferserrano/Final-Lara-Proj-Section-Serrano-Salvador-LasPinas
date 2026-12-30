<x-app-layout>
    <x-slot name="header">
        <div class="portal-heading-copy">
            <p class="portal-kicker">BITS MEMBER SPACE</p>
            <h2 class="text-2xl font-extrabold">Dashboard</h2>
        </div>
    </x-slot>

    <main class="portal-dashboard min-h-screen px-4 py-9 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <section class="portal-welcome-panel">
                <div class="portal-welcome-copy">
                    <span class="portal-welcome-tag">BUILDERS IN INFORMATION TECHNOLOGY SOCIETY</span>
                    <h1>Welcome back, {{ auth()->user()->name }}.</h1>
                    <p>Your BITS workspace for organization updates, activities, and student services.</p>
                    <div class="portal-welcome-meta"><span class="portal-live-dot"></span>{{ ucfirst(auth()->user()->role) }} account</div>
                </div>
            </section>

            <div class="portal-section-heading">
                <div><p class="portal-kicker">YOUR ORGANIZATION</p><h2>Quick access</h2><p>Jump into the tools and information you need.</p></div>
            </div>

            <section class="portal-quick-grid portal-role-quick-grid">
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.announcements.index') }}" class="portal-quick-card"><span class="portal-quick-icon">▤</span><span class="portal-card-arrow">↗</span><h3>Manage Announcements</h3><p>Create, publish, and update organization notices.</p><span class="portal-card-link">Manage announcements <b>→</b></span></a>
                    <a href="{{ route('admin.events.index') }}" class="portal-quick-card"><span class="portal-quick-icon">▦</span><span class="portal-card-arrow">↗</span><h3>Manage Events</h3><p>Create and maintain BITS events and activities.</p><span class="portal-card-link">Manage events <b>→</b></span></a>
                    <a href="{{ route('admin.feedback.index') }}" class="portal-quick-card"><span class="portal-quick-icon">✉</span><span class="portal-card-arrow">↗</span><h3>Review Feedback</h3><p>Read and review feedback submitted by students.</p><span class="portal-card-link">Review feedback <b>→</b></span></a>
                    <a href="{{ route('attendance.events') }}" class="portal-quick-card"><span class="portal-quick-icon">✓</span><span class="portal-card-arrow">↗</span><h3>Event Attendance</h3><p>Operate event attendance and record student time-in and time-out.</p><span class="portal-card-link">Manage attendance <b>→</b></span></a>
                    <a href="{{ route('admin.dashboard') }}#role-management" class="portal-quick-card"><span class="portal-quick-icon">♙</span><span class="portal-card-arrow">↗</span><h3>Manage User Roles</h3><p>Assign or remove staff and administrator access.</p><span class="portal-card-link">Manage roles <b>→</b></span></a>
                @elseif(auth()->user()->role === 'staff')
                    <a href="{{ route('staff.events.index') }}" class="portal-quick-card"><span class="portal-quick-icon">▦</span><span class="portal-card-arrow">↗</span><h3>Manage Events</h3><p>Create and maintain BITS events and activities.</p><span class="portal-card-link">Manage events <b>→</b></span></a>
                    <a href="{{ route('staff.feedback.index') }}" class="portal-quick-card"><span class="portal-quick-icon">✉</span><span class="portal-card-arrow">↗</span><h3>Review Feedback</h3><p>Read and review feedback submitted by students.</p><span class="portal-card-link">Review feedback <b>→</b></span></a>
                    <a href="{{ route('attendance.events') }}" class="portal-quick-card"><span class="portal-quick-icon">✓</span><span class="portal-card-arrow">↗</span><h3>Event Attendance</h3><p>Operate attendance and record student time-in and time-out.</p><span class="portal-card-link">Manage attendance <b>→</b></span></a>
                @else
                    <a href="{{ route('home') }}" class="portal-quick-card"><span class="portal-quick-icon">⌂</span><span class="portal-card-arrow">↗</span><h3>Organization Home</h3><p>Visit the BITS homepage and explore the latest highlights.</p><span class="portal-card-link">Explore homepage <b>→</b></span></a>
                    <a href="{{ route('public.announcements.index') }}" class="portal-quick-card"><span class="portal-quick-icon">▤</span><span class="portal-card-arrow">↗</span><h3>Announcements</h3><p>Stay informed about official notices and organization updates.</p><span class="portal-card-link">View announcements <b>→</b></span></a>
                    <a href="{{ route('student-hub.index') }}" class="portal-quick-card"><span class="portal-quick-icon">◎</span><span class="portal-card-arrow">↗</span><h3>Student Hub</h3><p>Review your participation and event attendance history.</p><span class="portal-card-link">Open student hub <b>→</b></span></a>
                    <a href="{{ route('student.feedback.create') }}" class="portal-quick-card"><span class="portal-quick-icon">✉</span><span class="portal-card-arrow">↗</span><h3>Submit Feedback</h3><p>Share suggestions, concerns, or comments with the BITS team.</p><span class="portal-card-link">Write feedback <b>→</b></span></a>
                @endif
                <a href="{{ route('profile.edit') }}" class="portal-quick-card portal-profile-card"><span class="portal-quick-icon">◉</span><span class="portal-card-arrow">↗</span><h3>Profile Settings</h3><p>Review your account information and update your profile.</p><span class="portal-card-link">Manage profile <b>→</b></span></a>
            </section>

            @if(auth()->user()->role === 'admin')
                <section id="role-management" class="mt-10 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-5 flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="portal-kicker">ADMINISTRATOR ONLY</p>
                            <h2 class="text-xl font-extrabold text-slate-900">Administration Access</h2>
                            <p class="mt-1 text-sm text-slate-600">Assign or remove staff and administrator access. Only administrators can change account roles.</p>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="mb-4 rounded-lg bg-green-50 p-3 text-sm text-green-800">{{ session('success') }}</div>
                    @endif
                    @if($errors->has('role'))
                        <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $errors->first('role') }}</div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                <tr><th class="px-4 py-3">User</th><th class="px-4 py-3">Current role</th><th class="px-4 py-3">Change access</th></tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($managedUsers as $managedUser)
                                    <tr>
                                        <td class="px-4 py-3"><div class="font-semibold text-slate-800">{{ $managedUser->name }}</div><div class="text-xs text-slate-500">{{ $managedUser->email }}</div></td>
                                        <td class="px-4 py-3 capitalize">{{ $managedUser->role }}</td>
                                        <td class="px-4 py-3">
                                            @if($managedUser->id === auth()->id())
                                                <span class="text-xs text-slate-500">Your administrator access</span>
                                            @else
                                                <form method="POST" action="{{ route('admin.users.role.update', $managedUser) }}" class="flex flex-wrap items-center gap-2">
                                                    @csrf @method('PATCH')
                                                    <select name="role" class="rounded-lg border-slate-300 text-sm" aria-label="Role for {{ $managedUser->name }}">
                                                        <option value="student" @selected($managedUser->role === 'student')>Student</option>
                                                        <option value="staff" @selected($managedUser->role === 'staff')>Staff</option>
                                                        <option value="admin" @selected($managedUser->role === 'admin')>Administrator</option>
                                                    </select>
                                                    <button type="submit" class="rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-700">Save</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif

            <section class="portal-dashboard-note">
                <div class="portal-note-icon">✦</div><div><h3>Built for the BITS community</h3><p>One space for communication, participation, and the work that brings our organization together.</p></div>
                <span class="portal-note-year">A.Y. 2026–2027</span>
            </section>
        </div>
    </main>
</x-app-layout>
