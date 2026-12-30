<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // Admin and staff event management.
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', 'all');

        if (! in_array($status, ['all', 'upcoming', 'ongoing', 'completed'], true)) {
            $status = 'all';
        }

        $eventsQuery = Event::query();

        if ($search !== '') {
            $eventsQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('venue', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        if ($status !== 'all') {
            $eventsQuery->where('status', $status);
        }

        $events = $eventsQuery->latest('starts_at')->paginate(10)->withQueryString();

        return view('events.index', compact('events', 'search', 'status'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'venue' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'status' => ['required', 'in:upcoming,ongoing,completed'],
        ]);

        $validated['created_by'] = $request->user()->id;
        Event::create($validated);

        return redirect()->route($this->managementRoute().'.index')
            ->with('success', 'Event created successfully.');
    }

    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'venue' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'status' => ['required', 'in:upcoming,ongoing,completed'],
        ]);

        $event->update($validated);
        return redirect()->route($this->managementRoute().'.index')
            ->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route($this->managementRoute().'.index')
            ->with('success', 'Event deleted successfully.');
    }

    public function publicIndex()
    {
        $events = Event::query()
            ->orderBy('starts_at')
            ->get();

        return view('public.events.index', compact('events'));
    }

    public function publicShow(Event $event)
    {
        abort_unless(in_array($event->status, ['upcoming', 'ongoing', 'completed'], true), 404);
        return view('public.events.show', compact('event'));
    }

    private function managementRoute(): string
    {
        return auth()->user()->role === 'staff' ? 'staff.events' : 'admin.events';
    }
}
