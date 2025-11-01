<?php

namespace App\Http\Controllers;

use App\Models\EventPayment;
use App\Models\EventRegistration;
use App\Models\Event;
use App\Models\SchoolYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventPaymentController extends Controller
{
    // Message d'erreur pour l'accès non autorisé
    private const ERROR_ACCESS_DENIED = 'Vous n\'avez pas accès à ce paiement.';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        // Only admin and accountants can manage payments
        $this->middleware('role:admin|accountant')->except(['show']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        $query = EventPayment::with(['registration.event', 'registration.student', 'receiver'])
            ->whereHas('registration.event', function($q) use ($schoolId) {
                $q->where('school_id', $schoolId);
            });

        // Filtres de recherche
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('registration.student', function($studentQuery) use ($search) {
                      $studentQuery->where('first_name', 'like', "%{$search}%")
                                  ->orWhere('last_name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('registration.event', function($eventQuery) use ($search) {
                      $eventQuery->where('title', 'like', "%{$search}%");
                  });
            });
        }

        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filtre par méthode de paiement
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->input('payment_method'));
        }

        // Filtre par montant
        if ($request->filled('amount_min')) {
            $query->where('amount', '>=', $request->input('amount_min'));
        }

        if ($request->filled('amount_max')) {
            $query->where('amount', '<=', $request->input('amount_max'));
        }

        // Filtre par date
        if ($request->filled('date_from')) {
            $query->whereDate('payment_date', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('payment_date', '<=', $request->input('date_to'));
        }

        // Filtre par événement
        if ($request->filled('event_id')) {
            $query->whereHas('registration', function($q) use ($request) {
                $q->where('event_id', $request->input('event_id'));
            });
        }

        // Récupérer les méthodes de paiement pour le filtre
        $paymentMethods = EventPayment::distinct('payment_method')->whereNotNull('payment_method')->pluck('payment_method');

        // Récupérer les événements pour le filtre (filtrés par école)
        $events = Event::where('school_id', $schoolId)->orderBy('title')->get();

        // Tri
        if ($request->filled('sort')) {
            $sort = $request->input('sort');
            if ($sort === 'date_asc') {
                $query->orderBy('payment_date', 'asc');
            } elseif ($sort === 'date_desc') {
                $query->orderBy('payment_date', 'desc');
            } elseif ($sort === 'amount_asc') {
                $query->orderBy('amount', 'asc');
            } elseif ($sort === 'amount_desc') {
                $query->orderBy('amount', 'desc');
            }
        } else {
            $query->latest('payment_date');
        }

        // Pagination avec conservation des paramètres de recherche
        $payments = $query->paginate(10)->withQueryString();

        return view('event_payments.index', compact('payments', 'paymentMethods', 'events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        $registrationId = $request->query('registration');
        $registration = null;
        $registrations = collect(); // Initialize empty collection

        if ($registrationId) {
            $registration = EventRegistration::with(['event', 'student'])
                ->whereHas('event', function($q) use ($schoolId) {
                    $q->where('school_id', $schoolId);
                })
                ->findOrFail($registrationId);
        } else {
            // Get all registrations that require payment but haven't paid yet
            $registrations = EventRegistration::with(['event', 'student'])
                ->whereHas('event', function($q) use ($schoolId) {
                    $q->where('school_id', $schoolId);
                })
                ->where('payment_required', true)
                ->where('payment_completed', false)
                ->where('status', '!=', 'cancelled')
                ->get();
        }

        return view('event_payments.create', compact('registration', 'registrations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'event_registration_id' => 'required|exists:event_registrations,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,bank_transfer,credit_card,other',
            'transaction_id' => 'nullable|string|max:255',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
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

        // Check if the registration already has a payment
        $existingPayment = EventPayment::where('event_registration_id', $request->event_registration_id)->first();

        if ($existingPayment) {
            return redirect()->route('event_payments.create', ['registration' => $request->event_registration_id])
                ->with('error', 'Cette inscription a déjà un paiement enregistré.');
        }

        // Vérifier que l'inscription appartient à l'école de l'utilisateur
        $registration = EventRegistration::with('event')->find($request->event_registration_id);
        if (!$registration || $registration->event->school_id != $schoolId) {
            return redirect()->route('event_payments.index')
                ->with('error', 'Vous n\'avez pas accès à cette inscription.');
        }

        // Generate invoice number
        $invoiceNumber = EventPayment::generateInvoiceNumber();

        // Create the payment
        $payment = EventPayment::create([
            'event_registration_id' => $request->event_registration_id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id,
            'status' => 'completed',
            'payment_date' => $request->payment_date,
            'invoice_number' => $invoiceNumber,
            'notes' => $request->notes,
            'received_by' => Auth::id(),
            'school_id' => $schoolId,
            'school_year_id' => $activeYear ? $activeYear->id : null,
        ]);

        // Update the registration
        $registration = EventRegistration::find($request->event_registration_id);
        $registration->markPaymentCompleted();

        return redirect()->route('event_payments.show', $payment)
            ->with('success', 'Paiement enregistré avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(EventPayment $eventPayment)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que le paiement appartient à l'école de l'utilisateur
        $eventPayment->load(['registration.event', 'registration.student', 'receiver']);

        if ($eventPayment->school_id != $schoolId && $eventPayment->registration->event->school_id != $schoolId) {
            return redirect()->route('event_payments.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        return view('event_payments.show', compact('eventPayment'));
    }

    /**
     * Generate an invoice PDF.
     */
    public function generateInvoice(EventPayment $eventPayment)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que le paiement appartient à l'école de l'utilisateur
        $eventPayment->load(['registration.event', 'registration.student', 'receiver']);

        if ($eventPayment->school_id != $schoolId && $eventPayment->registration->event->school_id != $schoolId) {
            return redirect()->route('event_payments.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        // Here you would generate a PDF invoice
        // For now, we'll just return a view that could be printed

        return view('event_payments.invoice', compact('eventPayment'));
    }
}

