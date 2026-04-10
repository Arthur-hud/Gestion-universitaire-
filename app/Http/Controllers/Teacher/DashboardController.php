<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Course;
use App\Models\Exercise;
use App\Models\Mark;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Display the teacher dashboard.
     */
    public function index(): View
    {
        $teacherId = auth()->id();

        $coursesCount = Course::where('teacher_id', $teacherId)->count();

        $enrolledStudentsCount = User::query()
            ->where('role', 'student')
            ->whereHas('courses', fn ($q) => $q->where('teacher_id', $teacherId))
            ->count();

        $exercisesCount = Exercise::whereHas('course', fn ($q) => $q->where('teacher_id', $teacherId))->count();

        $marksCount = Mark::whereHas('exercise.course', fn ($q) => $q->where('teacher_id', $teacherId))->count();

        return view('teacher.dashboard', compact(
            'coursesCount',
            'enrolledStudentsCount',
            'exercisesCount',
            'marksCount',
        ));
    }

    /**
     * Display courses page.
     */
    public function courses(): View
    {
        $courses = Course::with(['materials', 'students'])
            ->where('teacher_id', auth()->id())
            ->get();
        return view('teacher.courses', compact('courses'));
    }

    public function storeMaterial(Request $request, Course $course)
    {
        if ($course->teacher_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'type'  => 'required|in:pdf,video,link,document',
            'url'   => 'nullable|url',
        ]);

        $course->materials()->create($request->only('title', 'type', 'url'));

        return back()->with('success', 'Ressource ajoutée avec succès !');
    }

    /**
     * Display students page.
     */
    public function students(): View
    {
        // Get all courses of this teacher with their enrolled students
        $courses = Course::with('students')->where('teacher_id', auth()->id())->get();
        return view('teacher.students', compact('courses'));
    }

    public function grades(): View
    {
        $courses = Course::with([
            'exercises.marks',
            'students' => fn ($q) => $q->orderBy('name'),
        ])
            ->where('teacher_id', auth()->id())
            ->get();
        return view('teacher.grades', compact('courses'));
    }

    public function storeExercise(Request $request, Course $course)
    {
        if ($course->teacher_id !== auth()->id()) abort(403);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|in:devoir,examen,tp,oral',
            'max_score' => 'required|numeric|min:1|max:100'
        ]);

        $course->exercises()->create([
            'title' => $request->title,
            'type' => $request->type,
            'max_score' => $request->max_score,
        ]);

        return back()->with('success', 'Nouvelle évaluation ajoutée avec succès.');
    }

    public function storeGrades(Request $request, \App\Models\Exercise $exercise)
    {
        if ($exercise->course->teacher_id !== auth()->id()) abort(403);

        $request->validate([
            'grades' => 'required|array',
            'grades.*.student_id' => 'required|exists:users,id',
            'grades.*.score' => 'nullable|numeric|min:0|max:20',
            'grades.*.comments' => 'nullable|string'
        ]);

        // Security check: ensure all student_ids are actually enrolled in the course
        $enrolledStudentIds = $exercise->course->students->pluck('id')->toArray();

        foreach ($request->grades as $gradeData) {
            if (!in_array($gradeData['student_id'], $enrolledStudentIds)) continue;

            if ($gradeData['score'] === null) {
                \App\Models\Mark::where('exercise_id', $exercise->id)
                    ->where('student_id', $gradeData['student_id'])
                    ->delete();
            } else {
                \App\Models\Mark::updateOrCreate(
                    ['exercise_id' => $exercise->id, 'student_id' => $gradeData['student_id']],
                    ['score' => $gradeData['score'], 'comments' => $gradeData['comments']]
                );
            }
        }

        return back()->with('success', 'Notes enregistrées avec succès !');
    }

    /**
     * Display schedule page.
     */
    public function schedule(): View
    {
        return view('teacher.schedule');
    }
}
