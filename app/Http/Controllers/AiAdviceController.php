<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Grade;
use App\Models\Absence;
use App\Models\Guardian;
use App\Models\Bulletin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class AiAdviceController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    /**
     * Generate personalized advice for students
     */
    public function getStudentAdvice(Request $request)
    {
        $user = Auth::user();
        $student = null;

        if ($user->hasRole('student')) {
            $student = Student::where('user_id', $user->id)->first();
        } elseif ($request->has('student_id')) {
            // For parents or teachers viewing a specific student
            $student = Student::findOrFail($request->student_id);

            // Check authorization for parents
            if ($user->hasRole('guardian')) {
                $guardian = Guardian::where('user_id', $user->id)->first();
                $wardIds = $guardian ? $guardian->students->pluck('id')->toArray() : [];
                if (!in_array($student->id, $wardIds)) {
                    return response()->json(['error' => 'Non autorisé'], 403);
                }
            }
        }

        if (!$student) {
            return response()->json(['error' => 'Étudiant non trouvé'], 404);
        }

        // Get recent grades
        $grades = Grade::with('subject')
            ->where('student_id', $student->id)
            ->orderBy('date', 'desc')
            ->get()
            ->groupBy('subject_id')
            ->map(function ($subjectGrades) {
                return $subjectGrades->first();
            });

        // Get recent absences
        $absences = Absence::where('student_id', $student->id)
            ->orderBy('date', 'desc')
            ->take(5)
            ->get();

        // Get latest bulletin if exists
        $bulletin = Bulletin::where('student_id', $student->id)
            ->orderBy('issue_date', 'desc')
            ->first();

        // Generate advice based on collected data
        $advice = $this->generateAdvice($student, $grades, $absences, $bulletin);

        return response()->json([
            'student' => $student->only(['id', 'first_name', 'last_name']),
            'advice' => $advice
        ]);
    }

    /**
     * Generate personalized advice for parents about their children
     */
    public function getParentAdvice()
    {
        $user = Auth::user();

        if (!$user->hasRole('guardian')) {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $guardian = Guardian::where('user_id', $user->id)->first();

        if (!$guardian) {
            return response()->json(['error' => 'Parent non trouvé'], 404);
        }

        $wards = $guardian->students()->with(['schoolClass'])->get();

        if ($wards->isEmpty()) {
            return response()->json(['error' => 'Aucun élève associé'], 404);
        }

        $adviceForWards = [];

        foreach ($wards as $ward) {
            // Get recent grades
            $grades = Grade::with('subject')
                ->where('student_id', $ward->id)
                ->orderBy('date', 'desc')
                ->get()
                ->groupBy('subject_id')
                ->map(function ($subjectGrades) {
                    return $subjectGrades->first();
                });

            // Get recent absences
            $absences = Absence::where('student_id', $ward->id)
                ->orderBy('date', 'desc')
                ->take(5)
                ->get();

            // Get latest bulletin if exists
            $bulletin = Bulletin::where('student_id', $ward->id)
                ->orderBy('issue_date', 'desc')
                ->first();

            // Generate advice for this ward
            $advice = $this->generateParentAdvice($ward, $grades, $absences, $bulletin);

            $adviceForWards[] = [
                'student' => $ward->only(['id', 'first_name', 'last_name']),
                'class' => $ward->schoolClass ? $ward->schoolClass->name : 'Non assignée',
                'advice' => $advice
            ];
        }

        return response()->json([
            'guardian' => $guardian->only(['id', 'first_name', 'last_name']),
            'wards_advice' => $adviceForWards
        ]);
    }

    /**
     * Generate advice for students based on their data
     */
    private function generateAdvice($student, $grades, $absences, $bulletin)
    {
        // Prepare data for OpenAI
        $studentName = $student->first_name . ' ' . $student->last_name;
        $className = $student->schoolClass ? $student->schoolClass->name : 'Non assignée';

        // Prepare grades data
        $subjectsData = [];
        $lowGradeSubjects = [];
        $highGradeSubjects = [];

        foreach ($grades as $grade) {
            $subjectName = $grade->subject->name;
            $gradeValue = $grade->grade;

            $subjectsData[] = [
                'subject' => $subjectName,
                'grade' => $gradeValue,
            ];

            if ($gradeValue < 10) {
                $lowGradeSubjects[] = $subjectName;
            } elseif ($gradeValue >= 15) {
                $highGradeSubjects[] = $subjectName;
            }
        }

        // Prepare absences data
        $absenceCount = $absences->count();
        $recentAbsenceSubjects = $absences->pluck('subject.name')->unique()->toArray();

        // Prepare bulletin data
        $average = $bulletin ? $bulletin->average : null;
        $rank = $bulletin ? $bulletin->rank : null;

        // Prepare prompt for OpenAI
        $prompt = "Génère un conseil personnalisé court (maximum 150 mots) pour l'élève $studentName en classe de $className. ";

        if ($grades->count() > 0) {
            $prompt .= "Voici ses notes récentes par matière : ";
            foreach ($subjectsData as $subject) {
                $prompt .= "{$subject['subject']}: {$subject['grade']}/20. ";
            }
        }

        if ($absenceCount > 0) {
            $prompt .= "L'élève a $absenceCount absences récentes, notamment dans ces matières : " . implode(', ', $recentAbsenceSubjects) . ". ";
        }

        if ($average) {
            $prompt .= "Sa moyenne générale est de $average/20. ";
            if ($rank) {
                $prompt .= "Son classement est $rank dans sa classe. ";
            }
        }

        $prompt .= "Le conseil doit être motivant, constructif et adapté à son profil. Utilise un ton amical et encourageant. ";

        if (count($lowGradeSubjects) > 0) {
            $prompt .= "Donne des conseils spécifiques pour améliorer ses résultats dans : " . implode(', ', $lowGradeSubjects) . ". ";
        }

        if (count($highGradeSubjects) > 0) {
            $prompt .= "Félicite-le pour ses bons résultats dans : " . implode(', ', $highGradeSubjects) . ". ";
        }

        try {
            // Call OpenAI API
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.openai.api_key'),
                'Content-Type' => 'application/json',
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    ['role' => 'system', 'content' => 'Tu es un conseiller pédagogique bienveillant qui aide les élèves à progresser.'],
                    ['role' => 'user', 'content' => $prompt]
                ],
                'temperature' => 0.7,
                'max_tokens' => 300,
            ]);

            if ($response->successful()) {
                return $response->json()['choices'][0]['message']['content'];
            } else {
                return "Impossible de générer un conseil personnalisé pour le moment.";
            }
        } catch (\Exception $e) {
            return "Impossible de générer un conseil personnalisé pour le moment.";
        }
    }

    /**
     * Generate advice for parents based on their children's data
     */
    private function generateParentAdvice($student, $grades, $absences, $bulletin)
    {
        // Similar to generateAdvice but tailored for parents
        $studentName = $student->first_name . ' ' . $student->last_name;
        $className = $student->schoolClass ? $student->schoolClass->name : 'Non assignée';

        // Prepare grades data
        $subjectsData = [];
        $lowGradeSubjects = [];
        $highGradeSubjects = [];

        foreach ($grades as $grade) {
            $subjectName = $grade->subject->name;
            $gradeValue = $grade->grade;

            $subjectsData[] = [
                'subject' => $subjectName,
                'grade' => $gradeValue,
            ];

            if ($gradeValue < 10) {
                $lowGradeSubjects[] = $subjectName;
            } elseif ($gradeValue >= 15) {
                $highGradeSubjects[] = $subjectName;
            }
        }

        // Prepare absences data
        $absenceCount = $absences->count();
        $recentAbsenceSubjects = $absences->pluck('subject.name')->unique()->toArray();

        // Prepare bulletin data
        $average = $bulletin ? $bulletin->average : null;

        // Prepare prompt for OpenAI
        $prompt = "Génère un conseil personnalisé court (maximum 150 mots) pour les parents de l'élève $studentName en classe de $className. ";

        if ($grades->count() > 0) {
            $prompt .= "Voici ses notes récentes par matière : ";
            foreach ($subjectsData as $subject) {
                $prompt .= "{$subject['subject']}: {$subject['grade']}/20. ";
            }
        }

        if ($absenceCount > 0) {
            $prompt .= "L'élève a $absenceCount absences récentes, notamment dans ces matières : " . implode(', ', $recentAbsenceSubjects) . ". ";
        }

        if ($average) {
            $prompt .= "Sa moyenne générale est de $average/20. ";
        }

        $prompt .= "Le conseil doit être constructif et donner des pistes concrètes aux parents pour aider leur enfant. ";

        if (count($lowGradeSubjects) > 0) {
            $prompt .= "Suggère des actions spécifiques pour aider l'enfant dans : " . implode(', ', $lowGradeSubjects) . ". ";
        }

        if (count($highGradeSubjects) > 0) {
            $prompt .= "Mentionne comment encourager l'enfant à maintenir ses bons résultats dans : " . implode(', ', $highGradeSubjects) . ". ";
        }

        try {
            // Call OpenAI API
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.openai.api_key'),
                'Content-Type' => 'application/json',
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    ['role' => 'system', 'content' => 'Tu es un conseiller pédagogique expérimenté qui aide les parents à soutenir leurs enfants dans leur scolarité.'],
                    ['role' => 'user', 'content' => $prompt]
                ],
                'temperature' => 0.7,
                'max_tokens' => 300,
            ]);

            if ($response->successful()) {
                return $response->json()['choices'][0]['message']['content'];
            } else {
                return "Impossible de générer un conseil personnalisé pour le moment.";
            }
        } catch (\Exception $e) {
            return "Impossible de générer un conseil personnalisé pour le moment.";
        }
    }
}
