<?php

namespace App\Http\Controllers;

use App\Models\SchoolYear;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Grade;
use App\Models\Bulletin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SchoolYearController extends Controller
{
    // Message d'erreur pour l'accès non autorisé
    private const ERROR_ACCESS_DENIED = 'Vous n\'avez pas accès à cette année scolaire.';

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware(['role:admin']);
    }

    /**
     * Display a listing of the school years.
     */
    public function index()
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Filtrer les années scolaires par école
        $schoolYears = SchoolYear::where('school_id', $schoolId)
            ->orderBy('start_date', 'desc')
            ->get();

        $activeYear = SchoolYear::where('school_id', $schoolId)
            ->where('is_active', true)
            ->first();

        return view('school_years.index', compact('schoolYears', 'activeYear'));
    }

    /**
     * Show the form for creating a new school year.
     */
    public function create()
    {
        return view('school_years.create');
    }

    /**
     * Store a newly created school year in storage.
     */
    public function store(Request $request)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:school_years,name,NULL,id,school_id,'.$schoolId,
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        try {

            DB::beginTransaction();

            // If this year is active, deactivate all others in the same school
            if (isset($validated['is_active']) && $validated['is_active']) {
                SchoolYear::where('school_id', $schoolId)
                    ->where('is_active', true)
                    ->update(['is_active' => false]);
            }

            // Ajouter l'ID de l'école aux données validées
            $validated['school_id'] = $schoolId;

            $newSchoolYear = SchoolYear::create($validated);

            DB::commit();

            return redirect()->route('school_years.index')
                ->with('success', 'Année scolaire créée avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors de la création de l\'année scolaire: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified school year.
     */
    public function show(SchoolYear $schoolYear)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que l'année scolaire appartient à l'école de l'utilisateur
        if ($schoolYear->school_id != $schoolId) {
            return redirect()->route('school_years.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        $schoolYear->load(['schoolClasses', 'subjects', 'bulletins']);

        $stats = [
            'classes' => $schoolYear->schoolClasses()->count(),
            'subjects' => $schoolYear->subjects()->count(),
            'students' => SchoolClass::where('school_year_id', $schoolYear->id)->withCount('students')->get()->sum('students_count'),
            'bulletins' => $schoolYear->bulletins()->count(),
        ];

        return view('school_years.show', compact('schoolYear', 'stats'));
    }

    /**
     * Show the form for editing the specified school year.
     */
    public function edit(SchoolYear $schoolYear)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que l'année scolaire appartient à l'école de l'utilisateur
        if ($schoolYear->school_id != $schoolId) {
            return redirect()->route('school_years.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        return view('school_years.edit', compact('schoolYear'));
    }

    /**
     * Update the specified school year in storage.
     */
    public function update(Request $request, SchoolYear $schoolYear)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:school_years,name,'.$schoolYear->id.',id,school_id,'.$schoolId,
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        try {

            DB::beginTransaction();

            // If this year is active, deactivate all others in the same school
            if (isset($validated['is_active']) && $validated['is_active']) {
                SchoolYear::where('id', '!=', $schoolYear->id)
                    ->where('school_id', $schoolId)
                    ->where('is_active', true)
                    ->update(['is_active' => false]);
            }

            // Ajouter l'ID de l'école aux données validées
            $validated['school_id'] = $schoolId;

            $schoolYear->update($validated);

            DB::commit();

            return redirect()->route('school_years.index')
                ->with('success', 'Année scolaire mise à jour avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors de la mise à jour de l\'année scolaire: ' . $e->getMessage()]);
        }
    }

    /**
     * Archive the specified school year.
     */
    public function archive(SchoolYear $schoolYear)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que l'année scolaire appartient à l'école de l'utilisateur
        if ($schoolYear->school_id != $schoolId) {
            return redirect()->route('school_years.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        try {
            $schoolYear->archive();

            return redirect()->route('school_years.index')
                ->with('success', 'Année scolaire archivée avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Erreur lors de l\'archivage de l\'année scolaire: ' . $e->getMessage()]);
        }
    }

    /**
     * Activate the specified school year.
     */
    public function activate(SchoolYear $schoolYear)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que l'année scolaire appartient à l'école de l'utilisateur
        if ($schoolYear->school_id != $schoolId) {
            return redirect()->route('school_years.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        try {
            $schoolYear->activate();

            return redirect()->route('school_years.index')
                ->with('success', 'Année scolaire activée avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Erreur lors de l\'activation de l\'année scolaire: ' . $e->getMessage()]);
        }
    }

    /**
     * Clone the specified school year to create a new one.
     */
    public function clone(Request $request, SchoolYear $schoolYear)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        $validated = $request->validate([
            'new_name' => 'required|string|max:255|unique:school_years,name,NULL,id,school_id,'.$schoolId,
            'new_start_date' => 'required|date',
            'new_end_date' => 'required|date|after:new_start_date',
            'clone_classes' => 'boolean',
            'clone_subjects' => 'boolean',
        ]);

        try {

            DB::beginTransaction();

            // Create new school year
            $newSchoolYear = SchoolYear::create([
                'name' => $validated['new_name'],
                'start_date' => $validated['new_start_date'],
                'end_date' => $validated['new_end_date'],
                'description' => $schoolYear->description,
                'is_active' => false,
                'is_archived' => false,
                'school_id' => $schoolId,
            ]);

            // Clone classes if requested
            if (isset($validated['clone_classes']) && $validated['clone_classes']) {
                $classes = SchoolClass::where('school_year_id', $schoolYear->id)
                    ->where('school_id', $schoolId)
                    ->get();

                foreach ($classes as $class) {
                    $newClass = $class->replicate();
                    $newClass->school_year_id = $newSchoolYear->id;
                    $newClass->school_id = $schoolId;
                    $newClass->save();

                    // Clone subjects if requested
                    if (isset($validated['clone_subjects']) && $validated['clone_subjects']) {
                        $subjects = Subject::where('class_id', $class->id)
                            ->where('school_year_id', $schoolYear->id)
                            ->where('school_id', $schoolId)
                            ->get();

                        foreach ($subjects as $subject) {
                            $newSubject = $subject->replicate();
                            $newSubject->class_id = $newClass->id;
                            $newSubject->school_year_id = $newSchoolYear->id;
                            $newSubject->school_id = $schoolId;
                            $newSubject->save();
                        }
                    }
                }
            }

            DB::commit();

            return redirect()->route('school_years.index')
                ->with('success', 'Année scolaire clonée avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur lors du clonage de l\'année scolaire: ' . $e->getMessage()]);
        }
    }
}
