<?php

namespace App\Http\Controllers;

use App\Models\Bulletin;
use App\Models\BulletinDetail;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Models\Guardian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class BulletinController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role:admin|teacher|student|guardian']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('student')) {
            // If the user is a student, show only their bulletins
            $student = Student::where('user_id', $user->id)->first();
            $bulletins = Bulletin::with(['student', 'schoolClass'])
                ->where('student_id', $student ? $student->id : 0)
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        } elseif ($user->hasRole('guardian')) {
            // If the user is a guardian, show only their wards' bulletins
            $guardian = Guardian::where('user_id', $user->id)->first();
            $wardIds = $guardian ? $guardian->students->pluck('id')->toArray() : [];
            $bulletins = Bulletin::with(['student', 'schoolClass'])
                ->whereIn('student_id', $wardIds)
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        } elseif ($user->hasRole('teacher')) {
            // If the user is a teacher, show bulletins for classes they teach
            $teacher = Teacher::where('user_id', $user->id)->first();
            $classIds = $teacher ? $teacher->classes->pluck('id')->toArray() : [];
            $bulletins = Bulletin::with(['student', 'schoolClass'])
                ->whereIn('class_id', $classIds)
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        } else {
            // For admin, show all bulletins
            $bulletins = Bulletin::with(['student', 'schoolClass'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        }

        return view('bulletins.index', compact('bulletins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = Student::all();
        $classes = SchoolClass::all();

        return view('bulletins.create', compact('students', 'classes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'class_id' => 'required|exists:school_classes,id',
            'term' => 'required|string|in:First,Second,Third,Annual',
            'academic_year' => 'required|string',
            'issue_date' => 'required|date',
        ]);

        // Set default issue date to today if not provided
        if (!isset($validated['issue_date'])) {
            $validated['issue_date'] = now()->format('Y-m-d');
        }

        try {
            // Create the bulletin
            $bulletin = Bulletin::create($validated);

            // Get all subjects for the class
            $subjects = Subject::where('class_id', $validated['class_id'])->get();

            // Get all grades for the student in these subjects
            foreach ($subjects as $subject) {
                $grade = Grade::where('student_id', $validated['student_id'])
                    ->where('subject_id', $subject->id)
                    ->orderBy('date', 'desc')
                    ->first();

                if ($grade) {
                    // Calculate weighted grade
                    $weightedGrade = $grade->grade * $subject->coefficient;

                    // Create bulletin detail
                    BulletinDetail::create([
                        'bulletin_id' => $bulletin->id,
                        'subject_id' => $subject->id,
                        'grade' => $grade->grade,
                        'coefficient' => $subject->coefficient,
                        'weighted_grade' => $weightedGrade,
                    ]);
                }
            }

            // Calculate average
            $this->calculateAverage($bulletin);

            return redirect()->route('bulletins.show', $bulletin)
                ->with('success', 'Bulletin créé avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la création du bulletin : ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Bulletin $bulletin)
    {
        $bulletin->load(['student', 'schoolClass', 'details.subject']);

        return view('bulletins.show', compact('bulletin'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bulletin $bulletin)
    {
        $bulletin->load(['student', 'schoolClass', 'details.subject']);
        $students = Student::all();
        $classes = SchoolClass::all();

        return view('bulletins.edit', compact('bulletin', 'students', 'classes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Bulletin $bulletin)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'class_id' => 'required|exists:school_classes,id',
            'term' => 'required|string|in:First,Second,Third,Annual',
            'academic_year' => 'required|string',
            'issue_date' => 'required|date',
            'teacher_comment' => 'nullable|string',
            'principal_comment' => 'nullable|string',
        ]);

        try {
            $bulletin->update($validated);

            // Update details if needed
            if ($request->has('details')) {
                foreach ($request->details as $id => $detail) {
                    $bulletinDetail = BulletinDetail::find($id);
                    if ($bulletinDetail && $bulletinDetail->bulletin_id == $bulletin->id) {
                        $bulletinDetail->update([
                            'grade' => $detail['grade'],
                            'teacher_comment' => $detail['teacher_comment'] ?? null,
                        ]);

                        // Recalculate weighted grade
                        $bulletinDetail->weighted_grade = $bulletinDetail->grade * $bulletinDetail->coefficient;
                        $bulletinDetail->save();
                    }
                }
            }

            // Recalculate average
            $this->calculateAverage($bulletin);

            return redirect()->route('bulletins.show', $bulletin)
                ->with('success', 'Bulletin mis à jour avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la mise à jour du bulletin : ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bulletin $bulletin)
    {
        try {
            $bulletin->details()->delete();
            $bulletin->delete();
            return redirect()->route('bulletins.index')
                ->with('success', 'Bulletin supprimé avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la suppression du bulletin : ' . $e->getMessage()]);
        }
    }

    /**
     * Generate PDF for the bulletin
     */
    public function generatePdf(Bulletin $bulletin)
    {
        $bulletin->load(['student', 'schoolClass', 'details.subject']);

        $pdf = PDF::loadView('bulletins.pdf', compact('bulletin'));

        return $pdf->download('bulletin_' . $bulletin->student->last_name . '_' . $bulletin->term . '.pdf');
    }

    /**
     * Generate AI comment for the bulletin
     */
    public function generateAiComment(Bulletin $bulletin)
    {
        $bulletin->load(['student', 'schoolClass', 'details.subject']);

        // Prepare data for OpenAI
        $studentName = $bulletin->student->first_name . ' ' . $bulletin->student->last_name;
        $className = $bulletin->schoolClass->name;
        $average = $bulletin->average;
        $term = $bulletin->term;
        $academicYear = $bulletin->academic_year;

        $subjectsData = [];
        foreach ($bulletin->details as $detail) {
            $subjectsData[] = [
                'subject' => $detail->subject->name,
                'grade' => $detail->grade,
                'coefficient' => $detail->coefficient,
                'comment' => $detail->teacher_comment,
            ];
        }

        // Prepare prompt for OpenAI
        $prompt = "Génère un commentaire constructif et encourageant pour le bulletin scolaire de l'élève $studentName en classe de $className pour le $term trimestre de l'année $academicYear. Sa moyenne générale est de $average/20. ";
        $prompt .= "Voici ses notes par matière : ";

        foreach ($subjectsData as $subject) {
            $prompt .= "{$subject['subject']}: {$subject['grade']}/20 (coefficient {$subject['coefficient']}). ";
            if (!empty($subject['comment'])) {
                $prompt .= "Commentaire du professeur: {$subject['comment']}. ";
            }
        }

        $prompt .= "Le commentaire doit être personnalisé, mentionner les forces et les points à améliorer, et donner des conseils spécifiques pour progresser. Maximum 150 mots.";

        try {
            // Call OpenAI API
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.openai.api_key'),
                'Content-Type' => 'application/json',
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    ['role' => 'system', 'content' => 'Tu es un professeur principal expérimenté qui rédige des commentaires pour les bulletins scolaires.'],
                    ['role' => 'user', 'content' => $prompt]
                ],
                'temperature' => 0.7,
                'max_tokens' => 300,
            ]);

            if ($response->successful()) {
                $aiComment = $response->json()['choices'][0]['message']['content'];

                // Update the bulletin with the AI comment
                $bulletin->update(['ai_comment' => $aiComment]);

                return redirect()->route('bulletins.show', $bulletin)
                    ->with('success', 'Commentaire IA généré avec succès.');
            } else {
                return back()->withErrors(['error' => 'Échec de la génération du commentaire IA : ' . $response->body()]);
            }
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la génération du commentaire IA : ' . $e->getMessage()]);
        }
    }

    /**
     * Calculate the average for a bulletin
     */
    private function calculateAverage(Bulletin $bulletin)
    {
        $details = $bulletin->details;

        if ($details->count() > 0) {
            $totalWeightedGrade = 0;
            $totalCoefficient = 0;

            foreach ($details as $detail) {
                $totalWeightedGrade += $detail->weighted_grade;
                $totalCoefficient += $detail->coefficient;
            }

            if ($totalCoefficient > 0) {
                $average = $totalWeightedGrade / $totalCoefficient;
                $bulletin->update(['average' => round($average, 2)]);
            }
        }
    }
}
