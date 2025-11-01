<?php

namespace App\Http\Middleware;

use App\Models\SchoolYear;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetActiveSchoolYear
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get active school year
        $activeSchoolYear = SchoolYear::where('is_active', true)->first();
        
        // Share active school year with all views
        view()->share('activeSchoolYear', $activeSchoolYear);
        
        // Store active school year in session
        if ($activeSchoolYear) {
            session(['active_school_year_id' => $activeSchoolYear->id]);
        }
        
        return $next($request);
    }
}
