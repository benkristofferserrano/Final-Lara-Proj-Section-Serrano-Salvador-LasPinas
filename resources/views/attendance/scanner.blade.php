<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Event QR Attendance Scanner
        </h2>
    </x-slot>

    <main class="min-h-screen bg-[#F8F6F0] px-4 py-8">
        <div class="mx-auto grid max-w-6xl gap-6 lg:grid-cols-[1fr_380px]">

            <section class="rounded-2xl bg-white p-6 shadow-sm">
                <a href="{{ route('attendance.events') }}"
                   class="text-sm font-semibold text-orange-600">
                    ← All Events
                </a>

                <p class="mt-5 text-xs font-bold uppercase tracking-widest text-orange-600">
                    Selected event
                </p>

                <h1 class="mt-1 text-2xl font-extrabold">{{ $event->title }}</h1>

                <p class="mt-2 text-sm text-gray-500">
                    {{ $event->start_date->format('M d, Y · h:i A') }}
                    @if($event->venue)
                        · {{ $event->venue }}
                    @endif
                </p>

                @if(session('scan_result'))
                    <div class="mt-5 rounded-xl p-4 font-semibold
                        {{ session('scan_action') === 'TIME IN'
                            ? 'bg-green-50 text-green-800'
                            : 'bg-blue-50 text-blue-800' }}">
                        {{ session('scan_result') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mt-5 rounded-xl bg-red-50 p-4 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="mt-7">
                    <h2 class="text-lg font-bold">Scan CSU ID QR (prototype)</h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Allow camera access, then scan the sample BITS QR code displayed in a student's Student Hub.
                        QR content should be the registered student number only.
                    </p>

                    <div id="qr-reader"
                         class="mt-4 w-full overflow-hidden rounded-xl border bg-gray-50"
                         style="max-width:520px">
                    </div>

                    <p id="scanner-status" class="mt-2 text-sm text-gray-500">
                        Camera scanner loads when the page is ready. You can also enter the student number manually.
                    </p>
                </div>

                <form id="attendance-form"
                      method="POST"
                      action="{{ route('attendance.scan', $event) }}"
                      class="mt-7 border-t pt-6">
                    @csrf

                    <label for="student_number" class="mb-2 block text-sm font-semibold">
                        Student number
                    </label>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <input id="student_number"
                               name="student_number"
                               required
                               placeholder="251-02152"
                               class="w-full rounded-lg border-gray-300">

                        <button type="submit"
                                class="rounded-lg bg-orange-600 px-5 py-2.5 font-semibold text-white hover:bg-orange-700">
                            Record Scan
                        </button>
                    </div>

                    <p class="mt-2 text-xs text-gray-500">
                        First valid scan records Time In. The next scan for the same student and event records Time Out.
                        A third scan is rejected.
                    </p>
                </form>
            </section>

            <aside class="rounded-2xl bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold">Recent scans</h2>

                <p class="mt-1 text-sm text-gray-500">
                    Latest attendance updates for this event.
                </p>

                <div class="mt-5 space-y-4">
                    @forelse($recent as $record)
                        <div class="border-b pb-3">
                            <p class="font-semibold">{{ $record->student->name }}</p>

                            <p class="text-xs text-gray-500">
                                {{ $record->student->student_number }}
                            </p>

                            <div class="mt-2 flex flex-wrap gap-2 text-xs">
                                <span class="rounded-full bg-green-50 px-2 py-1 text-green-700">
                                    In: {{ $record->time_in?->format('h:i A') ?? '—' }}
                                </span>

                                <span class="rounded-full bg-blue-50 px-2 py-1 text-blue-700">
                                    Out: {{ $record->time_out?->format('h:i A') ?? '—' }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="py-8 text-center text-sm text-gray-400">
                            No scans yet.
                        </p>
                    @endforelse
                </div>
            </aside>
        </div>
    </main>

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const status = document.getElementById('scanner-status');
            const input = document.getElementById('student_number');
            const form = document.getElementById('attendance-form');

            if (typeof Html5Qrcode === 'undefined') {
                status.textContent = 'Camera library could not load. Use manual student number entry below.';
                return;
            }

            const scanner = new Html5Qrcode('qr-reader');

            Html5Qrcode.getCameras().then(cameras => {
                if (!cameras.length) {
                    status.textContent = 'No camera found. Use manual entry below.';
                    return;
                }

                scanner.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 240, height: 240 } },
                    decodedText => {
                        const decoded = decodedText.trim();
                        const match = decoded.match(/[0-9]{3}-[0-9]{5}/);

                        if (!match) {
                            status.textContent = 'QR detected, but it does not contain a supported student number.';
                            return;
                        }

                        input.value = match[0];
                        status.textContent = 'Student ID recognized. Recording attendance…';

                        scanner.stop().finally(() => form.requestSubmit());
                    }
                ).catch(() => {
                    status.textContent = 'Camera could not start. Check browser camera permission or use manual entry.';
                });
            }).catch(() => {
                status.textContent = 'Camera permission unavailable. Use manual entry below.';
            });
        });
    </script>
</x-app-layout>