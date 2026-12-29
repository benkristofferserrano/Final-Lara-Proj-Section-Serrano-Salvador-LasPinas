<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentHubController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->role === 'student', 403);

        $attendances = $request->user()->eventAttendances()
            ->with('event')
            ->latest('updated_at')
            ->paginate(10);

        $totalEvents = $request->user()->eventAttendances()->whereNotNull('time_in')->count();
        $completedEvents = $request->user()->eventAttendances()->whereNotNull('time_in')->whereNotNull('time_out')->count();

        return view('student-hub.index', compact('attendances', 'totalEvents', 'completedEvents'));
    }
}
