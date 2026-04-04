<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Generic /dashboard redirect based on authenticated user's role
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    /** @var \App\Models\User $user */
    $user = Auth::user();

    return redirect()->route($user->dashboardRoute());
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Admin routes  (auth + role:admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    // Future admin routes go here:
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
    Route::get('/formations', [AdminDashboardController::class, 'formations'])->name('formations');
    Route::get('/schedule', [AdminDashboardController::class, 'schedule'])->name('schedule');
    Route::get('/settings', [AdminDashboardController::class, 'settings'])->name('settings');
});

/*
|--------------------------------------------------------------------------
| Teacher routes  (auth + role:teacher)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
    // Future teacher routes go here:
    Route::get('/courses', [TeacherDashboardController::class, 'courses'])->name('courses');
    Route::get('/students', [TeacherDashboardController::class, 'students'])->name('students');
    Route::get('/grades', [TeacherDashboardController::class, 'grades'])->name('grades');
    Route::get('/schedule', [TeacherDashboardController::class, 'schedule'])->name('schedule');
});

/*
|--------------------------------------------------------------------------
| Student routes  (auth + role:student)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    // Future student routes go here:
    Route::get('/courses', [StudentDashboardController::class, 'courses'])->name('courses');
    Route::get('/grades', [StudentDashboardController::class, 'grades'])->name('grades');
    Route::get('/schedule', [StudentDashboardController::class, 'schedule'])->name('schedule');
    Route::get('/documents', [StudentDashboardController::class, 'documents'])->name('documents');
});

/*
|--------------------------------------------------------------------------
| Profile (all authenticated users)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile',    [ProfileController::class, 'edit']  )->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
