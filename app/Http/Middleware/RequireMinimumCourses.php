<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireMinimumCourses
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->role === 'student') {
            if ($user->courses()->count() < 5) {
                // If they are strictly on the enrollment page, allow access
                if ($request->routeIs('student.courses') || $request->routeIs('student.courses.enroll')) {
                    return $next($request);
                }
                
                return redirect()->route('student.courses')->with('error', 'Inscription Obligatoire : Vous devez être inscrit à au moins 5 cours pour accéder à votre espace personnel.');
            }
        }

        return $next($request);
    }
}
