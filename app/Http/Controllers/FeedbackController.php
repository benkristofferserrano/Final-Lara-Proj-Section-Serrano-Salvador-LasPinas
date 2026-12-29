<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    // Display feedback submitted by the logged-in student
    public function studentIndex()
    {
        $feedbacks = Feedback::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('feedback.student.index', compact('feedbacks'));
    }

    // Show the student feedback form
    public function create()
    {
        return view('feedback.student.create');
    }

    // Save student feedback
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'pending';

        Feedback::create($validated);

        return redirect()->route('student.feedback.index')
            ->with('success', 'Your feedback was submitted successfully.');
    }

    // Display all feedback for Admin and Staff
    public function index()
    {
        $feedbacks = Feedback::with('user')
            ->latest()
            ->paginate(10);

        return view('feedback.management.index', compact('feedbacks'));
    }

    // Display an individual feedback submission
    public function show(Feedback $feedback)
    {
        $feedback->load('user');

        return view('feedback.management.show', compact('feedback'));
    }

    // Mark feedback as reviewed
    public function markReviewed(Feedback $feedback)
    {
        $feedback->update([
            'status' => 'reviewed',
        ]);

        return redirect()->back()
            ->with('success', 'Feedback marked as reviewed.');
    }
}
