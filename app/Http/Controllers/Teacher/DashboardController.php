<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the teacher dashboard.
     */
    public function index(): View
    {
        return view('teacher.dashboard');
    }

    /**
     * Display courses page.
     */
    public function courses(): View
    {
        return view('teacher.courses');
    }

    /**
     * Display students page.
     */
    public function students(): View
    {
        return view('teacher.students');
    }

    /**
     * Display grades page.
     */
    public function grades(): View
    {
        return view('teacher.grades');
    }

    /**
     * Display schedule page.
     */
    public function schedule(): View
    {
        return view('teacher.schedule');
    }
}
