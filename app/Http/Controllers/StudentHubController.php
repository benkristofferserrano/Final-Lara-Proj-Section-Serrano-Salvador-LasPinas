<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudentHubController extends Controller
{
    /** Show the Student Hub lookup screen to every signed-in portal role. */
    public function index(): View
    {
        return view('student-hub.index');
    }

    /** Match a student number and surname before opening a student record. */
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

        // Student accounts may only open their own record. Staff and admins may
        // look up any student, but must still provide both matching credentials.
        $isAllowedStudent = $request->user()->role !== 'student'
            || ($student && $student->is($request->user()));

        $lastNameMatches = false;
        if ($student) {
            $nameParts = preg_split('/\s+/', Str::lower(Str::squish($student->name))) ?: [];
            // The schema stores one full name, not a separate surname field.
            // Accept one-to-three trailing name parts for compound surnames.
            for ($length = 1; $length <= min(3, count($nameParts)); $length++) {
                $surnameSuffix = implode(' ', array_slice($nameParts, -$length));
                if (hash_equals($surnameSuffix, $providedLastName)) {
                    $lastNameMatches = true;
                    break;
                }
            }
        }

        if (!$student || !$isAllowedStudent || !$lastNameMatches) {
            return back()
                ->withInput($request->only('student_number'))
                ->withErrors(['student_lookup' => 'No matching student record was found. Check the student ID and last name, then try again.']);
        }

        return redirect()->route('student-hub.record', ['student' => $student->id]);
    }

    /** Display the matched student's available portal records. */
    public function record(Request $request, User $student): View
    {
        abort_unless(in_array($request->user()->role, ['student', 'staff', 'admin'], true), 403);
        abort_unless($student->role === 'student', 404);

        if ($request->user()->role === 'student') {
            abort_unless($student->is($request->user()), 403);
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
