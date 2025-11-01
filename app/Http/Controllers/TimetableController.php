<?php

namespace App\Http\Controllers;

use App\Models\Timetable;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\Guardian;
use App\Models\SchoolYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TimetableController extends Controller
{
    // Message d'erreur pour l'accès non autorisé
    private const ERROR_ACCESS_DENIED = 'Vous n\'avez pas accès à cet emploi du temps.';

    public function __construct()
    {
        $this->middleware("auth");
        $this->middleware(['role:admin|teacher|student|guardian'])->only(['index', 'show', 'calendar']);
    }

    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('student')) {
            // If the user is a student, show only their class timetables
            $student = Student::where('user_id', $user->id)->first();
            $studentClassId = $student ? $student->class_id : 0;
            $timetables = Timetable::with(['schoolClass', 'subject', 'teacher'])
                ->where('school_class_id', $studentClassId)
                ->orderBy('day')
                ->orderBy('start_time')
                ->get();

            // Group timetables by day for better organization
            $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
            $groupedTimetables = [];

            foreach ($days as $day) {
                $groupedTimetables[$day] = $timetables->filter(function ($timetable) use ($day) {
                    return $timetable->day === $day;
                });
            }

            return view('timetables.student', compact('groupedTimetables', 'student'));

        } elseif ($user->hasRole('teacher')) {
            // If the user is a teacher, show timetables for classes they teach
            $teacher = Teacher::where('user_id', $user->id)->first();
            if ($teacher) {
                $timetables = Timetable::with(['schoolClass', 'subject', 'teacher'])
                    ->where('teacher_id', $teacher->id)
                    ->orderBy('day')
                    ->orderBy('start_time')
                    ->get();

                // Group timetables by day for better organization
                $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                $groupedTimetables = [];

                foreach ($days as $day) {
                    $groupedTimetables[$day] = $timetables->filter(function ($timetable) use ($day) {
                        return $timetable->day === $day;
                    });
                }

                return view('timetables.teacher', compact('groupedTimetables', 'teacher'));
            } else {
                $timetables = Timetable::with(['schoolClass', 'subject', 'teacher'])->paginate(10);
                return view('timetables.index', compact('timetables'));
            }
        } elseif ($user->hasRole('guardian')) {
            // If the user is a guardian, show timetables for their wards' classes
            $guardian = Guardian::where('user_id', $user->id)->first();
            $wardIds = $guardian ? $guardian->students->pluck('id')->toArray() : [];
            $wards = Student::whereIn('id', $wardIds)->with('schoolClass')->get();

            $wardClassIds = $wards->pluck('class_id')->unique()->toArray();
            $timetables = Timetable::with(['schoolClass', 'subject', 'teacher'])
                ->whereIn('school_class_id', $wardClassIds)
                ->orderBy('school_class_id')
                ->orderBy('day')
                ->orderBy('start_time')
                ->paginate(10);

            return view('timetables.index', compact('timetables', 'wards'));
        } else {
            // For admin, show all timetables with pagination
            $timetables = Timetable::with(['schoolClass', 'subject', 'teacher'])
                ->orderBy('school_class_id')
                ->orderBy('day')
                ->orderBy('start_time')
                ->paginate(10);

            return view('timetables.index', compact('timetables'));
        }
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

        // Récupérer l'année scolaire active
        $activeSchoolYear = SchoolYear::where('school_id', $schoolId)
            ->where('is_active', true)
            ->first();

        // Filtrer les classes, matières et enseignants par école
        $schoolClasses = SchoolClass::where('school_id', $schoolId)->get();
        $subjects = Subject::where('school_id', $schoolId)->get();
        $teachers = Teacher::where('school_id', $schoolId)->get();
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        return view('timetables.create', compact('schoolClasses', 'subjects', 'teachers', 'days', 'activeSchoolYear'));
    }

    public function store(Request $request)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Récupérer l'année scolaire active
        $activeSchoolYear = SchoolYear::where('school_id', $schoolId)
            ->where('is_active', true)
            ->first();

        $validated = $request->validate([
            'school_class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:255',
        ]);

        // Check for scheduling conflicts
        $conflict = Timetable::where('school_class_id', $validated['school_class_id'])
            ->where('day', $validated['day'])
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhere(function ($q) use ($validated) {
                        $q->where('start_time', '<=', $validated['start_time'])
                            ->where('end_time', '>=', $validated['end_time']);
                    });
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['error' => 'This class is already scheduled at this time.']);
        }

        // Check teacher availability
        $teacherConflict = Timetable::where('teacher_id', $validated['teacher_id'])
            ->where('day', $validated['day'])
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhere(function ($q) use ($validated) {
                        $q->where('start_time', '<=', $validated['start_time'])
                            ->where('end_time', '>=', $validated['end_time']);
                    });
            })
            ->exists();

        if ($teacherConflict) {
            return back()->withErrors(['error' => 'This teacher is already scheduled at this time.']);
        }

        try {
            // Ajouter l'ID de l'école et de l'année scolaire aux données validées
            $validated['school_id'] = $schoolId;
            $validated['school_year_id'] = $activeSchoolYear ? $activeSchoolYear->id : null;

            Timetable::create($validated);
            return redirect()->route('timetables.index')->with('success', 'Emploi du temps créé avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la création de l\'emploi du temps: ' . $e->getMessage()]);
        }
    }

    public function show(Timetable $timetable)
    {
        $timetable->load(['schoolClass', 'subject', 'teacher']);
        return view('timetables.show', compact('timetable'));
    }

    public function edit(Timetable $timetable)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que l'emploi du temps appartient à l'école de l'utilisateur
        if ($timetable->school_id != $schoolId) {
            return redirect()->route('timetables.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        // Filtrer les classes, matières et enseignants par école
        $schoolClasses = SchoolClass::where('school_id', $schoolId)->get();
        $subjects = Subject::where('school_id', $schoolId)->get();
        $teachers = Teacher::where('school_id', $schoolId)->get();
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        return view('timetables.edit', compact('timetable', 'schoolClasses', 'subjects', 'teachers', 'days'));
    }

    public function update(Request $request, Timetable $timetable)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que l'emploi du temps appartient à l'école de l'utilisateur
        if ($timetable->school_id != $schoolId) {
            return redirect()->route('timetables.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        $validated = $request->validate([
            'school_class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:255',
        ]);

        // Check for scheduling conflicts (exclude current timetable)
        $conflict = Timetable::where('school_class_id', $validated['school_class_id'])
            ->where('day', $validated['day'])
            ->where('id', '!=', $timetable->id)
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhere(function ($q) use ($validated) {
                        $q->where('start_time', '<=', $validated['start_time'])
                            ->where('end_time', '>=', $validated['end_time']);
                    });
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['error' => 'This class is already scheduled at this time.']);
        }

        // Check teacher availability
        $teacherConflict = Timetable::where('teacher_id', $validated['teacher_id'])
            ->where('day', $validated['day'])
            ->where('id', '!=', $timetable->id)
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhere(function ($q) use ($validated) {
                        $q->where('start_time', '<=', $validated['start_time'])
                            ->where('end_time', '>=', $validated['end_time']);
                    });
            })
            ->exists();

        if ($teacherConflict) {
            return back()->withErrors(['error' => 'This teacher is already scheduled at this time.']);
        }

        try {
            // Conserver l'ID de l'école et de l'année scolaire
            $validated['school_id'] = $schoolId;

            // Ne pas modifier l'année scolaire si elle est déjà définie
            if (!$timetable->school_year_id) {
                $activeSchoolYear = SchoolYear::where('school_id', $schoolId)
                    ->where('is_active', true)
                    ->first();
                $validated['school_year_id'] = $activeSchoolYear ? $activeSchoolYear->id : null;
            }

            $timetable->update($validated);
            return redirect()->route('timetables.index')->with('success', 'Emploi du temps mis à jour avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la mise à jour de l\'emploi du temps: ' . $e->getMessage()]);
        }
    }

    public function destroy(Timetable $timetable)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que l'emploi du temps appartient à l'école de l'utilisateur
        if ($timetable->school_id != $schoolId) {
            return redirect()->route('timetables.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        try {
            $timetable->delete();
            return redirect()->route('timetables.index')->with('success', 'Emploi du temps supprimé avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la suppression de l\'emploi du temps: ' . $e->getMessage()]);
        }
    }

    public function calendar(Request $request)
    {
        $user = Auth::user();
        $selectedClassId = $request->input('class_id');
        $classes = SchoolClass::all();

        // Get timetables based on user role and selected class
        if ($user->hasRole('student')) {
            // For students, always show only their class timetable
            $student = Student::where('user_id', $user->id)->first();
            $studentClassId = $student ? $student->class_id : 0;
            $timetables = Timetable::with(['schoolClass', 'subject', 'teacher'])
                ->where('school_class_id', $studentClassId)
                ->get();
            $selectedClassId = $studentClassId;

            // Redirect to student-specific calendar view
            $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
            $timeSlots = $this->generateTimeSlots();
            $calendarData = $this->organizeCalendarData($timetables, $days, $timeSlots);

            return view('timetables.student_calendar', compact('calendarData', 'days', 'timeSlots', 'student'));

        } elseif ($user->hasRole('teacher')) {
            // For teachers, show their own timetable by default
            $teacher = Teacher::where('user_id', $user->id)->first();

            if ($teacher) {
                $timetables = Timetable::with(['schoolClass', 'subject', 'teacher'])
                    ->where('teacher_id', $teacher->id)
                    ->get();

                // Redirect to teacher-specific calendar view
                $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                $timeSlots = $this->generateTimeSlots();
                $calendarData = $this->organizeCalendarData($timetables, $days, $timeSlots);

                return view('timetables.teacher_calendar', compact('calendarData', 'days', 'timeSlots', 'teacher'));
            } else {
                $timetables = Timetable::with(['schoolClass', 'subject', 'teacher'])->get();
            }
        } elseif ($user->hasRole('guardian')) {
            // For guardians, show their wards' classes
            $guardian = Guardian::where('user_id', $user->id)->first();
            $wardIds = $guardian ? $guardian->students->pluck('id')->toArray() : [];
            $wards = Student::whereIn('id', $wardIds)->with('schoolClass')->get();

            if ($selectedClassId) {
                // If a specific class is selected, show that class's timetable
                $timetables = Timetable::with(['schoolClass', 'subject', 'teacher'])
                    ->where('school_class_id', $selectedClassId)
                    ->get();
            } elseif ($wards->count() > 0) {
                // Default to the first ward's class
                $selectedClassId = $wards->first()->class_id;
                $timetables = Timetable::with(['schoolClass', 'subject', 'teacher'])
                    ->where('school_class_id', $selectedClassId)
                    ->get();
            } else {
                $timetables = collect(); // Empty collection if no wards
            }
        } else {
            // For admin, allow filtering by class
            if ($selectedClassId) {
                $timetables = Timetable::with(['schoolClass', 'subject', 'teacher'])
                    ->where('school_class_id', $selectedClassId)
                    ->get();
            } else {
                $timetables = Timetable::with(['schoolClass', 'subject', 'teacher'])->get();
            }
        }

        // For admin and guardian views, organize timetables by day and time for the calendar view
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $timeSlots = $this->generateTimeSlots();
        $calendarData = $this->organizeCalendarData($timetables, $days, $timeSlots);

        // For guardian view, pass the wards information
        if ($user->hasRole('guardian')) {
            return view('timetables.calendar', compact('calendarData', 'days', 'timeSlots', 'classes', 'selectedClassId', 'wards'));
        }

        return view('timetables.calendar', compact('calendarData', 'days', 'timeSlots', 'classes', 'selectedClassId'));
    }

    private function generateTimeSlots()
    {
        $timeSlots = [];
        $startHour = 8; // 8 AM
        $endHour = 18;  // 6 PM

        for ($hour = $startHour; $hour < $endHour; $hour++) {
            $timeSlots[] = sprintf('%02d:00', $hour);
            $timeSlots[] = sprintf('%02d:30', $hour);
        }

        return $timeSlots;
    }

    /**
     * Organize timetables into a calendar data structure
     */
    private function organizeCalendarData($timetables, $days, $timeSlots)
    {
        $calendarData = [];

        foreach ($days as $day) {
            $calendarData[$day] = [];
            foreach ($timeSlots as $timeSlot) {
                $calendarData[$day][$timeSlot] = null;
            }
        }

        foreach ($timetables as $timetable) {
            $startTime = $timetable->start_time->format('H:i');
            $endTime = $timetable->end_time->format('H:i');

            // Find the closest time slot
            foreach ($timeSlots as $timeSlot) {
                if ($startTime <= $timeSlot && $endTime > $timeSlot) {
                    $calendarData[$timetable->day][$timeSlot] = $timetable;
                    break;
                }
            }
        }

        return $calendarData;
    }
}
