<?php

namespace App\Helpers;

/**
 * Classe d'aide pour les fonctions liées aux matières scolaires
 */
class SubjectHelper
{
    /**
     * Associe une icône Font Awesome à une matière
     *
     * @param string $subjectName Nom de la matière
     * @return string Classe Font Awesome pour l'icône
     */
    public static function getSubjectIcon($subjectName)
    {
        $subjectMap = [
            'Mathématiques' => 'fa-calculator',
            'Français' => 'fa-book',
            'Anglais' => 'fa-language',
            'Histoire' => 'fa-landmark',
            'Géographie' => 'fa-globe-europe',
            'Physique' => 'fa-atom',
            'Chimie' => 'fa-flask',
            'SVT' => 'fa-leaf',
            'Technologie' => 'fa-microchip',
            'EPS' => 'fa-running',
            'Arts Plastiques' => 'fa-palette',
            'Musique' => 'fa-music',
            'Philosophie' => 'fa-brain',
            'Économie' => 'fa-chart-line',
            'Informatique' => 'fa-laptop-code'
        ];
        
        // Recherche partielle dans les clés
        foreach ($subjectMap as $key => $icon) {
            if (stripos($subjectName, $key) !== false) {
                return $icon;
            }
        }
        
        // Icône par défaut
        return 'fa-book-open';
    }
    
    /**
     * Détermine la classe CSS pour l'icône d'une matière
     *
     * @param string $subjectName Nom de la matière
     * @return string Classe CSS pour l'icône
     */
    public static function getSubjectIconClass($subjectName)
    {
        $subjectMap = [
            'Mathématiques' => 'subject-icon-math',
            'Français' => 'subject-icon-french',
            'Anglais' => 'subject-icon-english',
            'Histoire' => 'subject-icon-history',
            'Géographie' => 'subject-icon-history',
            'Physique' => 'subject-icon-physics',
            'Chimie' => 'subject-icon-physics',
            'SVT' => 'subject-icon-biology',
            'Technologie' => 'subject-icon-technology',
            'EPS' => 'subject-icon-sport',
            'Arts Plastiques' => 'subject-icon-art',
            'Musique' => 'subject-icon-music',
            'Philosophie' => 'subject-icon-philosophy',
            'Économie' => 'subject-icon-economics',
            'Informatique' => 'subject-icon-computer'
        ];
        
        // Recherche partielle dans les clés
        foreach ($subjectMap as $key => $className) {
            if (stripos($subjectName, $key) !== false) {
                return $className;
            }
        }
        
        // Classe par défaut
        return 'subject-icon-default';
    }
    
    /**
     * Détermine le niveau de performance basé sur une note
     *
     * @param float $grade Note de l'élève
     * @return string Description du niveau
     */
    public static function getPerformanceLevel($grade)
    {
        if ($grade >= 15) {
            return 'Excellent';
        } elseif ($grade >= 12) {
            return 'Bien';
        } elseif ($grade >= 10) {
            return 'Moyen';
        } else {
            return 'À améliorer';
        }
    }
    
    /**
     * Détermine la classe CSS pour le badge de niveau
     *
     * @param float $grade Note de l'élève
     * @return string Classe CSS pour le badge
     */
    public static function getPerformanceBadgeClass($grade)
    {
        if ($grade >= 15) {
            return 'level-excellent';
        } elseif ($grade >= 12) {
            return 'level-good';
        } elseif ($grade >= 10) {
            return 'level-average';
        } else {
            return 'level-needs-work';
        }
    }
}
