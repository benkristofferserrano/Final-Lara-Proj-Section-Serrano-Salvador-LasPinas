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
            ->with('repliedBy')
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

    // Edit an individual student's own feedback
    public function edit(Feedback $feedback)
    {
        abort_unless(
            (int) $feedback->user_id === (int) Auth::id(),
            403
        );

        return view('feedback.student.edit', compact('feedback'));
    }

    // Update an individual student's own feedback
    public function update(Request $request, Feedback $feedback)
    {
        abort_unless(
            (int) $feedback->user_id === (int) Auth::id(),
            403
        );

        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $feedback->fill($validated);
        $feedback->edited_at = now();
        $feedback->save();

        return redirect()->route('student.feedback.index')
            ->with('success', 'Your feedback was updated successfully.');
    }

    // Display and filter all feedback for Admin and Staff
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', 'all');

        if (! in_array($status, ['all', 'pending', 'reviewed'], true)) {
            $status = 'all';
        }

        $feedbackQuery = Feedback::query()->with('user');

        if ($search !== '') {
            $feedbackQuery->where(function ($query) use ($search) {
                $query->where('subject', 'like', '%' . $search . '%')
                    ->orWhere('message', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($status !== 'all') {
            $feedbackQuery->where('status', $status);
        }

        $feedbacks = $feedbackQuery->latest()->paginate(10)->withQueryString();

        $feedbackStats = [
            'total' => Feedback::count(),
            'pending' => Feedback::where('status', 'pending')->count(),
            'reviewed' => Feedback::where('status', 'reviewed')->count(),
        ];

        return view('feedback.management.index', compact('feedbacks', 'feedbackStats', 'search', 'status'));
    }

    // Display an individual feedback submission
    public function show(Feedback $feedback)
    {
        $feedback->load(['user', 'repliedBy']);

        return view('feedback.management.show', compact('feedback'));
    }

    // Save or update an Admin/Staff reply
    public function reply(Request $request, Feedback $feedback)
    {
        $validated = $request->validate([
            'reply' => 'required|string|max:5000',
        ]);

        $feedback->update([
            'reply' => $validated['reply'],
            'replied_by' => Auth::id(),
            'replied_at' => now(),
        ]);

        return redirect()
            ->route(Auth::user()->role . '.feedback.show', $feedback)
            ->with('success', 'Feedback reply saved successfully.');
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
