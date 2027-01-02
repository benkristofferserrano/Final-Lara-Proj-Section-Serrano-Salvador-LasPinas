<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\StudentHubController;
use App\Http\Controllers\EventAttendanceController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\AdminUserRoleController;
use App\Models\Announcement;
use App\Models\Event;
use Illuminate\Support\Facades\Route;

// Main entry point - BITS Homepage
Route::get('/', function () {
    $latestAnnouncements = Announcement::query()
        ->where('status', 'published')
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->latest('published_at')
        ->take(3)
        ->get();

    $publishedAnnouncementCount = Announcement::query()
        ->where('status', 'published')
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->count();

    $upcomingEvents = Event::query()
        ->whereIn('status', ['upcoming', 'ongoing'])
        ->where('starts_at', '>=', now())
        ->orderBy('starts_at')
        ->take(3)
        ->get();

    $upcomingEventCount = Event::query()
        ->whereIn('status', ['upcoming', 'ongoing'])
        ->where('starts_at', '>=', now())
        ->count();

    return view('home', compact(
        'latestAnnouncements',
        'publishedAnnouncementCount',
        'upcomingEvents',
        'upcomingEventCount'
    ));
})->middleware(['auth', 'verified'])->name('home');

// Redirect users according to their role
Route::get('/dashboard', function () {
    $role = auth()->user()->role;

    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($role === 'staff') {
        return redirect()->route('staff.dashboard');
    }

    if ($role === 'student') {
        return redirect()->route('student.dashboard');
    }

    abort(403, 'Unauthorized account role.');
})->middleware(['auth', 'verified'])->name('dashboard');

// Students can look up their own record; staff and administrators can
// use the same Student Hub form to look up any registered student.
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/student-hub', [StudentHubController::class, 'index'])->name('student-hub.index');
    Route::post('/student-hub/lookup', [StudentHubController::class, 'lookup'])
        ->middleware('throttle:10,1')
        ->name('student-hub.lookup');
    Route::get('/student-hub/records/{student}', [StudentHubController::class, 'record'])
        ->name('student-hub.record');
});

// Event attendance tools - admin/staff only
Route::middleware(['auth', 'verified'])->prefix('attendance')->name('attendance.')->group(function () {
    Route::get('/events', [EventAttendanceController::class, 'events'])->name('events');
    Route::get('/events/create', [EventAttendanceController::class, 'createEvent'])->name('events.create');
    Route::post('/events', [EventAttendanceController::class, 'storeEvent'])->name('events.store');
    Route::get('/events/{event}/scanner', [EventAttendanceController::class, 'scanner'])->name('scanner');
    Route::post('/events/{event}/scan', [EventAttendanceController::class, 'scan'])->name('scan');
});

// Admin routes
Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', function () {
            $managedUsers = \App\Models\User::orderBy('name')->get();
            return view('dashboard', compact('managedUsers'));
        })->name('dashboard');

        Route::patch('/users/{user}/role', [AdminUserRoleController::class, 'update'])->name('users.role.update');

        Route::resource('announcements', AnnouncementController::class);
        Route::resource('events', EventController::class);

        Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');
        Route::get('/feedback/{feedback}', [FeedbackController::class, 'show'])->name('feedback.show');
        Route::patch('/feedback/{feedback}/reply', [FeedbackController::class, 'reply'])->name('feedback.reply');
        Route::patch('/feedback/{feedback}/review', [FeedbackController::class, 'markReviewed'])->name('feedback.review');
    });

// Staff routes
Route::middleware(['auth', 'verified', 'role:staff'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        Route::resource('events', EventController::class);
        Route::resource('announcements', AnnouncementController::class);
        Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');
        Route::get('/feedback/{feedback}', [FeedbackController::class, 'show'])->name('feedback.show');
        Route::patch('/feedback/{feedback}/reply', [FeedbackController::class, 'reply'])->name('feedback.reply');
        Route::patch('/feedback/{feedback}/review', [FeedbackController::class, 'markReviewed'])->name('feedback.review');
    });

// Student routes
Route::middleware(['auth', 'verified', 'role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        Route::get('/events', [EventController::class, 'publicIndex'])->name('events.index');
        Route::get('/events/{event}', [EventController::class, 'publicShow'])->name('events.show');
        Route::get('/feedback', [FeedbackController::class, 'studentIndex'])->name('feedback.index');
        Route::get('/feedback/create', [FeedbackController::class, 'create'])->name('feedback.create');
        Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
        Route::get('/feedback/{feedback}/edit', [FeedbackController::class, 'edit'])->name('feedback.edit');
        Route::patch('/feedback/{feedback}', [FeedbackController::class, 'update'])->name('feedback.update');
    });

// Published announcements (accessible only after login and verification)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/announcements', [AnnouncementController::class, 'publicIndex'])
        ->name('public.announcements.index');

    Route::get('/announcements/{announcement}', [AnnouncementController::class, 'publicShow'])
        ->name('public.announcements.show');
});

// Profile routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
