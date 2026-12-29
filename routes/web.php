<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// BITS homepage
Route::get('/', HomeController::class)
    ->middleware(['auth', 'verified'])
    ->name('home');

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

// Admin routes
Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        Route::resource('announcements', AnnouncementController::class);
        Route::resource('events', EventController::class);

        // Feedback management
        Route::get('/feedback', [FeedbackController::class, 'index'])
            ->name('feedback.index');

        Route::get('/feedback/{feedback}', [FeedbackController::class, 'show'])
            ->name('feedback.show');

        Route::patch('/feedback/{feedback}/review', [FeedbackController::class, 'markReviewed'])
            ->name('feedback.review');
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

        // Feedback management
        Route::get('/feedback', [FeedbackController::class, 'index'])
            ->name('feedback.index');

        Route::get('/feedback/{feedback}', [FeedbackController::class, 'show'])
            ->name('feedback.show');

        Route::patch('/feedback/{feedback}/review', [FeedbackController::class, 'markReviewed'])
            ->name('feedback.review');
    });

// Student routes
Route::middleware(['auth', 'verified', 'role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        // Student Events
        Route::get('/events', [EventController::class, 'publicIndex'])
            ->name('events.index');

        Route::get('/events/{event}', [EventController::class, 'publicShow'])
            ->name('events.show');

        // Student Feedback
        Route::get('/feedback', [FeedbackController::class, 'studentIndex'])
            ->name('feedback.index');

        Route::get('/feedback/create', [FeedbackController::class, 'create'])
            ->name('feedback.create');

        Route::post('/feedback', [FeedbackController::class, 'store'])
            ->name('feedback.store');
    });

// Published announcements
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
