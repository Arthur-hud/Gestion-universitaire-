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

    public function users(): View
    {
        $users = User::orderBy('role')->paginate(20);
        $formations = \App\Models\Formation::all();
        return view('admin.users', compact('users', 'formations'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'role' => 'required|in:admin,teacher,student'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => $request->role,
        ]);

        return back()->with('success', 'Utilisateur ajouté avec succès.');
    }

    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas vous supprimer vous-même.');
        }
        $user->delete();
        return back()->with('success', 'Utilisateur supprimé.');
    }

    public function assignCourse(Request $request, User $user)
    {
        if ($user->role !== 'teacher') abort(403);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:courses',
            'description' => 'nullable|string',
            'formation_id' => 'required|exists:formations,id'
        ]);

        \App\Models\Course::create([
            'teacher_id' => $user->id,
            'formation_id' => $request->formation_id,
            'name' => $request->name,
            'code' => $request->code,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Nouveau cours assigné à l\'enseignant.');
    }

    public function teacherCourses(User $user)
    {
        if ($user->role !== 'teacher') abort(403);
        
        $courses = \App\Models\Course::with(['materials', 'students'])
            ->where('teacher_id', $user->id)
            ->get();
            
        return view('admin.teacher_courses', compact('courses', 'user'));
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

    public function updateScolarite(Request $request, User $user)
    {
        if ($user->role !== 'student') abort(403);

        $request->validate([
            'montant_total' => 'required|numeric|min:0',
            'montant_paye'  => 'required|numeric|min:0',
            'statut'        => 'required|in:non_paye,tranche_1,tranche_2,totalite',
            'info_ecole'    => 'nullable|string'
        ]);

        \App\Models\Scolarite::updateOrCreate(
            ['student_id' => $user->id],
            $request->only('montant_total', 'montant_paye', 'statut', 'info_ecole')
        );

        return back()->with('success', 'Informations de scolarité mises à jour.');
    }

    public function updateCourseSchedule(Request $request, \App\Models\Course $course)
    {
        $request->validate([
            'day_of_week' => 'required|in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi',
            'start_time'  => 'required',
            'end_time'    => 'required|after:start_time',
            'color'       => 'required'
        ]);

        $course->update($request->only('day_of_week', 'start_time', 'end_time', 'color'));

        return back()->with('success', 'Emploi du temps mis à jour pour le cours : ' . $course->name);
    }

    /**
     * Display settings page.
     */
    public function settings(): View
    {
        return view('admin.settings');
    }
}
