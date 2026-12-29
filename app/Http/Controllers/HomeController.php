<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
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

        return view('home', [
            'announcements' => $announcements,
            'announcementCount' => $announcementCount,
        ]);
    }
}
