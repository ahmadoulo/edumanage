<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Models\SchoolYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubjectController extends Controller
{
    // Message d'erreur pour l'accès non autorisé
    private const ERROR_ACCESS_DENIED = 'Vous n\'avez pas accès à cette matière.';

    public function __construct()
    {
        $this->middleware(['role:admin|teacher'])->except(['index', 'show']);
    }

    public function index()
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Filtrer les matières par école
        $subjects = Subject::with(['schoolClass', 'teacher'])
            ->where('school_id', $schoolId)
            ->paginate(10);

        return view('subjects.index', compact('subjects'));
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

        // Filtrer les classes et les enseignants par école
        $classes = SchoolClass::where('school_id', $schoolId)->get();
        $teachers = Teacher::where('school_id', $schoolId)->get();

        // Récupérer l'année scolaire active pour cette école
        $activeYear = SchoolYear::where('is_active', true)
            ->where('school_id', $schoolId)
            ->first();

        return view('subjects.create', compact('classes', 'teachers', 'activeYear', 'schoolId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'coefficient' => 'required|numeric|min:0.1|max:10',
            'class_id' => 'required|exists:school_classes,id',
            'teacher_id' => 'nullable|exists:teachers,id',
        ]);

        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            // Récupérer l'année scolaire active pour cette école
            $activeYear = SchoolYear::where('is_active', true)
                ->where('school_id', $schoolId)
                ->first();

            // Ajouter l'ID de l'école et l'ID de l'année scolaire aux données validées
            $validated['school_id'] = $schoolId;
            if ($activeYear) {
                $validated['school_year_id'] = $activeYear->id;
            }

            Subject::create($validated);
            return redirect()->route('subjects.index')->with('success', 'Matière créée avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la création de la matière : ' . $e->getMessage()]);
        }
    }

    public function show(Subject $subject)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que la matière appartient à l'école de l'utilisateur
        if ($subject->school_id != $schoolId) {
            return redirect()->route('subjects.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        $subject->load(['schoolClass', 'teacher']);
        return view('subjects.show', compact('subject'));
    }

    public function edit(Subject $subject)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que la matière appartient à l'école de l'utilisateur
        if ($subject->school_id != $schoolId) {
            return redirect()->route('subjects.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        // Filtrer les classes et les enseignants par école
        $classes = SchoolClass::where('school_id', $schoolId)->get();
        $teachers = Teacher::where('school_id', $schoolId)->get();

        return view('subjects.edit', compact('subject', 'classes', 'teachers', 'schoolId'));
    }

    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'coefficient' => 'required|numeric|min:0.1|max:10',
            'class_id' => 'required|exists:school_classes,id',
            'teacher_id' => 'nullable|exists:teachers,id',
        ]);

        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            // Vérifier que la matière appartient à l'école de l'utilisateur
            if ($subject->school_id != $schoolId) {
                return redirect()->route('subjects.index')
                    ->with('error', self::ERROR_ACCESS_DENIED);
            }

            // Ajouter l'ID de l'école aux données validées
            $validated['school_id'] = $schoolId;

            $subject->update($validated);
            return redirect()->route('subjects.index')->with('success', 'Matière mise à jour avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la mise à jour de la matière : ' . $e->getMessage()]);
        }
    }

    public function destroy(Subject $subject)
    {
        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            // Vérifier que la matière appartient à l'école de l'utilisateur
            if ($subject->school_id != $schoolId) {
                return redirect()->route('subjects.index')
                    ->with('error', self::ERROR_ACCESS_DENIED);
            }

            $subject->delete();
            return redirect()->route('subjects.index')->with('success', 'Matière supprimée avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la suppression de la matière : ' . $e->getMessage()]);
        }
    }
}
