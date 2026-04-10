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
})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Admin routes  (auth + role:admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    // Future admin routes go here:
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
    Route::post('/users', [AdminDashboardController::class, 'storeUser'])->name('users.store');
    Route::delete('/users/{user}', [AdminDashboardController::class, 'destroyUser'])->name('users.destroy');
    Route::post('/users/{user}/assign-course', [AdminDashboardController::class, 'assignCourse'])->name('users.assign_course');
    Route::get('/users/teacher/{user}/courses', [AdminDashboardController::class, 'teacherCourses'])->name('users.teacher.courses');
    Route::post('/users/{user}/scolarite', [AdminDashboardController::class, 'updateScolarite'])->name('users.scolarite');
    Route::post('/courses/{course}/schedule', [AdminDashboardController::class, 'updateCourseSchedule'])->name('courses.schedule.update');
    
    Route::get('/formations', [AdminDashboardController::class, 'formations'])->name('formations');
    Route::get('/schedule', [AdminDashboardController::class, 'schedule'])->name('schedule');
    Route::get('/settings', [AdminDashboardController::class, 'settings'])->name('settings');
});

/*
|--------------------------------------------------------------------------
| Teacher routes  (auth + role:teacher)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
    Route::get('/courses', [TeacherDashboardController::class, 'courses'])->name('courses');
    Route::post('/courses/{course}/materials', [TeacherDashboardController::class, 'storeMaterial'])->name('materials.store');
    
    Route::get('/students', [TeacherDashboardController::class, 'students'])->name('students');
    Route::get('/grades', [TeacherDashboardController::class, 'grades'])->name('grades');
    Route::post('/courses/{course}/exercises', [TeacherDashboardController::class, 'storeExercise'])->name('exercises.store');
    Route::post('/exercises/{exercise}/grades', [TeacherDashboardController::class, 'storeGrades'])->name('grades.store');
    Route::get('/schedule', [TeacherDashboardController::class, 'schedule'])->name('schedule');
});

/*
|--------------------------------------------------------------------------
| Student routes  (auth + role:student)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:student', \App\Http\Middleware\RequireMinimumCourses::class])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/courses', [StudentDashboardController::class, 'courses'])->name('courses');
    Route::post('/courses/{course}/enroll', [StudentDashboardController::class, 'enroll'])->name('courses.enroll');
    
    Route::get('/grades', [StudentDashboardController::class, 'grades'])->name('grades');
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
