<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Event;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $publishedQuery = Announcement::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());

        $announcementCount = (clone $publishedQuery)->count();

        $announcements = (clone $publishedQuery)
            ->with('user')
            ->latest('published_at')
            ->take(5)
            ->get();

        // Count all upcoming and ongoing published events.
        $upcomingEventCount = Event::where('status', 'published')
            ->where('end_date', '>=', now())
            ->count();

        // Display only the next three events.
        $upcomingEvents = Event::where('status', 'published')
            ->where('end_date', '>=', now())
            ->orderBy('start_date')
            ->take(3)
            ->get();

        return view('home', [
            'announcements' => $announcements,
            'announcementCount' => $announcementCount,
            'upcomingEvents' => $upcomingEvents,
            'upcomingEventCount' => $upcomingEventCount,
        ]);
    }
}
