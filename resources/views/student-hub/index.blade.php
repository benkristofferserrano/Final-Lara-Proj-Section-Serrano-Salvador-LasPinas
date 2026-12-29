<x-app-layout>
    <main class="student-hub-page min-h-[calc(100vh-80px)] px-4 py-12 sm:px-6">
        <div class="student-hub-lookup-wrap mx-auto w-full max-w-4xl">
            <div class="student-hub-intro mx-auto mb-8 max-w-2xl text-center">
                <span class="student-hub-eyebrow"><span aria-hidden="true">✳</span> Official Student Portal</span>
                <h1>CCIS Student Hub</h1>
                <p>Access your real-time college-level clearances, event attendance logs, payment transaction receipts, and equipment borrow status.</p>
            </div>

            <section class="student-hub-lookup-card mx-auto max-w-2xl" aria-labelledby="student-lookup-title">
                <div class="student-hub-card-heading">
                    <span class="student-hub-card-icon" aria-hidden="true">⌕</span>
                    <div>
                        <h2 id="student-lookup-title">Look Up Student Record</h2>
                        <p>Enter the student ID and last name registered in the portal.</p>
                    </div>
                </div>

                @if ($errors->has('student_lookup'))
                    <div class="student-hub-error" role="alert">{{ $errors->first('student_lookup') }}</div>
                @endif

                <form method="POST" action="{{ route('student-hub.lookup') }}" class="student-hub-form">
                    @csrf
                    <label class="student-hub-field">
                        <span><span aria-hidden="true">▣</span> Student ID Number</span>
                        <input
                            type="text"
                            name="student_number"
                            value="{{ old('student_number') }}"
                            placeholder="e.g., 261-12345"
                            inputmode="numeric"
                            autocomplete="off"
                            maxlength="30"
                            required
                            aria-describedby="student-id-hint"
                        >
                        <small id="student-id-hint">Format: 000-00000</small>
                        @error('student_number') <small class="student-hub-field-error">{{ $message }}</small> @enderror
                    </label>
                    <label class="student-hub-field">
                        <span><span aria-hidden="true">♙</span> Student Last Name</span>
                        <input
                            type="text"
                            name="last_name"
                            placeholder="e.g., Dela Cruz"
                            autocomplete="family-name"
                            maxlength="100"
                            required
                        >
                        <small>Use the surname as registered in the student account.</small>
                        @error('last_name') <small class="student-hub-field-error">{{ $message }}</small> @enderror
                    </label>
                    <button type="submit" class="student-hub-submit"><span aria-hidden="true">⌕</span> Look Up Student Record</button>
                </form>

                @if (auth()->user()->role === 'staff' || auth()->user()->role === 'admin')
                    <p class="student-hub-staff-note"><span aria-hidden="true">✦</span> Staff and administrators can use this form to check any registered student record.</p>
                @else
                    <p class="student-hub-staff-note"><span aria-hidden="true">ⓘ</span> For your privacy, student accounts can only view their own record.</p>
                @endif
            </section>
        </div>
    </main>

    <style>
        .student-hub-page{background:radial-gradient(ellipse at 50% 38%,rgba(244,157,83,.10),transparent 48%),var(--portal-bg);color:var(--portal-text)}
        .student-hub-intro{padding-top:2px}
        .student-hub-eyebrow{display:inline-flex;align-items:center;gap:7px;padding:7px 13px;border:1px solid #f5d9c2;border-radius:999px;background:#fff3e9;color:#d66b19;font-size:11px;font-weight:800;letter-spacing:.02em}
        .student-hub-intro h1{margin:13px 0 7px;color:var(--portal-text);font-size:clamp(29px,4vw,39px);font-weight:900;letter-spacing:-.045em;line-height:1.12}
        .student-hub-intro p{max-width:570px;margin:0 auto;color:var(--portal-muted);font-size:14px;line-height:1.7}
        .student-hub-lookup-card{padding:25px 27px 22px;border:1px solid var(--portal-line);border-radius:22px;background:var(--portal-surface);box-shadow:var(--portal-shadow)}
        .student-hub-card-heading{display:flex;align-items:center;gap:12px;margin-bottom:21px}
        .student-hub-card-icon{display:grid;width:42px;height:42px;flex:none;place-items:center;border:1px solid #f5dfcc;border-radius:13px;background:var(--portal-accent-soft);color:var(--portal-accent);font-size:23px}
        .student-hub-card-heading h2{margin:0;color:var(--portal-text);font-size:16px;font-weight:850}
        .student-hub-card-heading p{margin:3px 0 0;color:var(--portal-muted);font-size:11px}
        .student-hub-form{display:grid;grid-template-columns:1fr 1fr;gap:15px 13px}
        .student-hub-field{display:flex;min-width:0;flex-direction:column;gap:7px}
        .student-hub-field>span{color:var(--portal-text);font-size:11px;font-weight:800}
        .student-hub-field>span span{margin-right:5px;color:var(--portal-accent)}
        .student-hub-field input{width:100%;height:45px;border:1px solid var(--portal-line);border-radius:8px;background:var(--portal-surface);padding:0 13px;color:var(--portal-text);font-size:12px;outline:none;transition:border-color .18s,box-shadow .18s}
        .student-hub-field input:focus{border-color:var(--portal-accent);box-shadow:0 0 0 3px rgba(232,117,24,.12)}
        .student-hub-field input::placeholder{color:var(--portal-muted);opacity:.8}
        .student-hub-field small{color:var(--portal-muted);font-size:10px}
        .student-hub-field .student-hub-field-error{color:#dc4545}
        .student-hub-submit{grid-column:1/-1;display:flex;min-height:45px;align-items:center;justify-content:center;gap:8px;border:0;border-radius:8px;background:linear-gradient(100deg,#f5a66f,#e9771d);color:white;font-size:12px;font-weight:850;box-shadow:0 5px 13px rgba(223,112,31,.16);cursor:pointer;transition:transform .18s,filter .18s}
        .student-hub-submit:hover{filter:brightness(1.03);transform:translateY(-1px)}
        .student-hub-submit span{font-size:18px}
        .student-hub-staff-note{margin:16px 0 0;color:var(--portal-muted);font-size:10px;text-align:center}
        .student-hub-staff-note span{color:var(--portal-accent)}
        .student-hub-error{margin-bottom:15px;border:1px solid #f2b7b7;border-radius:9px;background:#fff0f0;padding:10px 12px;color:#b42323;font-size:12px}
        html[data-theme="dark"] .student-hub-eyebrow{border-color:#65442e;background:#35271f;color:#ffad69}
        html[data-theme="dark"] .student-hub-card-icon{border-color:#60442f}
        html[data-theme="dark"] .student-hub-error{border-color:#713b3b;background:#3b2222;color:#ffb4b4}
        @media(max-width:620px){.student-hub-page{padding-top:38px}.student-hub-lookup-card{padding:20px 17px}.student-hub-form{grid-template-columns:1fr;gap:13px}.student-hub-submit{grid-column:1}.student-hub-intro p{font-size:12px}}
    </style>
</x-app-layout>
