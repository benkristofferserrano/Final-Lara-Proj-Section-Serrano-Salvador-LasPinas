<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudentHubController extends Controller
{
    /** Show the Student Hub lookup form to verified student, staff, and admin accounts. */
    public function index(Request $request): View
    {
        abort_unless(in_array($request->user()->role, ['student', 'staff', 'admin'], true), 403);

        // A fresh lookup screen must not leave a previous record URL authorized.
        $request->session()->forget('student_hub_verified_student_id');

        return view('student-hub.index');
    }

    /** Verify the student number and registered surname before opening a record. */
    public function lookup(Request $request): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['student', 'staff', 'admin'], true), 403);

        $data = $request->validate([
            'student_number' => ['required', 'string', 'max:30', 'regex:/^[0-9]{3}-[0-9]{5}$/'],
            'last_name' => ['required', 'string', 'max:100'],
        ], [
            'student_number.regex' => 'Enter the student ID in the format 251-02152.',
        ]);

        $studentNumber = Str::upper(trim($data['student_number']));
        $providedLastName = Str::lower(Str::squish($data['last_name']));
        $student = User::query()
            ->where('role', 'student')
            ->where('student_number', $studentNumber)
            ->first();

        $studentMayView = $request->user()->role !== 'student'
            || ($student && $student->is($request->user()));

        $lastNameMatches = false;
        if ($student) {
            $nameParts = preg_split('/\s+/', Str::lower(Str::squish($student->name))) ?: [];
            // Allow a one-to-three word surname, including compound surnames.
            for ($length = 1; $length <= min(3, count($nameParts)); $length++) {
                $surname = implode(' ', array_slice($nameParts, -$length));
                if (hash_equals($surname, $providedLastName)) {
                    $lastNameMatches = true;
                    break;
                }
            }
        }

        if (!$student || !$studentMayView || !$lastNameMatches) {
            $request->session()->forget('student_hub_verified_student_id');

            return back()
                ->withInput($request->only('student_number'))
                ->withErrors(['student_lookup' => 'No matching student record was found. Check the student ID and last name, then try again.']);
        }

        // The record route is session-gated so its numeric URL cannot be guessed
        // or shared as a public shortcut around the ID + surname check.
        $request->session()->put('student_hub_verified_student_id', $student->id);
        $request->session()->regenerate();

        return redirect()->route('student-hub.record', ['student' => $student->id]);
    }

    /** Display the record authorized by the successful lookup in this session. */
    public function record(Request $request, User $student): View|RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['student', 'staff', 'admin'], true), 403);
        abort_unless($student->role === 'student', 404);

        if ($request->user()->role === 'student') {
            abort_unless($student->is($request->user()), 403);
        }

        if ((int) $request->session()->get('student_hub_verified_student_id') !== (int) $student->id) {
            return redirect()->route('student-hub.index')
                ->withErrors(['student_lookup' => 'Please enter the student ID and last name to view a student record.']);
        }

        $attendances = $student->eventAttendances()
            ->with('event')
            ->latest('updated_at')
            ->paginate(10);

        $totalEvents = $student->eventAttendances()->whereNotNull('time_in')->count();
        $completedEvents = $student->eventAttendances()
            ->whereNotNull('time_in')
            ->whereNotNull('time_out')
            ->count();

        return view('student-hub.record', compact(
            'student',
            'attendances',
            'totalEvents',
            'completedEvents'
        ));
    }
}
