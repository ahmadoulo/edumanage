<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Guardian;
use App\Models\SchoolYear;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin|teacher|student|guardian');
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $activeYear = SchoolYear::where('is_active', true)->first();
        $schoolYears = SchoolYear::orderBy('start_date', 'desc')->get();
        $selectedYearId = null;

        // Base query with eager loading
        $query = Grade::with(['student.schoolClass', 'subject', 'schoolYear']);

        // Filter by school year for all users
        if ($user->hasRole('admin')) {
            // For admin, allow filtering by any school year
            $selectedYearId = $request->input('school_year_id', $activeYear ? $activeYear->id : null);
            if ($selectedYearId) {
                $query->where('school_year_id', $selectedYearId);
            }
        } else {
            // For non-admin users, only show grades from active school year
            if ($activeYear) {
                $query->where('school_year_id', $activeYear->id);
                $selectedYearId = $activeYear->id;
            }
        }

        // Apply user role specific filters
        if ($user->hasRole('student')) {
            // If the user is a student, show only their grades
            $student = Student::where('user_id', $user->id)->first();
            $query->where('student_id', $student ? $student->id : 0);
        } elseif ($user->hasRole('guardian')) {
            // If the user is a guardian, show only their wards' grades
            $guardian = Guardian::where('user_id', $user->id)->first();
            $wardIds = $guardian ? $guardian->students->pluck('id')->toArray() : [];
            $query->whereIn('student_id', $wardIds);
        } elseif ($user->hasRole('teacher')) {
            // If the user is a teacher, show grades for subjects they teach
            $teacher = Teacher::where('user_id', $user->id)->first();
            $teacherSubjectIds = $teacher ? $teacher->subjects->pluck('id')->toArray() : [];
            $query->whereIn('subject_id', $teacherSubjectIds);
        }

        // Récupérer les classes et les matières pour les filtres
        $classes = SchoolClass::orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();

        // Filtre par classe
        if ($request->filled('class_id')) {
            $classId = $request->input('class_id');
            $query->whereHas('student', function($q) use ($classId) {
                $q->where('class_id', $classId);
            });
        }

        // Filtre par matière
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->input('subject_id'));
        }

        // Filtre par note (min et max)
        if ($request->filled('grade_min')) {
            $query->where('grade', '>=', $request->input('grade_min'));
        }
        if ($request->filled('grade_max')) {
            $query->where('grade', '<=', $request->input('grade_max'));
        }

        // Filtre par date
        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->input('date_to'));
        }

        // Filtre par recherche (nom d'élève)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('student', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        // Tri
        if ($request->filled('sort')) {
            $sort = $request->input('sort');
            if ($sort === 'grade_asc') {
                $query->orderBy('grade', 'asc');
            } elseif ($sort === 'grade_desc') {
                $query->orderBy('grade', 'desc');
            } elseif ($sort === 'date_asc') {
                $query->orderBy('date', 'asc');
            } elseif ($sort === 'date_desc') {
                $query->orderBy('date', 'desc');
            }
        } else {
            $query->orderBy('date', 'desc');
        }

        // Get the paginated results with query string parameters
        $grades = $query->paginate(10)->withQueryString();

        return view('grades.index', compact('grades', 'schoolYears', 'selectedYearId', 'activeYear', 'classes', 'subjects'));
    }

    public function create()
    {
        $students = Student::all();
        $subjects = Subject::all();
        return view('grades.create', compact('students', 'subjects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'grade' => 'required|numeric|min:0|max:20',
            'date' => 'nullable|date',
        ]);

        try {
            Grade::create($validated);
            return redirect()->route('grades.index')->with('success', 'Grade created successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to create grade: ' . $e->getMessage()]);
        }
    }

    public function show(Grade $grade)
    {
        $grade->load(['student', 'subject']);
        return view('grades.show', compact('grade'));
    }

    public function edit(Grade $grade)
    {
        $students = Student::all();
        $subjects = Subject::all();
        return view('grades.edit', compact('grade', 'students', 'subjects'));
    }

    public function update(Request $request, Grade $grade)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'grade' => 'required|numeric|min:0|max:20',
            'date' => 'nullable|date',
        ]);

        try {
            $grade->update($validated);
            return redirect()->route('grades.index')->with('success', 'Grade updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update grade: ' . $e->getMessage()]);
        }
    }

    public function destroy(Grade $grade)
    {
        try {
            $grade->delete();
            return redirect()->route('grades.index')->with('success', 'Grade deleted successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete grade: ' . $e->getMessage()]);
        }
    }
}
