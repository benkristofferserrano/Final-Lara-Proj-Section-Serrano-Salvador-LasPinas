<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        // Normalize email before validation.
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
        ]);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'student_number' => ['required', 'string', 'max:30', 'regex:/^[0-9]{3}-[0-9]{5}$/', 'unique:users,student_number'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'ends_with:@carsu.edu.ph',
                'unique:users,email',
            ],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'student_number.regex' => 'Enter your student number in the format 251-02152.',
            'email.ends_with' => 'Please use your official CSU email address ending in @carsu.edu.ph.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'student_number' => strtoupper(trim($request->student_number)),
            'password' => Hash::make($request->password),
            'role' => 'student',
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
