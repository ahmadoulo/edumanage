<?php

namespace App\Providers;

use App\Models\SchoolYear;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Session;

class SchoolYearServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Skip database checks in development environment
        if (app()->environment('local') && !config('database.connections.mysql.database')) {
            return;
        }

        try {
            // Share active school year with all views
            View::composer('*', function ($view) {
                $activeSchoolYear = SchoolYear::where('is_active', true)->first();
                $view->with('activeSchoolYear', $activeSchoolYear);

                if ($activeSchoolYear) {
                    Session::put('active_school_year_id', $activeSchoolYear->id);
                }
            });
        } catch (\Exception $e) {
            // Log the error but don't crash the application
            \Log::error('SchoolYearServiceProvider error: ' . $e->getMessage());
        }
    }
}
