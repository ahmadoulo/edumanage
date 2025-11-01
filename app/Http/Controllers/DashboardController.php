<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Payment;
use App\Models\Transport;
use App\Models\Timetable;
use App\Models\Event;
use App\Models\Grade;
use App\Models\Absence;
use App\Models\Bulletin;
use App\Models\School;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with role-specific metrics and information.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Ensure only authenticated users can access the dashboard
        $this->middleware('auth');

        // Fetch the authenticated user and eager-load relationships
        $user = Auth::user()->load('teacher', 'guardian');

        // Initialize base data with default values
        $data = [
            'student_count'     => 0,
            'teacher_count'     => 0,
            'class_count'       => 0,
            'subject_count'     => 0,
            'pending_payments'  => 0,
            'transport_count'   => 0,
            'recent_payments'   => [],
            'assigned_classes'  => 0,
            'teacher_classes'   => [],
            'ward_count'       => 0,
            'wards'            => [],
        ];

        // Student-specific data
        if ($user->hasRole('student')) {
            $student = Student::where('user_id', $user->id)->first();
            if ($student) {
                $data['student'] = $student->load('schoolClass');

                // Get timetables for the student's class
                $data['student_timetables'] = Timetable::with(['subject', 'teacher'])
                    ->where('school_class_id', $student->class_id)
                    ->orderBy('day')
                    ->orderBy('start_time')
                    ->get()
                    ->groupBy('day');

                // Get recent grades for performance widget
                $data['recent_grades'] = Grade::with('subject')
                    ->where('student_id', $student->id)
                    ->orderBy('date', 'desc')
                    ->take(5)
                    ->get();

                // Calculate grade trends
                $allGrades = Grade::where('student_id', $student->id)
                    ->orderBy('date', 'asc')
                    ->get()
                    ->groupBy('subject_id');

                $data['grade_trends'] = [];
                foreach ($allGrades as $subjectId => $grades) {
                    $subject = Subject::find($subjectId);
                    if ($subject && $grades->count() > 1) {
                        $firstGrade = $grades->first()->grade;
                        $lastGrade = $grades->last()->grade;
                        $trend = $lastGrade - $firstGrade;

                        $data['grade_trends'][] = [
                            'subject' => $subject->name,
                            'first_grade' => $firstGrade,
                            'last_grade' => $lastGrade,
                            'trend' => $trend,
                            'trend_direction' => $trend > 0 ? 'up' : ($trend < 0 ? 'down' : 'stable')
                        ];
                    }
                }

                // Get recent absences
                $data['recent_absences'] = Absence::with('subject')
                    ->where('student_id', $student->id)
                    ->orderBy('date', 'desc')
                    ->take(3)
                    ->get();

                // Get upcoming events
                $data['upcoming_events'] = Event::where('start_date', '>=', now())
                    ->orderBy('start_date', 'asc')
                    ->take(3)
                    ->get();

                // Get latest bulletin
                $data['latest_bulletin'] = Bulletin::where('student_id', $student->id)
                    ->orderBy('issue_date', 'desc')
                    ->first();
            }
        }

        // Admin-specific data
        if ($user->hasRole('admin')) {
            // If the user is a school owner, show subscription information
            if ($user->isSchoolOwner()) {
                $school = School::where('owner_id', $user->id)->first();
                if ($school) {
                    $data['school'] = $school;
                    $data['subscription_status'] = $school->subscription_status;
                    $data['is_active'] = $school->isActive();
                    $data['has_access'] = $school->hasAccess();

                    // Get subscription information
                    $data['latest_subscription'] = Subscription::where('school_id', $school->id)
                        ->where('status', 'active')
                        ->orderBy('end_date', 'desc')
                        ->first();

                    // Calculate days remaining in trial or subscription
                    if ($school->subscription_status === 'trial' && $school->trial_ends_at) {
                        $data['days_remaining'] = now()->diffInDays($school->trial_ends_at, false);
                        $data['expiry_date'] = $school->trial_ends_at;
                    } elseif ($school->subscription_status === 'active' && $school->subscription_ends_at) {
                        $data['days_remaining'] = now()->diffInDays($school->subscription_ends_at, false);
                        $data['expiry_date'] = $school->subscription_ends_at;
                    } else {
                        $data['days_remaining'] = 0;
                        $data['expiry_date'] = null;
                    }
                }
            }

            // School statistics
            $schoolId = $user->school_id;
            $query = function($model) use ($schoolId) {
                return $schoolId ? $model->where('school_id', $schoolId) : $model;
            };

            $data['student_count'] = $query(new Student())->count();
            $data['teacher_count'] = $query(new Teacher())->count();
            $data['class_count'] = $query(new SchoolClass())->count();
            $data['subject_count'] = $query(new Subject())->count();
            $data['pending_payments'] = $query(Payment::where('status', 'pending'))->count();
            $data['transport_count'] = $query(new Transport())->count();
            $data['recent_payments'] = $query(Payment::with('student'))->latest()->take(5)->get();
        }

        // SaaS owner-specific data
        if ($user->isSaasOwner()) {
            $data['total_schools'] = School::count();
            $data['active_schools'] = School::where('status', 'active')->count();
            $data['trial_schools'] = School::where('subscription_status', 'trial')->count();
            $data['paid_schools'] = School::where('subscription_status', 'active')->count();
            $data['expired_schools'] = School::where('subscription_status', 'expired')->count();

            // Recent subscriptions
            $data['recent_subscriptions'] = Subscription::with('school')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            // Schools expiring soon (in the next 7 days)
            $data['expiring_soon'] = School::where('subscription_status', 'active')
                ->whereNotNull('subscription_ends_at')
                ->where('subscription_ends_at', '<=', now()->addDays(7))
                ->where('subscription_ends_at', '>=', now())
                ->orderBy('subscription_ends_at')
                ->get();

            // Trials expiring soon (in the next 7 days)
            $data['trials_expiring_soon'] = School::where('subscription_status', 'trial')
                ->whereNotNull('trial_ends_at')
                ->where('trial_ends_at', '<=', now()->addDays(7))
                ->where('trial_ends_at', '>=', now())
                ->orderBy('trial_ends_at')
                ->get();
        }

        // Teacher-specific data
        if ($user->hasRole('teacher') && $user->teacher) {
            $data['assigned_classes'] = $user->teacher->classes()->count();
            $data['teacher_classes'] = $user->teacher->classes()->get();

            // Get upcoming timetables for the teacher
            $teacher = $user->teacher;
            $data['upcoming_timetables'] = Timetable::with(['schoolClass', 'subject'])
                ->where('teacher_id', $teacher->id)
                ->orderBy('day')
                ->orderBy('start_time')
                ->take(5)
                ->get();
        }

        // Guardian-specific data
        if ($user->hasRole('guardian') && $user->guardian) {
            $wards = $user->guardian->students()->with(['payments', 'transports', 'schoolClass', 'grades'])->get();
            $data['ward_count'] = $wards->count();
            $data['wards'] = $wards;

            // Get class IDs for all wards
            $wardClassIds = $wards->pluck('class_id')->unique()->toArray();

            // Get timetables for wards' classes
            $data['ward_timetables'] = Timetable::with(['schoolClass', 'subject', 'teacher'])
                ->whereIn('school_class_id', $wardClassIds)
                ->orderBy('day')
                ->orderBy('start_time')
                ->get()
                ->groupBy('school_class_id');

            // Get recent absences for all wards
            $wardIds = $wards->pluck('id')->toArray();
            $data['ward_absences'] = Absence::with(['student', 'subject'])
                ->whereIn('student_id', $wardIds)
                ->orderBy('date', 'desc')
                ->take(5)
                ->get()
                ->groupBy('student_id');

            // Get recent grades for all wards
            $data['ward_grades'] = Grade::with(['student', 'subject'])
                ->whereIn('student_id', $wardIds)
                ->orderBy('date', 'desc')
                ->take(10)
                ->get()
                ->groupBy('student_id');

            // Get latest bulletins for all wards
            $data['ward_bulletins'] = Bulletin::with(['student', 'schoolClass'])
                ->whereIn('student_id', $wardIds)
                ->orderBy('issue_date', 'desc')
                ->get()
                ->groupBy('student_id')
                ->map(function ($bulletins) {
                    return $bulletins->first(); // Get only the latest bulletin for each ward
                });

            // Get upcoming events
            $data['upcoming_events'] = Event::where('start_date', '>=', now())
                ->orderBy('start_date', 'asc')
                ->take(3)
                ->get();

            // Calculate performance summary for each ward
            $data['ward_performance'] = [];
            foreach ($wards as $ward) {
                $grades = Grade::where('student_id', $ward->id)
                    ->orderBy('date', 'desc')
                    ->get()
                    ->groupBy('subject_id');

                $averageGrade = 0;
                $totalSubjects = 0;
                $improvingSubjects = 0;
                $decliningSubjects = 0;

                foreach ($grades as $subjectId => $subjectGrades) {
                    if ($subjectGrades->count() > 0) {
                        $totalSubjects++;
                        $averageGrade += $subjectGrades->first()->grade;

                        if ($subjectGrades->count() > 1) {
                            $firstGrade = $subjectGrades->last()->grade;
                            $lastGrade = $subjectGrades->first()->grade;

                            if ($lastGrade > $firstGrade) {
                                $improvingSubjects++;
                            } elseif ($lastGrade < $firstGrade) {
                                $decliningSubjects++;
                            }
                        }
                    }
                }

                if ($totalSubjects > 0) {
                    $averageGrade = $averageGrade / $totalSubjects;
                }

                $data['ward_performance'][$ward->id] = [
                    'average_grade' => round($averageGrade, 2),
                    'improving_subjects' => $improvingSubjects,
                    'declining_subjects' => $decliningSubjects,
                    'stable_subjects' => $totalSubjects - $improvingSubjects - $decliningSubjects,
                    'total_subjects' => $totalSubjects,
                    'absences_count' => Absence::where('student_id', $ward->id)->count(),
                ];
            }
        }

        return view('dashboard', $data);
    }
}
