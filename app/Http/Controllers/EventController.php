<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    // Display all events for Admin and Staff
    public function index()
    {
        $events = Event::latest()->paginate(10);

        return view('events.index', compact('events'));
    }

    // Show the create event form
    public function create()
    {
        return view('events.create');
    }

    // Save a new event
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'venue' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:draft,published,cancelled',
        ]);

        $validated['user_id'] = Auth::id();

        Event::create($validated);

        return redirect()->route($this->managementRoute())
            ->with('success', 'Event created successfully.');
    }

    // Display an individual event
    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    // Show the edit event form
    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    // Update an existing event
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'venue' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:draft,published,cancelled',
        ]);

        $event->update($validated);

        return redirect()->route($this->managementRoute())
            ->with('success', 'Event updated successfully.');
    }

    // Delete an event
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route($this->managementRoute())
            ->with('success', 'Event deleted successfully.');
    }

    // Display published events to students
    public function publicIndex()
    {
        $upcomingEvents = Event::where('status', 'published')
            ->where('end_date', '>=', now())
            ->orderBy('start_date')
            ->get();

        $pastEvents = Event::where('status', 'published')
            ->where('end_date', '<', now())
            ->orderByDesc('start_date')
            ->get();

        return view('public.events.index', compact(
            'upcomingEvents',
            'pastEvents'
        ));
    }

    // Display a published event
    public function publicShow(Event $event)
    {
        abort_unless($event->status === 'published', 404);

        return view('public.events.show', compact('event'));
    }

    // Determine the correct management route
    private function managementRoute(): string
    {
        return auth()->user()->role === 'staff'
            ? 'staff.events.index'
            : 'admin.events.index';
    }
}
