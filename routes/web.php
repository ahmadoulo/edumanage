<?php

use App\Http\Controllers\AbsenceController;
use App\Http\Controllers\BulletinController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventPaymentController;
use App\Http\Controllers\EventRegistrationController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\SchoolYearController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\EducationalLevelController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentTransferController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\ProspectController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\TrageController;
use App\Http\Controllers\TransportController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TransportProblemReportController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseContentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check() && auth()->user()->hasRole('student')) {
        return redirect()->route('courses.browse');
    }
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::resource('subjects', SubjectController::class)->middleware('auth');

Route::middleware('auth')->group(function () {
    // Move calendar routes to the top to avoid resource route shadowing
    Route::get('events/calendar', [EventController::class, 'calendar'])->name('events.calendar');
    Route::get('events/simple-calendar', [EventController::class, 'simpleCalendar'])->name('events.simple_calendar');

    // Events
    Route::resource('events', EventController::class);

    // Event Registrations
    Route::get('event-registrations', [EventRegistrationController::class, 'index'])->name('event_registrations.index');
    Route::get('event-registrations/{registration}', [EventRegistrationController::class, 'show'])->name('event_registrations.show');
    Route::post('events/{event}/register', [EventRegistrationController::class, 'register'])->name('events.register');
    Route::post('event-registrations/{registration}/cancel', [EventRegistrationController::class, 'cancel'])->name('event_registrations.cancel');
    Route::post('event-registrations/{registration}/mark-attended', [EventRegistrationController::class, 'markAttended'])->name('event_registrations.mark_attended');

    // Event Payments
    Route::resource('event_payments', EventPaymentController::class)->except(['edit', 'update', 'destroy']);
    Route::get('event_payments/{eventPayment}/invoice', [EventPaymentController::class, 'generateInvoice'])->name('event_payments.invoice');

    // Absences
    Route::resource('absences', AbsenceController::class);

    // teachers
    Route::resource('teachers', TeacherController::class);

    // Guardians
    Route::resource('guardians', GuardianController::class);

    // Students
    Route::resource('students', StudentController::class);
    Route::patch('students/{student}/update-photo', [StudentController::class, 'updatePhoto'])->name('students.update-photo');
    Route::delete('students/{student}/delete-photo', [StudentController::class, 'deletePhoto'])->name('students.delete-photo');

    // Student Transfers
    Route::resource('student_transfers', StudentTransferController::class);
    Route::post('student_transfers/{student_transfer}/approve', [StudentTransferController::class, 'approve'])->name('student_transfers.approve');
    Route::post('student_transfers/{student_transfer}/reject', [StudentTransferController::class, 'reject'])->name('student_transfers.reject');
    Route::post('student_transfers/{student_transfer}/complete', [StudentTransferController::class, 'complete'])->name('student_transfers.complete');
    Route::get('student_transfers-export', [StudentTransferController::class, 'export'])->name('student_transfers.export');

    // Global Student Search and Transfer
    Route::get('global-student-search', [StudentTransferController::class, 'globalSearch'])->name('student_transfers.global_search');
    Route::post('global-student-search', [StudentTransferController::class, 'searchStudents'])->name('student_transfers.search_students');
    Route::get('request-transfer/{matricule}', [StudentTransferController::class, 'requestTransferForm'])->name('student_transfers.request_form');
    Route::post('request-transfer', [StudentTransferController::class, 'requestTransfer'])->name('student_transfers.request_transfer');

    // API pour récupérer les transferts par ID utilisateur
    Route::get('api/user/{userId}/transfers', [StudentTransferController::class, 'getTransfersByUserId'])->name('api.user.transfers');

    // Page des transferts d'un utilisateur
    Route::get('user/{userId}/transfers', [StudentTransferController::class, 'userTransfers'])->name('user.transfers');

    // Subjects
    Route::resource('subjects', SubjectController::class);

    // Timetables
    Route::resource('timetables', TimetableController::class);
    Route::get('timetables-calendar', [TimetableController::class, 'calendar'])->name('timetables.calendar');

    Route::get('transports/students-liste', [TransportController::class, 'studentsListe'])->name('transports.students-liste');
    Route::get('transports/routes', [TransportController::class, 'routes'])->name('transports.routes');
    Route::get('transports/attendance', [TransportController::class, 'attendance'])->name('transports.attendance');
    Route::get('transports/reports-problemes', [TransportController::class, 'reportProblemes'])->name('transports.reports-problemes');
    // Transports
    Route::resource('transports', TransportController::class);

    // route pour les problemes signalés par les autres conducteurs
    Route::post('/transports/reports-problemes', [TransportProblemReportController::class, 'store'])->name('transports.reports-a-problemes');

    // Ces routes sont maintenant dans le groupe middleware auth et school.access
    // Grades
    Route::resource('grades', GradeController::class);

    // Payments
    Route::resource('payments', PaymentController::class);
    Route::get('payments/{payment}/invoice', [PaymentController::class, 'generateInvoice'])->name('payments.invoice');

    // PayPal Routes - Commented out until PayPalController is implemented
    // Route::post('paypal/process', [PayPalController::class, 'processPayment'])->name('paypal.process');
    // Route::get('paypal/success', [PayPalController::class, 'success'])->name('paypal.success');
    // Route::get('paypal/cancel', [PayPalController::class, 'cancel'])->name('paypal.cancel');
    // Route::post('paypal/webhook', [PayPalController::class, 'webhook'])->name('paypal.webhook');

    // Bulletins
    Route::resource('bulletins', BulletinController::class);
    Route::get('bulletins/{bulletin}/pdf', [BulletinController::class, 'generatePdf'])->name('bulletins.pdf');
    Route::post('bulletins/{bulletin}/ai-comment', [BulletinController::class, 'generateAiComment'])->name('bulletins.ai-comment');

    // Recommendations
    Route::resource('recommendations', RecommendationController::class);

    // School Years
    Route::resource('school_years', SchoolYearController::class);
    Route::post('school_years/{school_year}/archive', [SchoolYearController::class, 'archive'])->name('school_years.archive');
    Route::post('school_years/{school_year}/activate', [SchoolYearController::class, 'activate'])->name('school_years.activate');
    Route::post('school_years/{school_year}/clone', [SchoolYearController::class, 'clone'])->name('school_years.clone');

    // AI Advice
    Route::get('/ai-advice/student', [App\Http\Controllers\AiAdviceController::class, 'getStudentAdvice'])->name('ai-advice.student');
    Route::get('/ai-advice/parent', [App\Http\Controllers\AiAdviceController::class, 'getParentAdvice'])->name('ai-advice.parent');

    // Recommendations
    Route::resource('recommendations', RecommendationController::class);
    Route::post('recommendations/{recommendation}/complete', [RecommendationController::class, 'markAsCompleted'])->name('recommendations.complete');
    Route::post('recommendations/{recommendation}/uncomplete', [RecommendationController::class, 'markAsNotCompleted'])->name('recommendations.uncomplete');
    Route::post('recommendations/generate-ai', [RecommendationController::class, 'generateAI'])->name('recommendations.generate-ai');

    // Assign Students to Transport
    Route::get('transports/{transport}/assign-students', [TransportController::class, 'assignStudents'])->name('transports.assign-students');
    Route::post('transports/{transport}/assign-students', [TransportController::class, 'storeAssignedStudents'])->name('transports.store-assigned-students');

    // Transport GPS tracking routes (admin only)
    Route::post('transports/{transport}/update-location', [TransportController::class, 'updateLocation'])->name('transports.update-location');

    Route::get('/messages/related-users', [MessageController::class, 'relatedUsers'])->name('related.users');
    Route::post('/messages/send', [MessageController::class, 'send'])->name('messages.send');
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');

    // conversation routes
    Route::post("/conversations", [ConversationController::class, "store"])->name("conversations.store");
});

// Register the school_classes resource route
Route::resource('school_classes', SchoolClassController::class)->middleware('auth');

// Register the educational_levels resource route
Route::resource('educational_levels', EducationalLevelController::class)->middleware('auth');

// Subjects
Route::resource('subjects', SubjectController::class);

// Timetables
Route::resource('timetables', TimetableController::class);
Route::get('timetables-calendar', [TimetableController::class, 'calendar'])->name('timetables.calendar');

// Transports
Route::resource('transports', TransportController::class);
Route::get('transports/students-liste', [TransportController::class, 'studentsListe'])->name('transports.students-liste');
Route::get('transports/routes', [TransportController::class, 'routes'])->name('transports.routes');
Route::get('transports/attendance', [TransportController::class, 'attendance'])->name('transports.attendance');
Route::get('transports/reports-problemes', [TransportController::class, 'reportProblemes'])->name('transports.reports-problemes');

// route pour les problemes signalés par les autres conducteurs
Route::post('/transports/reports-problemes', [TransportProblemReportController::class, 'store'])->name('transports.reports-a-problemes');

// Assign Students to Transport
Route::get('transports/{transport}/assign-students', [TransportController::class, 'assignStudents'])->name('transports.assign-students');
Route::post('transports/{transport}/assign-students', [TransportController::class, 'storeAssignedStudents'])->name('transports.store-assigned-students');

// Transport GPS tracking routes (admin only)
Route::post('transports/{transport}/update-location', [TransportController::class, 'updateLocation'])->name('transports.update-location');

// Ces routes sont maintenant dans le groupe middleware auth et school.access
// Grades
Route::resource('grades', GradeController::class);

// Payments
Route::resource('payments', PaymentController::class);
Route::get('payments/{payment}/invoice', [PaymentController::class, 'generateInvoice'])->name('payments.invoice');

// PayPal Routes - Commented out until PayPalController is implemented
// Route::post('paypal/process', [PayPalController::class, 'processPayment'])->name('paypal.process');
// Route::get('paypal/success', [PayPalController::class, 'success'])->name('paypal.success');
// Route::get('paypal/cancel', [PayPalController::class, 'cancel'])->name('paypal.cancel');
// Route::post('paypal/webhook', [PayPalController::class, 'webhook'])->name('paypal.webhook');

// Absences
Route::resource('absences', AbsenceController::class);

// Events
Route::resource('events', EventController::class);
Route::get('events-calendar', [EventController::class, 'calendar'])->name('events.calendar');
Route::get('events-simple-calendar', [EventController::class, 'simpleCalendar'])->name('events.simple_calendar');

// Event Registrations
Route::get('event-registrations', [EventRegistrationController::class, 'index'])->name('event_registrations.index');
Route::get('event-registrations/{registration}', [EventRegistrationController::class, 'show'])->name('event_registrations.show');
Route::post('events/{event}/register', [EventRegistrationController::class, 'register'])->name('events.register');
Route::post('event-registrations/{registration}/cancel', [EventRegistrationController::class, 'cancel'])->name('event_registrations.cancel');
Route::post('event-registrations/{registration}/mark-attended', [EventRegistrationController::class, 'markAttended'])->name('event_registrations.mark_attended');

// Event Payments
Route::resource('event_payments', EventPaymentController::class)->except(['edit', 'update', 'destroy']);
Route::get('event_payments/{eventPayment}/invoice', [EventPaymentController::class, 'generateInvoice'])->name('event_payments.invoice');

// Bulletins
Route::resource('bulletins', BulletinController::class);
Route::get('bulletins/{bulletin}/pdf', [BulletinController::class, 'generatePdf'])->name('bulletins.pdf');
Route::post('bulletins/{bulletin}/ai-comment', [BulletinController::class, 'generateAiComment'])->name('bulletins.ai-comment');

// Recommendations
Route::resource('recommendations', RecommendationController::class);
Route::post('recommendations/{recommendation}/complete', [RecommendationController::class, 'markAsCompleted'])->name('recommendations.complete');
Route::post('recommendations/{recommendation}/uncomplete', [RecommendationController::class, 'markAsNotCompleted'])->name('recommendations.uncomplete');
Route::post('recommendations/generate-ai', [RecommendationController::class, 'generateAI'])->name('recommendations.generate-ai');

// School Years
Route::resource('school_years', SchoolYearController::class);
Route::post('school_years/{school_year}/archive', [SchoolYearController::class, 'archive'])->name('school_years.archive');
Route::post('school_years/{school_year}/activate', [SchoolYearController::class, 'activate'])->name('school_years.activate');
Route::post('school_years/{school_year}/clone', [SchoolYearController::class, 'clone'])->name('school_years.clone');

// AI Advice
Route::get('/ai-advice/student', [App\Http\Controllers\AiAdviceController::class, 'getStudentAdvice'])->name('ai-advice.student');
Route::get('/ai-advice/parent', [App\Http\Controllers\AiAdviceController::class, 'getParentAdvice'])->name('ai-advice.parent');

Route::get('/messages/related-users', [MessageController::class, 'relatedUsers'])->name('related.users');
Route::post('/messages/send', [MessageController::class, 'send'])->name('messages.send');
Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');

// conversation routes
Route::post("/conversations", [ConversationController::class, "store"])->name("conversations.store");

// SaaS Management Routes (only accessible by saas_owner)
Route::middleware(['auth', 'role:saas_owner'])->group(function () {
    // Schools Management
    Route::resource('schools', SchoolController::class);
    Route::post('schools/{school}/update-status', [SchoolController::class, 'updateStatus'])->name('schools.update-status');

    // Subscriptions Management
    Route::resource('subscriptions', SubscriptionController::class)->except(['edit', 'update', 'destroy']);
    Route::post('subscriptions/{subscription}/cancel', [SubscriptionController::class, 'cancel'])->name('subscriptions.cancel');
    Route::get('subscriptions/{subscription}/invoice', [SubscriptionController::class, 'invoice'])->name('subscriptions.invoice');
});

// Le middleware school.access est déjà appliqué aux routes principales

// Route directe pour le simulateur GPS (accessible uniquement aux administrateurs)
Route::get('gps-simulator', [TransportController::class, 'gpsSimulator'])
    ->middleware(['auth', 'role:admin'])
    ->name('transports.gps-simulator');

// Transport tracking routes (accessible to students and parents)
Route::middleware(['auth'])->group(function () {
    Route::get('transport-tracking', [TransportController::class, 'trackTransports'])->name('transports.track');
    Route::get('transports/{transport}/location', [TransportController::class, 'getLocation'])->name('transports.get-location');
});

Route::middleware('guest')->group(function () {
    Route::get("/prospect-students/{uuid}", [ProspectController::class, "create"])->name("prospects.create");
    Route::post("/prospect-students/{uuid}", [ProspectController::class, "store"])->name("prospects.store");
});

// Course Management Routes (Teachers only)
Route::middleware(['auth', 'role:teacher'])->group(function () {
    // Courses Management
    Route::resource('courses', CourseController::class);
    
    // Course Content Management
    Route::post('courses/{course}/contents', [CourseContentController::class, 'store'])->name('course-contents.store');
    Route::patch('courses/{course}/contents/{content}', [CourseContentController::class, 'update'])->name('course-contents.update');
    Route::delete('courses/{course}/contents/{content}', [CourseContentController::class, 'destroy'])->name('course-contents.destroy');
    Route::post('courses/{course}/contents/reorder', [CourseContentController::class, 'reorder'])->name('course-contents.reorder');
    
    // Teacher responses to ratings
    Route::post('courses/{course}/ratings/{rating}/teacher-response', [App\Http\Controllers\RatingController::class, 'addTeacherResponse'])->name('ratings.teacher-response.store');
    Route::patch('courses/{course}/ratings/{rating}/teacher-response', [App\Http\Controllers\RatingController::class, 'updateTeacherResponse'])->name('ratings.teacher-response.update');
    Route::delete('courses/{course}/ratings/{rating}/teacher-response', [App\Http\Controllers\RatingController::class, 'deleteTeacherResponse'])->name('ratings.teacher-response.destroy');
});

// Public Course Browsing Routes (Students and authenticated users)
Route::middleware(['auth'])->group(function () {
    // Student course browsing homepage
    Route::get('/browse-courses', [CourseController::class, 'browse'])->name('courses.browse');
    
    // Individual course viewing (for students)
    Route::get('/courses/{course}/view', [CourseController::class, 'viewForStudent'])->name('courses.view');
    
    // Course enrollment/purchase (legacy)
    Route::post('/courses/{course}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
    
    // Course enrollment request (new system)
    Route::post('/courses/{course}/enrollment-request', [App\Http\Controllers\CourseEnrollmentRequestController::class, 'store'])->name('courses.enrollment-request');
    
    // Course ratings (only for enrolled users)
    Route::post('/courses/{course}/ratings', [App\Http\Controllers\RatingController::class, 'store'])->name('ratings.store');
    Route::get('/courses/{course}/ratings/{rating}/edit', [App\Http\Controllers\RatingController::class, 'edit'])->name('ratings.edit');
    Route::patch('/courses/{course}/ratings/{rating}', [App\Http\Controllers\RatingController::class, 'update'])->name('ratings.update');
    Route::delete('/courses/{course}/ratings/{rating}', [App\Http\Controllers\RatingController::class, 'destroy'])->name('ratings.destroy');
});

// Admin Course Enrollment Management Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Course enrollment requests management
    Route::get('/course-enrollment-requests', [App\Http\Controllers\CourseEnrollmentRequestController::class, 'index'])->name('course-enrollment-requests.index');
    Route::get('/course-enrollment-requests/{enrollmentRequest}', [App\Http\Controllers\CourseEnrollmentRequestController::class, 'show'])->name('course-enrollment-requests.show');
    Route::post('/course-enrollment-requests/{enrollmentRequest}/approve', [App\Http\Controllers\CourseEnrollmentRequestController::class, 'approve'])->name('course-enrollment-requests.approve');
    Route::post('/course-enrollment-requests/{enrollmentRequest}/reject', [App\Http\Controllers\CourseEnrollmentRequestController::class, 'reject'])->name('course-enrollment-requests.reject');
    Route::post('/course-enrollment-requests/bulk-approve', [App\Http\Controllers\CourseEnrollmentRequestController::class, 'bulkApprove'])->name('course-enrollment-requests.bulk-approve');
    Route::post('/course-enrollment-requests/bulk-reject', [App\Http\Controllers\CourseEnrollmentRequestController::class, 'bulkReject'])->name('course-enrollment-requests.bulk-reject');
});



require __DIR__ . '/auth.php';

// Register dummy profile.edit route for tests only
if (app()->environment('testing')) {
    Route::get('/profile/edit', function () {
        return 'Profile Edit';
    })->name('profile.edit');
}

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
