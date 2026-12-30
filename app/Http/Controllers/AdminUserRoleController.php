<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserRoleController extends Controller
{
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', 'in:student,staff,admin'],
        ]);

        if ($user->is(auth()->user()) && $validated['role'] !== 'admin') {
            return back()->withErrors(['role' => 'You cannot remove your own administrator access.']);
        }

        if ($user->role === 'admin' && $validated['role'] !== 'admin'
            && User::where('role', 'admin')->count() <= 1) {
            return back()->withErrors(['role' => 'At least one administrator must remain.']);
        }

        $user->update(['role' => $validated['role']]);

        return back()->with('success', "{$user->name}'s access level was updated.");
    }
}
