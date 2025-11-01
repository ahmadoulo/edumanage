<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;
use App\Helpers\SubjectHelper;

/**
 * Façade pour les fonctions d'aide liées aux matières
 * 
 * @method static string getSubjectIcon(string $subjectName)
 * @method static string getSubjectIconClass(string $subjectName)
 * @method static string getPerformanceLevel(float $grade)
 * @method static string getPerformanceBadgeClass(float $grade)
 */
class Subject extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return SubjectHelper::class;
    }
}
