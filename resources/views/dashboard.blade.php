<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">BITS Dashboard</h2></x-slot>
    <main class="min-h-screen bg-[#F8F6F0] px-4 py-10"><div class="mx-auto max-w-6xl">
        <div class="rounded-3xl bg-[#171717] p-8 text-white"><p class="text-sm font-bold uppercase tracking-widest text-orange-400">Builders in Information Technology Society</p><h1 class="mt-2 text-3xl font-extrabold">Welcome, {{ auth()->user()->name }}</h1><p class="mt-2 text-gray-300">Manage and explore the BITS organization portal.</p></div>
        <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <a href="{{ route('home') }}" class="rounded-2xl bg-white p-6 shadow-sm"><h3 class="font-bold">Home</h3><p class="mt-2 text-sm text-gray-500">Return to the BITS homepage.</p></a>
            <a href="{{ route('public.announcements.index') }}" class="rounded-2xl bg-white p-6 shadow-sm"><h3 class="font-bold">Announcements</h3><p class="mt-2 text-sm text-gray-500">Read organization updates.</p></a>
            @if(in_array(auth()->user()->role, ['admin','staff']))<a href="{{ route('attendance.events') }}" class="rounded-2xl bg-white p-6 shadow-sm"><h3 class="font-bold">Event Attendance</h3><p class="mt-2 text-sm text-gray-500">Create events and scan student ID QR codes.</p></a>@endif
            @if(auth()->user()->role === 'student')<a href="{{ route('student-hub.index') }}" class="rounded-2xl bg-white p-6 shadow-sm"><h3 class="font-bold">Student Hub</h3><p class="mt-2 text-sm text-gray-500">View your event attendance history.</p></a>@endif
        </div>
    </div></main>
</x-app-layout>
