<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\EducationalLevel;
use App\Models\SchoolYear;
use App\Models\Teacher;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SchoolClassController extends Controller
{
    // Message d'erreur pour l'accès non autorisé
    private const ERROR_ACCESS_DENIED = 'Vous n\'avez pas accès à cette classe.';

    public function __construct()
    {
        $this->middleware(['role:admin'])->except(['index', 'show', 'assignStudents', 'updateStudents']);
    }

    public function index(Request $request)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Récupérer l'année scolaire active et toutes les années scolaires pour cette école
        $activeYear = SchoolYear::where('is_active', true)
            ->where('school_id', $schoolId)
            ->first();
        $schoolYears = SchoolYear::where('school_id', $schoolId)
            ->orderBy('start_date', 'desc')
            ->get();
        $selectedYearId = null;

        // Vérifier si l'utilisateur est un administrateur
        $isAdmin = request()->user() && request()->user()->hasRole('admin');

        // Pour les administrateurs, permettre de filtrer par année scolaire
        if ($isAdmin) {
            $selectedYearId = $request->input('school_year_id', $activeYear?->id);

            if ($selectedYearId) {
                $classes = SchoolClass::with(['educationalLevel', 'schoolYear', 'students'])
                    ->where('school_year_id', $selectedYearId)
                    ->where('school_id', $schoolId)
                    ->paginate(10)
                    ->appends(['school_year_id' => $selectedYearId]);
            } else {
                $classes = SchoolClass::with(['educationalLevel', 'schoolYear', 'students'])
                    ->where('school_id', $schoolId)
                    ->paginate(10);
            }
        } else {
            // Pour les autres utilisateurs, montrer uniquement les classes de l'année active
            if ($activeYear) {
                $classes = SchoolClass::with(['educationalLevel', 'schoolYear', 'students'])
                    ->where('school_year_id', $activeYear->id)
                    ->where('school_id', $schoolId)
                    ->paginate(10);
                $selectedYearId = $activeYear->id;
            } else {
                $classes = SchoolClass::with(['educationalLevel', 'schoolYear', 'students'])
                    ->where('school_id', $schoolId)
                    ->paginate(10);
            }
        }

        return view('school_classes.index', compact('classes', 'activeYear', 'schoolYears', 'selectedYearId'));
    }

    public function create()
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Filtrer les niveaux éducatifs et les enseignants par école
        $levels = EducationalLevel::where('school_id', $schoolId)->get();
        $teachers = Teacher::where('school_id', $schoolId)->get();

        // Récupérer l'année scolaire active pour cette école
        $activeYear = SchoolYear::where('is_active', true)
            ->where('school_id', $schoolId)
            ->first();

        return view('school_classes.create', compact('levels', 'teachers', 'activeYear'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'educational_level_id' => 'required|exists:educational_levels,id',
            'description' => 'nullable|string',
            'teacher_ids' => 'nullable|array',
            'teacher_ids.*' => 'exists:teachers,id',
        ]);

        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            // Get active school year for this school
            $activeYear = SchoolYear::where('is_active', true)
                ->where('school_id', $schoolId)
                ->first();

            if ($activeYear) {
                $validated['school_year_id'] = $activeYear->id;
            }

            // Ajouter l'ID de l'école aux données validées
            $validated['school_id'] = $schoolId;

            $class = SchoolClass::create($validated);

            if (!empty($validated['teacher_ids'])) {
                $class->teachers()->sync($validated['teacher_ids']);
            }

            return redirect()->route('school_classes.index')->with('success', 'Classe créée avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la création de la classe : ' . $e->getMessage()]);
        }
    }

    public function show(SchoolClass $schoolClass)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que la classe appartient à l'école de l'utilisateur
        if ($schoolClass->school_id != $schoolId) {
            return redirect()->route('school_classes.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        $schoolClass->load(['educationalLevel', 'teachers', 'students']);
        return view('school_classes.show', compact('schoolClass'));
    }

    public function edit(SchoolClass $schoolClass)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que la classe appartient à l'école de l'utilisateur
        if ($schoolClass->school_id != $schoolId) {
            return redirect()->route('school_classes.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        // Filtrer les niveaux éducatifs et les enseignants par école
        $levels = EducationalLevel::where('school_id', $schoolId)->get();
        $teachers = Teacher::where('school_id', $schoolId)->get();

        return view('school_classes.edit', compact('schoolClass', 'levels', 'teachers'));
    }

    public function update(Request $request, SchoolClass $schoolClass)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'educational_level_id' => 'required|exists:educational_levels,id',
            'description' => 'nullable|string',
            'teacher_ids' => 'nullable|array',
            'teacher_ids.*' => 'exists:teachers,id',
        ]);

        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            // Vérifier que la classe appartient à l'école de l'utilisateur
            if ($schoolClass->school_id != $schoolId) {
                return redirect()->route('school_classes.index')
                    ->with('error', self::ERROR_ACCESS_DENIED);
            }

            // Ajouter l'ID de l'école aux données validées
            $validated['school_id'] = $schoolId;

            $schoolClass->update($validated);
            $schoolClass->teachers()->sync($validated['teacher_ids'] ?? []);
            return redirect()->route('school_classes.index')->with('success', 'Classe mise à jour avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la mise à jour de la classe : ' . $e->getMessage()]);
        }
    }

    public function destroy(SchoolClass $schoolClass)
    {
        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            // Vérifier que la classe appartient à l'école de l'utilisateur
            if ($schoolClass->school_id != $schoolId) {
                return redirect()->route('school_classes.index')
                    ->with('error', self::ERROR_ACCESS_DENIED);
            }

            $schoolClass->delete();
            return redirect()->route('school_classes.index')->with('success', 'Classe supprimée avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la suppression de la classe : ' . $e->getMessage()]);
        }
    }

    /**
     * Show the form to assign students to a class
     */
    public function assignStudents(SchoolClass $schoolClass)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que la classe appartient à l'école de l'utilisateur
        if ($schoolClass->school_id != $schoolId) {
            return redirect()->route('school_classes.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        // Récupérer tous les étudiants de l'école qui ne sont pas déjà dans cette classe
        $assignedStudentIds = $schoolClass->students->pluck('id')->toArray();

        $availableStudents = Student::where('school_id', $schoolId)
            ->whereNotIn('id', $assignedStudentIds)
            ->get();

        return view('school_classes.assign_students', compact('schoolClass', 'availableStudents'));
    }

    /**
     * Update the students assigned to a class
     */
    public function updateStudents(Request $request, SchoolClass $schoolClass)
    {
        $validated = $request->validate([
            'student_ids' => 'nullable|array',
            'student_ids.*' => 'exists:students,id',
        ]);

        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            // Vérifier que la classe appartient à l'école de l'utilisateur
            if ($schoolClass->school_id != $schoolId) {
                return redirect()->route('school_classes.index')
                    ->with('error', self::ERROR_ACCESS_DENIED);
            }

            // Mettre à jour la classe des étudiants sélectionnés
            if (!empty($validated['student_ids'])) {
                foreach ($validated['student_ids'] as $studentId) {
                    $student = Student::find($studentId);
                    if ($student && $student->school_id == $schoolId) {
                        $student->update(['class_id' => $schoolClass->id]);
                    }
                }
            }

            return redirect()->route('school_classes.show', $schoolClass)
                ->with('success', 'Élèves assignés à la classe avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de l\'assignation des élèves : ' . $e->getMessage()]);
        }
    }
}
