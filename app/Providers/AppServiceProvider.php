<?php

namespace App\Providers;

use App\Helpers\SubjectHelper;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Enregistrer le helper de matières comme singleton
        $this->app->singleton(SubjectHelper::class, function () {
            return new SubjectHelper();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Disable Vite in test environment to avoid manifest errors
        if ($this->app->environment('testing')) {
            \Illuminate\Support\Facades\Blade::directive('vite', function () {
                return '';
            });
        }
    }
}
