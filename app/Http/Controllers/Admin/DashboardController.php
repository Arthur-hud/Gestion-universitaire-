<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(): View
    {
        $stats = [
            'total_students' => User::where('role', 'student')->count(),
            'total_teachers' => User::where('role', 'teacher')->count(),
            'total_admins'   => User::where('role', 'admin')->count(),
            'total_users'    => User::count(),
        ];

        $recent_users = User::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_users'));
    }

    /**
     * Display users management page.
     */
    public function users(): View
    {
        $users = User::paginate(20);
        return view('admin.users', compact('users'));
    }

    /**
     * Display formations management page.
     */
    public function formations(): View
    {
        $formations = \App\Models\Formation::paginate(20);
        return view('admin.formations', compact('formations'));
    }

    /**
     * Display schedule management page.
     */
    public function schedule(): View
    {
        return view('admin.schedule');
    }

    /**
     * Display settings page.
     */
    public function settings(): View
    {
        return view('admin.settings');
    }
}
