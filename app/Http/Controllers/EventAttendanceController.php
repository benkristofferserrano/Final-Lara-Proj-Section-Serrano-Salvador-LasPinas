<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventAttendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EventAttendanceController extends Controller
{
    public function events(Request $request)
    {
        abort_unless(in_array($request->user()->role, ['admin', 'staff'], true), 403);

        $events = Event::withCount('attendances')->latest('starts_at')->get();
        return view('attendance.events', compact('events'));
    }

    public function createEvent()
    {
        return view('attendance.create-event');
    }

    public function storeEvent(Request $request)
    {
        abort_unless(in_array($request->user()->role, ['admin', 'staff'], true), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'venue' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        $data['created_by'] = $request->user()->id;
        $data['status'] = 'upcoming';
        $event = Event::create($data);

        return redirect()->route('attendance.scanner', $event)->with('success', 'Event created. You can now record attendance.');
    }

    public function scanner(Request $request, Event $event)
    {
        abort_unless(in_array($request->user()->role, ['admin', 'staff'], true), 403);

        $recent = $event->attendances()->with('student')->latest()->limit(12)->get();
        return view('attendance.scanner', compact('event', 'recent'));
    }

    public function scan(Request $request, Event $event)
    {
        abort_unless(in_array($request->user()->role, ['admin', 'staff'], true), 403);

        $data = $request->validate([
            'student_number' => ['required', 'string', 'max:30'],
        ]);

        $studentNumber = strtoupper(trim($data['student_number']));
        $student = User::where('student_number', $studentNumber)->where('role', 'student')->first();

        if (!$student) {
            throw ValidationException::withMessages([
                'student_number' => 'No student account matches that ID. Check the number or register the demo student first.',
            ]);
        }

        $attendance = DB::transaction(function () use ($event, $student) {
            $record = EventAttendance::firstOrCreate(
                ['event_id' => $event->id, 'user_id' => $student->id]
            );

            if (!$record->time_in) {
                $record->time_in = now();
                $record->save();
                return ['record' => $record, 'action' => 'TIME IN', 'student' => $student];
            }

            if (!$record->time_out) {
                $record->time_out = now();
                $record->save();
                return ['record' => $record, 'action' => 'TIME OUT', 'student' => $student];
            }

            throw ValidationException::withMessages([
                'student_number' => 'This student already has both Time In and Time Out recorded for this event.',
            ]);
        });

        return redirect()->route('attendance.scanner', $event)
            ->with('scan_result', $attendance['action'] . ' recorded for ' . $student->name . ' (' . $student->student_number . ').')
            ->with('scan_action', $attendance['action']);
    }
}
