<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::latest()->paginate(10);

        return view('public.announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('announcements.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'content' => 'required|string',
            'status' => 'required|in:draft,published',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['published_at'] = $validated['status'] === 'published' ? now() : null;

        Announcement::create($validated);

        return redirect()->route($this->managementRoute().'.index')
            ->with('success', 'Announcement created successfully.');
    }

    public function show(Announcement $announcement)
    {
        return view('announcements.show', compact('announcement'));
    }

    public function edit(Announcement $announcement)
    {
        return view('announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'content' => 'required|string',
            'status' => 'required|in:draft,published',
        ]);

        if ($validated['status'] === 'published') {
            $validated['published_at'] =
                $announcement->status === 'published' && $announcement->published_at
                    ? $announcement->published_at
                    : now();
        } else {
            $validated['published_at'] = null;
        }

        $announcement->update($validated);

        return redirect()->route($this->managementRoute().'.index')
            ->with('success', 'Announcement updated successfully.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return redirect()->route($this->managementRoute().'.index')
            ->with('success', 'Announcement deleted successfully.');
    }

    public function publicIndex()
    {
        $query = Announcement::query();

        if (! in_array(auth()->user()->role, ['admin', 'staff'], true)) {
            $query->where('status', 'published')
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now());
        }

        $announcements = $query->latest('created_at')->paginate(10);

        return view('public.announcements.index', compact('announcements'));
    }

    public function publicShow(Announcement $announcement)
    {
        abort_unless(
            $announcement->status === 'published'
                && $announcement->published_at
                && $announcement->published_at->lte(now()),
            404
        );

        return view('public.announcements.show', compact('announcement'));
    }
    private function managementRoute(): string
    {
        return auth()->user()->role === 'staff' ? 'staff.announcements' : 'admin.announcements';
    }
}
