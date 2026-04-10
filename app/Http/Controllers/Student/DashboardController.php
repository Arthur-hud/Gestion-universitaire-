<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Services\StudentGradeSummary;
use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    /**
     * Display the student dashboard.
     */
    public function index(): View
    {
        $user = auth()->user();
        $enrolledCourses = $user->courses()->with('teacher')->orderBy('day_of_week')->orderBy('start_time')->get();
        $coursesCount = $enrolledCourses->count();

        $gradeSummary = StudentGradeSummary::forStudent($user);

        return view('student.dashboard', compact('coursesCount', 'gradeSummary', 'enrolledCourses'));
    }

    /**
     * Display courses page.
     */
    public function courses(): View
    {
        $enrolledCourses = auth()->user()->courses()->with('materials', 'teacher')->get();
        $enrolledIds = $enrolledCourses->pluck('id');
        $availableCourses = Course::whereNotIn('id', $enrolledIds)->with('teacher')->get();

        return view('student.courses', compact('enrolledCourses', 'availableCourses'));
    }

    public function enroll(Course $course): RedirectResponse
    {
        auth()->user()->courses()->syncWithoutDetaching([$course->id]);
        return back()->with('success', 'Vous êtes maintenant inscrit au cours : ' . $course->name);
    }

    /**
     * Display grades page.
     */
    public function grades(): View
    {
        $user = auth()->user();
        $courses = $user->courses()->with(['exercises.marks' => function ($query) {
            $query->where('student_id', auth()->id());
        }])->get();
        $gradeSummary = StudentGradeSummary::forStudent($user);

        return view('student.grades', compact('courses', 'gradeSummary'));
    }
}
