<x-app-layout><x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Create Event</h2></x-slot>
<main class="min-h-screen bg-[#F8F6F0] px-4 py-10"><div class="mx-auto max-w-2xl rounded-2xl bg-white p-8 shadow-sm"><h1 class="text-2xl font-extrabold">New BITS Event</h1><p class="mt-2 text-sm text-gray-500">Create an event before scanning student IDs for attendance.</p>
<form method="POST" action="{{ route('attendance.events.store') }}" class="mt-7 space-y-5">@csrf
<div><label class="mb-1 block text-sm font-semibold">Event title</label><input name="title" value="{{ old('title') }}" required class="w-full rounded-lg border-gray-300" placeholder="e.g. BITS General Assembly">@error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
<div><label class="mb-1 block text-sm font-semibold">Description</label><textarea name="description" rows="3" class="w-full rounded-lg border-gray-300">{{ old('description') }}</textarea></div>
<div><label class="mb-1 block text-sm font-semibold">Venue</label><input name="venue" value="{{ old('venue') }}" class="w-full rounded-lg border-gray-300" placeholder="Event venue"></div>
<div><label class="mb-1 block text-sm font-semibold">Start date and time</label><input type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" required class="w-full rounded-lg border-gray-300">@error('starts_at')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
<div><label class="mb-1 block text-sm font-semibold">End date and time (optional)</label><input type="datetime-local" name="ends_at" value="{{ old('ends_at') }}" class="w-full rounded-lg border-gray-300"></div>
<div class="flex justify-end gap-3"><a href="{{ route('attendance.events') }}" class="rounded-lg border px-4 py-2.5">Cancel</a><button class="rounded-lg bg-orange-600 px-5 py-2.5 font-semibold text-white">Create Event</button></div>
</form></div></main></x-app-layout>
