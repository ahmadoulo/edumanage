<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Guardian;
use App\Models\Payment;
use App\Models\Transport;
use App\Models\Grade;
use App\Models\Absence;
use App\Models\Event;
use App\Models\SchoolYear;
use App\Models\EducationalLevel;
use App\Models\Timetable;

class SchoolScopeServiceProvider extends ServiceProvider
{
    /**
     * Liste des modèles qui doivent être filtrés par école
     */
    protected $models = [
        Student::class,
        Teacher::class,
        SchoolClass::class,
        Subject::class,
        Guardian::class,
        Payment::class,
        Transport::class,
        Grade::class,
        Absence::class,
        Event::class,
        SchoolYear::class,
        EducationalLevel::class,
        Timetable::class,
    ];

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
            // Ajouter un scope global à tous les modèles concernés
            foreach ($this->models as $model) {
                // Vérifier si la table existe et si elle a une colonne school_id
                if (Schema::hasTable((new $model)->getTable()) &&
                    Schema::hasColumn((new $model)->getTable(), 'school_id')) {

                    $model::addGlobalScope('school', function (Builder $builder) {
                        // Ne pas appliquer le filtre pour les utilisateurs SaaS Owner
                        if (Auth::check() && Auth::user()->isSaasOwner()) {
                            return $builder;
                        }

                        // Appliquer le filtre d'école si l'ID de l'école est disponible
                        if (app()->has('school_id')) {
                            return $builder->where('school_id', app('school_id'));
                        }

                        // Si l'utilisateur est connecté et a une école, filtrer par cette école
                        if (Auth::check() && Auth::user()->school) {
                            return $builder->where('school_id', Auth::user()->school->id);
                        }

                        return $builder;
                    });
                }
            }
        } catch (\Exception $e) {
            // Log the error but don't crash the application
            \Log::error('SchoolScopeServiceProvider error: ' . $e->getMessage());
        }
    }
}
