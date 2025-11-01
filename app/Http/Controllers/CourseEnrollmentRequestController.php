<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseEnrollmentRequest;
use App\Models\User;
use App\Mail\CourseEnrollmentRequestReceived;
use App\Mail\CourseEnrollmentRequestResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

class CourseEnrollmentRequestController extends Controller
{
    /**
     * Store a new enrollment request from a student.
     */
    public function store(Request $request, Course $course)
    {
        $user = Auth::user();

        
        if ($course->isPurchasedBy($user)) {
            return redirect()->back()->with('info', 'Vous avez déjà accès à ce cours.');
        }

        if ($course->hasPendingRequestBy($user)) {
            return redirect()->back()->with('info', 'Vous avez déjà une demande en attente pour ce cours.');
        }

        $existingRequest = $course->getEnrollmentRequestBy($user);
        if ($existingRequest && $existingRequest->isRejected()) {
            return redirect()->back()->with('error', 'Votre demande pour ce cours a été rejetée précédemment.');
        }

        $request->validate([
            'student_message' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            
            $enrollmentRequest = CourseEnrollmentRequest::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'status' => 'pending',
                'student_message' => $request->input('student_message'),
            ]);

            
            $admins = User::role('admin')->get();
            foreach ($admins as $admin) {
                Mail::to($admin->email)->send(new CourseEnrollmentRequestReceived($enrollmentRequest));
            }

            DB::commit();

            return redirect()->back()->with('success', 'Votre demande d\'inscription a été envoyée avec succès ! Vous recevrez une notification par email une fois que l\'administrateur aura traité votre demande.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erreur lors de l\'envoi de la demande : ' . $e->getMessage());
        }
    }

    /**
     * Display the admin dashboard for managing enrollment requests.
     */
    public function index(Request $request)
    {
        
        if (!Auth::user()->hasRole('admin')) {
            return redirect()->route('dashboard')->with('error', 'Accès non autorisé.');
        }

        $query = CourseEnrollmentRequest::with(['user', 'course', 'approver'])
            ->orderBy('created_at', 'desc');

  
        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

       
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->get('course_id'));
        }

        
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $enrollmentRequests = $query->paginate(15)->withQueryString();

       
        $courses = Course::orderBy('title')->get();

        
        $stats = [
            'pending' => CourseEnrollmentRequest::pending()->count(),
            'approved' => CourseEnrollmentRequest::approved()->count(),
            'rejected' => CourseEnrollmentRequest::rejected()->count(),
            'total' => CourseEnrollmentRequest::count(),
        ];

        return view('admin.course-enrollment-requests.index', compact('enrollmentRequests', 'courses', 'stats'));
    }

    /**
     * Show a specific enrollment request.
     */
    public function show(CourseEnrollmentRequest $enrollmentRequest)
    {
        
        if (!Auth::user()->hasRole('admin')) {
            return redirect()->route('dashboard')->with('error', 'Accès non autorisé.');
        }

        $enrollmentRequest->load(['user', 'course', 'approver']);

        return view('admin.course-enrollment-requests.show', compact('enrollmentRequest'));
    }

    /**
     * Approve an enrollment request.
     */
    public function approve(Request $request, CourseEnrollmentRequest $enrollmentRequest)
    {
        
        if (!Auth::user()->hasRole('admin')) {
            return redirect()->route('dashboard')->with('error', 'Accès non autorisé.');
        }

        if (!$enrollmentRequest->isPending()) {
            return redirect()->back()->with('error', 'Cette demande a déjà été traitée.');
        }

        $request->validate([
            'admin_message' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            
            $enrollmentRequest->approve(Auth::user(), $request->input('admin_message'));

            
            Mail::to($enrollmentRequest->user->email)->send(new CourseEnrollmentRequestResponse($enrollmentRequest));

            DB::commit();

            return redirect()->back()->with('success', 'Demande approuvée avec succès ! L\'étudiant a été notifié par email.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erreur lors de l\'approbation : ' . $e->getMessage());
        }
    }

    /**
     * Reject an enrollment request.
     */
    public function reject(Request $request, CourseEnrollmentRequest $enrollmentRequest)
    {
        
        if (!Auth::user()->hasRole('admin')) {
            return redirect()->route('dashboard')->with('error', 'Accès non autorisé.');
        }

        if (!$enrollmentRequest->isPending()) {
            return redirect()->back()->with('error', 'Cette demande a déjà été traitée.');
        }

        $request->validate([
            'admin_message' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            
            $enrollmentRequest->reject(Auth::user(), $request->input('admin_message'));

            
            Mail::to($enrollmentRequest->user->email)->send(new CourseEnrollmentRequestResponse($enrollmentRequest));

            DB::commit();

            return redirect()->back()->with('success', 'Demande rejetée. L\'étudiant a été notifié par email.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erreur lors du rejet : ' . $e->getMessage());
        }
    }

    /**
     * Bulk approve multiple enrollment requests.
     */
    public function bulkApprove(Request $request)
    {
        
        if (!Auth::user()->hasRole('admin')) {
            return redirect()->route('dashboard')->with('error', 'Accès non autorisé.');
        }

        $request->validate([
            'request_ids' => 'required|array',
            'request_ids.*' => 'exists:course_enrollment_requests,id',
            'bulk_admin_message' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $approvedCount = 0;
            $enrollmentRequests = CourseEnrollmentRequest::whereIn('id', $request->input('request_ids'))
                ->where('status', 'pending')
                ->get();

            foreach ($enrollmentRequests as $enrollmentRequest) {
                $enrollmentRequest->approve(Auth::user(), $request->input('bulk_admin_message'));
                Mail::to($enrollmentRequest->user->email)->send(new CourseEnrollmentRequestResponse($enrollmentRequest));
                $approvedCount++;
            }

            DB::commit();

            return redirect()->back()->with('success', "{$approvedCount} demande(s) approuvée(s) avec succès !");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erreur lors de l\'approbation en lot : ' . $e->getMessage());
        }
    }

    /**
     * Bulk reject multiple enrollment requests.
     */
    public function bulkReject(Request $request)
    {
        
        if (!Auth::user()->hasRole('admin')) {
            return redirect()->route('dashboard')->with('error', 'Accès non autorisé.');
        }

        $request->validate([
            'request_ids' => 'required|array',
            'request_ids.*' => 'exists:course_enrollment_requests,id',
            'bulk_admin_message' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $rejectedCount = 0;
            $enrollmentRequests = CourseEnrollmentRequest::whereIn('id', $request->input('request_ids'))
                ->where('status', 'pending')
                ->get();

            foreach ($enrollmentRequests as $enrollmentRequest) {
                $enrollmentRequest->reject(Auth::user(), $request->input('bulk_admin_message'));
                Mail::to($enrollmentRequest->user->email)->send(new CourseEnrollmentRequestResponse($enrollmentRequest));
                $rejectedCount++;
            }

            DB::commit();

            return redirect()->back()->with('success', "{$rejectedCount} demande(s) rejetée(s) avec succès !");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erreur lors du rejet en lot : ' . $e->getMessage());
        }
    }
}
