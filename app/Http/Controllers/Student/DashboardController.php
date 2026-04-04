<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the student dashboard.
     */
    public function index(): View
    {
        return view('student.dashboard');
    }

    /**
     * Display courses page.
     */
    public function courses(): View
    {
        return view('student.courses');
    }

    /**
     * Display grades page.
     */
    public function grades(): View
    {
        return view('student.grades');
    }

    /**
     * Display schedule page.
     */
    public function schedule(): View
    {
        return view('student.schedule');
    }

    /**
     * Display documents page.
     */
    public function documents(): View
    {
        return view('student.documents');
    }
}
