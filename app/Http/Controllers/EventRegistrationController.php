<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Student;
use App\Models\SchoolYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventRegistrationController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Base query with relationships
        if ($user->hasRole('student')) {
            $student = Student::where('user_id', $user->id)->first();
            $query = EventRegistration::with(['event', 'payment'])
                ->where('student_id', $student ? $student->id : 0);
        } elseif ($user->hasRole('guardian')) {
            $guardian = \App\Models\Guardian::where('user_id', $user->id)->first();
            $wardIds = $guardian ? $guardian->students->pluck('id')->toArray() : [];

            $query = EventRegistration::with(['event', 'payment', 'student'])
                ->whereIn('student_id', $wardIds);
        } else {
            // Admin, teacher, accountant
            $query = EventRegistration::with(['event', 'payment', 'student']);
        }

        // Filtres de recherche
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->whereHas('event', function($eventQuery) use ($search) {
                    $eventQuery->where('title', 'like', "%{$search}%");
                })
                ->orWhereHas('student', function($studentQuery) use ($search) {
                    $studentQuery->where('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%");
                });
            });
        }

        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filtre par paiement
        if ($request->filled('payment_status')) {
            $paymentStatus = $request->input('payment_status');
            if ($paymentStatus === 'paid') {
                $query->where('payment_completed', true);
            } elseif ($paymentStatus === 'unpaid') {
                $query->where('payment_required', true)
                      ->where('payment_completed', false);
            } elseif ($paymentStatus === 'not_required') {
                $query->where('payment_required', false);
            }
        }

        // Filtre par événement
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->input('event_id'));
        }

        // Filtre par date d'événement
        if ($request->filled('date_range')) {
            $dateRange = $request->input('date_range');
            $query->whereHas('event', function($eventQuery) use ($dateRange) {
                if ($dateRange === 'upcoming') {
                    $eventQuery->where('start_date', '>=', now());
                } elseif ($dateRange === 'past') {
                    $eventQuery->where('end_date', '<', now());
                } elseif ($dateRange === 'today') {
                    $eventQuery->whereDate('start_date', '<=', now())
                              ->whereDate('end_date', '>=', now());
                } elseif ($dateRange === 'this_week') {
                    $eventQuery->whereBetween('start_date', [now()->startOfWeek(), now()->endOfWeek()]);
                } elseif ($dateRange === 'this_month') {
                    $eventQuery->whereMonth('start_date', now()->month)
                              ->whereYear('start_date', now()->year);
                }
            });
        }

        // Récupérer les événements pour le filtre (seulement pour admin, teacher, accountant)
        $events = [];
        if (!$user->hasRole('student') && !$user->hasRole('guardian')) {
            $events = Event::orderBy('title')->get();
        }

        // Tri
        if ($request->filled('sort')) {
            $sort = $request->input('sort');
            if ($sort === 'date_asc') {
                $query->orderBy('created_at', 'asc');
            } elseif ($sort === 'date_desc') {
                $query->orderBy('created_at', 'desc');
            } elseif ($sort === 'event_date_asc') {
                $query->whereHas('event', function($eventQuery) {
                    $eventQuery->orderBy('start_date', 'asc');
                });
            } elseif ($sort === 'event_date_desc') {
                $query->whereHas('event', function($eventQuery) {
                    $eventQuery->orderBy('start_date', 'desc');
                });
            }
        } else {
            $query->latest();
        }

        // Pagination avec conservation des paramètres de recherche
        $registrations = $query->paginate(10)->withQueryString();

        return view('event_registrations.index', compact('registrations', 'events'));
    }

    /**
     * Register a student for an event.
     */
    public function register(Event $event)
    {
        // Check if the event is full
        if ($event->is_full) {
            return redirect()->route('events.show', $event)
                ->with('error', 'Cet événement est complet.');
        }

        // Get the current student
        $student = Student::where('user_id', Auth::id())->first();

        if (!$student) {
            return redirect()->route('events.show', $event)
                ->with('error', 'Vous devez être un étudiant pour vous inscrire à un événement.');
        }

        // Check if the student is already registered
        $existingRegistration = EventRegistration::where('event_id', $event->id)
            ->where('student_id', $student->id)
            ->first();

        if ($existingRegistration) {
            return redirect()->route('events.show', $event)
                ->with('error', 'Vous êtes déjà inscrit à cet événement.');
        }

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

        // Create the registration
        $registration = EventRegistration::create([
            'event_id' => $event->id,
            'student_id' => $student->id,
            'status' => 'registered',
            'payment_required' => $event->requires_payment,
            'payment_completed' => false,
            'school_id' => $schoolId,
            'school_year_id' => $activeYear ? $activeYear->id : null,
        ]);

        return redirect()->route('events.show', $event)
            ->with('success', 'Vous êtes inscrit à cet événement.');
    }

    /**
     * Cancel a registration.
     */
    public function cancel(EventRegistration $registration)
    {
        // Check if the user is authorized to cancel this registration
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)->first();

        if (!$user->hasRole('admin') && !$user->hasRole('teacher') &&
            (!$student || $student->id != $registration->student_id)) {
            return redirect()->route('events.show', $registration->event_id)
                ->with('error', 'Vous n\'êtes pas autorisé à annuler cette inscription.');
        }

        // Update the registration status
        $registration->update([
            'status' => 'cancelled'
        ]);

        return redirect()->route('events.show', $registration->event_id)
            ->with('success', 'Inscription annulée avec succès.');
    }

    /**
     * Mark a student as attended.
     */
    public function markAttended(EventRegistration $registration)
    {
        // Only admin and teachers can mark attendance
        if (!Auth::user()->hasRole('admin') && !Auth::user()->hasRole('teacher')) {
            return redirect()->route('events.show', $registration->event_id)
                ->with('error', 'Vous n\'êtes pas autorisé à marquer la présence.');
        }

        // Update the registration status
        $registration->update([
            'status' => 'attended'
        ]);

        return redirect()->route('events.show', $registration->event_id)
            ->with('success', 'Présence marquée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(EventRegistration $registration)
    {
        $registration->load(['event', 'student', 'payment']);

        return view('event_registrations.show', compact('registration'));
    }
}
