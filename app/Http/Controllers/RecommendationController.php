<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Grade;
use App\Models\Guardian;
use App\Models\Subject;
use App\Models\Recommendation;
use App\Models\SchoolYear;
use App\Services\OpenAIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RecommendationController extends Controller
{
    protected $openAIService;

    public function __construct(OpenAIService $openAIService)
    {
        $this->middleware(['auth']);
        $this->middleware(['role:admin|teacher|student|guardian']);
        $this->openAIService = $openAIService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $student = null;
        $students = collect();

        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        if ($user->hasRole('student')) {
            $student = Student::where('user_id', $user->id)->first();
            $students = collect([$student]);
        } elseif ($user->hasRole('guardian')) {
            $guardian = Guardian::where('user_id', $user->id)->first();
            $students = $guardian ? $guardian->students : collect();

            if ($students->count() > 0) {
                $student = $students->first();
            }
        } elseif ($user->hasRole('admin') || $user->hasRole('teacher')) {
            // For admin and teachers, show all students in their school
            $students = Student::where('school_id', $schoolId)->get();

            if ($students->count() > 0) {
                $student = $students->first();
            }
        }

        // Get recommendations for the selected student
        $recommendations = collect();
        if ($student) {
            $recommendations = Recommendation::with(['subject', 'student'])
                ->where('student_id', $student->id)
                ->where('school_id', $schoolId)
                ->latest()
                ->get();
        }

        // Get subjects for filtering
        $subjects = Subject::where('school_id', $schoolId)->get();

        return view('recommendations.index', compact('student', 'students', 'recommendations', 'subjects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        $students = Student::where('school_id', $schoolId)->get();
        $subjects = Subject::where('school_id', $schoolId)->get();

        return view('recommendations.create', compact('students', 'subjects'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'nullable|exists:subjects,id',
            'generate_ai' => 'nullable|boolean',
        ]);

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

        $student = Student::findOrFail($validated['student_id']);
        $subject = isset($validated['subject_id']) ? Subject::findOrFail($validated['subject_id']) : null;

        // Check if we should generate AI recommendations
        if (isset($validated['generate_ai']) && $validated['generate_ai']) {
            try {
                // Generate recommendations using OpenAI
                $aiRecommendations = $this->openAIService->generateRecommendations($student, $subject);

                // Save recommendations to database
                foreach ($aiRecommendations as $recData) {
                    Recommendation::create($recData);
                }

                return redirect()->route('recommendations.index', ['student_id' => $student->id])
                    ->with('success', 'Recommandations générées avec succès.');
            } catch (\Exception $e) {
                Log::error('Error generating AI recommendations: ' . $e->getMessage());
                return back()->withErrors(['error' => 'Erreur lors de la génération des recommandations: ' . $e->getMessage()]);
            }
        } else {
            // Manual recommendation
            $validated = $request->validate([
                'student_id' => 'required|exists:students,id',
                'subject_id' => 'nullable|exists:subjects,id',
                'type' => 'required|string',
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'content' => 'nullable|string',
            ]);

            Recommendation::create([
                'student_id' => $validated['student_id'],
                'subject_id' => $validated['subject_id'] ?? null,
                'school_id' => $schoolId,
                'school_year_id' => $activeYear ? $activeYear->id : null,
                'type' => $validated['type'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'content' => $validated['content'] ?? null,
                'is_ai_generated' => false,
            ]);

            return redirect()->route('recommendations.index', ['student_id' => $student->id])
                ->with('success', 'Recommandation ajoutée avec succès.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $recommendation = Recommendation::with(['student', 'subject'])->findOrFail($id);
        $student = $recommendation->student;

        // Check authorization
        $user = Auth::user();
        if ($user->hasRole('student') && $student->user_id != $user->id) {
            abort(403, 'Unauthorized action.');
        }

        if ($user->hasRole('guardian')) {
            $guardian = Guardian::where('user_id', $user->id)->first();
            $wardIds = $guardian ? $guardian->students->pluck('id')->toArray() : [];
            if (!in_array($student->id, $wardIds)) {
                abort(403, 'Unauthorized action.');
            }
        }

        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Check if recommendation belongs to the user's school
        if ($recommendation->school_id != $schoolId) {
            abort(403, 'Unauthorized action.');
        }

        return view('recommendations.show', compact('recommendation', 'student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $recommendation = Recommendation::findOrFail($id);
        $student = $recommendation->student;

        // Check authorization
        $user = Auth::user();
        if (!$user->hasRole('admin') && !$user->hasRole('teacher')) {
            abort(403, 'Unauthorized action.');
        }

        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Check if recommendation belongs to the user's school
        if ($recommendation->school_id != $schoolId) {
            abort(403, 'Unauthorized action.');
        }

        $subjects = Subject::where('school_id', $schoolId)->get();

        return view('recommendations.edit', compact('recommendation', 'student', 'subjects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $recommendation = Recommendation::findOrFail($id);

        // Check authorization
        $user = Auth::user();
        if (!$user->hasRole('admin') && !$user->hasRole('teacher')) {
            abort(403, 'Unauthorized action.');
        }

        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Check if recommendation belongs to the user's school
        if ($recommendation->school_id != $schoolId) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'subject_id' => 'nullable|exists:subjects,id',
            'type' => 'required|string',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'content' => 'nullable|string',
        ]);

        $recommendation->update([
            'subject_id' => $validated['subject_id'] ?? null,
            'type' => $validated['type'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'content' => $validated['content'] ?? null,
        ]);

        return redirect()->route('recommendations.show', $recommendation->id)
            ->with('success', 'Recommandation mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $recommendation = Recommendation::findOrFail($id);
        $studentId = $recommendation->student_id;

        // Check authorization
        $user = Auth::user();
        if (!$user->hasRole('admin') && !$user->hasRole('teacher')) {
            abort(403, 'Unauthorized action.');
        }

        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Check if recommendation belongs to the user's school
        if ($recommendation->school_id != $schoolId) {
            abort(403, 'Unauthorized action.');
        }

        $recommendation->delete();

        return redirect()->route('recommendations.index', ['student_id' => $studentId])
            ->with('success', 'Recommandation supprimée avec succès.');
    }

    /**
     * Mark a recommendation as completed.
     */
    public function markAsCompleted(string $id)
    {
        $recommendation = Recommendation::findOrFail($id);
        $student = $recommendation->student;

        // Check authorization
        $user = Auth::user();
        if ($user->hasRole('student') && $student->user_id != $user->id) {
            abort(403, 'Unauthorized action.');
        }

        if ($user->hasRole('guardian')) {
            $guardian = Guardian::where('user_id', $user->id)->first();
            $wardIds = $guardian ? $guardian->students->pluck('id')->toArray() : [];
            if (!in_array($student->id, $wardIds)) {
                abort(403, 'Unauthorized action.');
            }
        }

        $recommendation->markAsCompleted();

        return redirect()->back()->with('success', 'Recommandation marquée comme terminée.');
    }

    /**
     * Mark a recommendation as not completed.
     */
    public function markAsNotCompleted(string $id)
    {
        $recommendation = Recommendation::findOrFail($id);
        $student = $recommendation->student;

        // Check authorization
        $user = Auth::user();
        if ($user->hasRole('student') && $student->user_id != $user->id) {
            abort(403, 'Unauthorized action.');
        }

        if ($user->hasRole('guardian')) {
            $guardian = Guardian::where('user_id', $user->id)->first();
            $wardIds = $guardian ? $guardian->students->pluck('id')->toArray() : [];
            if (!in_array($student->id, $wardIds)) {
                abort(403, 'Unauthorized action.');
            }
        }

        $recommendation->markAsNotCompleted();

        return redirect()->back()->with('success', 'Recommandation marquée comme non terminée.');
    }

    /**
     * Generate AI recommendations for a student.
     */
    public function generateAI(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'nullable|exists:subjects,id',
        ]);

        $student = Student::findOrFail($validated['student_id']);
        $subject = isset($validated['subject_id']) ? Subject::findOrFail($validated['subject_id']) : null;

        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        try {
            // Generate recommendations using OpenAI
            $aiRecommendations = $this->openAIService->generateRecommendations($student, $subject);

            // Save recommendations to database
            foreach ($aiRecommendations as $recData) {
                Recommendation::create($recData);
            }

            return redirect()->route('recommendations.index', ['student_id' => $student->id])
                ->with('success', 'Recommandations générées avec succès.');
        } catch (\Exception $e) {
            Log::error('Error generating AI recommendations: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Erreur lors de la génération des recommandations: ' . $e->getMessage()]);
        }
    }
}
