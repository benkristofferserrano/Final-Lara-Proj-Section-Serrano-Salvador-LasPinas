<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudentHubController extends Controller
{
    /**
     * Show the Student Hub lookup form to verified student,
     * staff, and admin accounts.
     */
    public function index(Request $request): View
    {
        abort_unless(
            in_array($request->user()->role, ['student', 'staff', 'admin'], true),
            403
        );

        // Remove previous lookup authorization when opening a fresh form.
        $request->session()->forget('student_hub_verified_student_id');

        return view('student-hub.index');
    }

    /**
     * Verify the student number and registered surname.
     */
    public function lookup(Request $request): RedirectResponse
    {
        abort_unless(
            in_array($request->user()->role, ['student', 'staff', 'admin'], true),
            403
        );

        $data = $request->validate([
            'student_number' => [
                'required',
                'string',
                'max:30',
                'regex:/^[0-9]{3}-[0-9]{5}$/'
            ],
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

        // Students may only view their own record.
        // Staff and admins may look up any registered student.
        $studentMayView = $request->user()->role !== 'student'
            || ($student && $student->is($request->user()));

        $lastNameMatches = false;

        if ($student) {
            $nameParts = preg_split(
                '/\s+/',
                Str::lower(Str::squish($student->name))
            ) ?: [];

            // Allow one-to-three word surnames, including compound surnames.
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
                ->withErrors([
                    'student_lookup' => 'No matching student record was found. Check the student ID and last name, then try again.'
                ]);
        }

        // Authorize access to this specific student's record in this session.
        $request->session()->put(
            'student_hub_verified_student_id',
            $student->id
        );

        $request->session()->regenerate();

        return redirect()->route('student-hub.record', [
            'student' => $student->id
        ]);
    }

    /**
     * Display the student record authorized by the successful lookup.
     */
    public function record(Request $request, User $student): View|RedirectResponse
    {
        abort_unless(
            in_array($request->user()->role, ['student', 'staff', 'admin'], true),
            403
        );

        abort_unless($student->role === 'student', 404);

        // Students can only access their own records.
        if ($request->user()->role === 'student') {
            abort_unless($student->is($request->user()), 403);
        }

        // Require a successful lookup in the current session.
        if (
            (int) $request->session()->get('student_hub_verified_student_id')
            !== (int) $student->id
        ) {
            return redirect()->route('student-hub.index')
                ->withErrors([
                    'student_lookup' => 'Please enter the student ID and last name to view a student record.'
                ]);
        }

        // Preserve existing attendance history functionality.
        $attendances = $student->eventAttendances()
            ->with('event')
            ->latest('updated_at')
            ->paginate(10);

        $totalEvents = $student->eventAttendances()
            ->whereNotNull('time_in')
            ->count();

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
