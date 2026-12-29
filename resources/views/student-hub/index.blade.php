<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Student Hub</h2></x-slot>
    <main class="min-h-screen bg-[#F8F6F0] px-4 py-10 sm:px-6">
        <div class="mx-auto max-w-7xl">
            <div class="mb-8 rounded-3xl bg-[#171717] p-8 text-white shadow-lg">
                <p class="text-sm font-bold uppercase tracking-[.25em] text-orange-400">BITS Student Hub</p>
                <h1 class="mt-2 text-3xl font-extrabold">Welcome, {{ auth()->user()->name }}</h1>
                <p class="mt-2 text-gray-300">View your participation and attendance records for BITS events.</p>
                <div class="mt-5 inline-flex rounded-full bg-white/10 px-4 py-2 text-sm">Student ID: <strong class="ml-2">{{ auth()->user()->student_number ?: 'Not added yet' }}</strong></div>
            </div>
            <section class="mb-6 flex flex-col items-center gap-4 rounded-2xl border border-orange-100 bg-white p-6 text-center shadow-sm sm:flex-row sm:text-left">
                <div class="rounded-xl bg-gray-50 p-3"><div id="student-id-qr" aria-label="Demo student ID QR code"></div></div>
                <div><p class="text-xs font-bold uppercase tracking-widest text-orange-600">Demo ID QR Code</p><h2 class="mt-1 text-lg font-bold">{{ auth()->user()->student_number }}</h2><p class="mt-1 max-w-xl text-sm text-gray-500">Show this sample QR code to authorized BITS staff during a participating event. It contains only your registered student number for this academic prototype.</p></div>
            </section>
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="rounded-2xl border border-orange-100 bg-white p-6 shadow-sm"><p class="text-sm text-gray-500">Events with Time In</p><p class="mt-2 text-4xl font-extrabold text-orange-600">{{ $totalEvents }}</p></div>
                <div class="rounded-2xl border border-orange-100 bg-white p-6 shadow-sm"><p class="text-sm text-gray-500">Completed Attendance</p><p class="mt-2 text-4xl font-extrabold text-orange-600">{{ $completedEvents }}</p></div>
            </div>
            <section class="mt-8 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3"><div><h2 class="text-xl font-bold">My Event Attendance</h2><p class="mt-1 text-sm text-gray-500">Your attendance is recorded by authorized BITS staff when they scan your ID.</p></div><span class="rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-orange-700">Student view</span></div>
                <div class="mt-6 overflow-x-auto"><table class="w-full min-w-[650px] text-left text-sm"><thead class="border-b text-xs uppercase text-gray-500"><tr><th class="py-3 pr-4">Event</th><th class="py-3 pr-4">Date</th><th class="py-3 pr-4">Time In</th><th class="py-3 pr-4">Time Out</th><th class="py-3">Status</th></tr></thead><tbody class="divide-y">
                @forelse($attendances as $attendance)
                    <tr><td class="py-4 pr-4 font-semibold text-gray-800">{{ $attendance->event->title }}</td><td class="py-4 pr-4">{{ $attendance->event->starts_at->format('M d, Y') }}</td><td class="py-4 pr-4">{{ $attendance->time_in?->format('h:i A') ?? '—' }}</td><td class="py-4 pr-4">{{ $attendance->time_out?->format('h:i A') ?? '—' }}</td><td class="py-4">@if($attendance->time_out)<span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Completed</span>@elseif($attendance->time_in)<span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">Time In only</span>@else<span class="text-gray-400">Pending</span>@endif</td></tr>
                @empty
                    <tr><td colspan="5" class="py-10 text-center text-gray-500">You don't have any event attendance records yet.</td></tr>
                @endforelse
                </tbody></table></div>
                <div class="mt-5">{{ $attendances->links() }}</div>
            </section>
            <p class="mt-5 text-xs text-gray-500">This is an academic prototype. QR scanning uses the student number registered in this BITS system and is not connected to CSU's official ID database.</p>
        </div>
    </main>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const target = document.getElementById('student-id-qr');
    if (target && window.QRCode) {
        new QRCode(target, { text: @json(auth()->user()->student_number), width: 150, height: 150, colorDark: '#171717', colorLight: '#ffffff', correctLevel: QRCode.CorrectLevel.M });
    }
});
</script>
</x-app-layout>
