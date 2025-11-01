<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Student;
use App\Models\SchoolYear;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    // Message d'erreur pour l'accès non autorisé
    private const ERROR_ACCESS_DENIED = 'Vous n\'avez pas accès à ce paiement.';

    public function __construct()
    {
        $this->middleware(['role:admin|accountant']);
    }

    public function index(Request $request)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        $query = Payment::with(['student.schoolClass'])
            ->where('school_id', $schoolId);

        // Filtres de recherche
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('student', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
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

        // Récupérer les méthodes de paiement pour le filtre
        $paymentMethods = Payment::distinct('payment_method')->whereNotNull('payment_method')->pluck('payment_method');

        // Pagination avec conservation des paramètres de recherche
        $payments = $query->latest('payment_date')->paginate(10)->withQueryString();

        return view('payments.index', compact('payments', 'paymentMethods'));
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

        // Récupérer l'année scolaire active pour cette école
        $activeYear = SchoolYear::where('is_active', true)
            ->where('school_id', $schoolId)
            ->first();

        // Filtrer les étudiants par école
        $students = Student::where('school_id', $schoolId)->get();

        return view('payments.create', compact('students', 'activeYear', 'schoolId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_period' => 'required|date',
            'status' => 'required|in:pending,completed,failed',
            'payment_method' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        try {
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

            // Ajouter l'ID de l'école et l'ID de l'année scolaire aux données validées
            $validated['school_id'] = $schoolId;
            $schoolYearId = null;
            if ($activeYear) {
                $validated['school_year_id'] = $activeYear->id;
                $schoolYearId = $activeYear->id;
            }

            // Générer une référence unique pour le paiement
            $validated['reference'] = Payment::generateReference($schoolId, $schoolYearId);

            // Ajouter la période de paiement aux notes
            $paymentPeriod = date('F Y', strtotime($request->input('payment_period')));
            if (isset($validated['notes']) && !empty($validated['notes'])) {
                $validated['notes'] = "Période: " . $paymentPeriod . "\n" . $validated['notes'];
            } else {
                $validated['notes'] = "Période: " . $paymentPeriod;
            }

            Payment::create($validated);
            return redirect()->route('payments.index')->with('success', 'Payment created successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to create payment: ' . $e->getMessage()]);
        }
    }

    public function show(Payment $payment)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que le paiement appartient à l'école de l'utilisateur
        if ($payment->school_id != $schoolId) {
            return redirect()->route('payments.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        $payment->load('student');
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que le paiement appartient à l'école de l'utilisateur
        if ($payment->school_id != $schoolId) {
            return redirect()->route('payments.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        // Filtrer les étudiants par école
        $students = Student::where('school_id', $schoolId)->get();

        return view('payments.edit', compact('payment', 'students', 'schoolId'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_period' => 'required|date',
            'status' => 'required|in:pending,completed,failed',
            'payment_method' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            // Vérifier que le paiement appartient à l'école de l'utilisateur
            if ($payment->school_id != $schoolId) {
                return redirect()->route('payments.index')
                    ->with('error', self::ERROR_ACCESS_DENIED);
            }

            // Récupérer l'année scolaire active pour cette école
            $activeYear = SchoolYear::where('is_active', true)
                ->where('school_id', $schoolId)
                ->first();

            // Ajouter l'ID de l'école et l'ID de l'année scolaire aux données validées
            $validated['school_id'] = $schoolId;
            $schoolYearId = null;
            if ($activeYear) {
                $validated['school_year_id'] = $activeYear->id;
                $schoolYearId = $activeYear->id;
            }

            // Vérifier si la référence doit être mise à jour
            if (empty($payment->reference)) {
                // Générer une référence unique pour le paiement
                $validated['reference'] = Payment::generateReference($schoolId, $schoolYearId);
            }

            // Traiter la période de paiement
            $paymentPeriod = date('F Y', strtotime($request->input('payment_period')));

            // Vérifier si les notes contiennent déjà une période
            $notes = $validated['notes'] ?? '';
            if (preg_match('/Période: [A-Za-zéû]+ \d{4}/', $notes)) {
                // Remplacer la période existante
                $notes = preg_replace('/Période: [A-Za-zéû]+ \d{4}/', "Période: $paymentPeriod", $notes);
            } else {
                // Ajouter la période au début des notes
                $notes = "Période: $paymentPeriod" . ($notes ? "\n$notes" : '');
            }

            $validated['notes'] = $notes;

            $payment->update($validated);
            return redirect()->route('payments.index')->with('success', 'Payment updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update payment: ' . $e->getMessage()]);
        }
    }

    public function destroy(Payment $payment)
    {
        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            // Vérifier que le paiement appartient à l'école de l'utilisateur
            if ($payment->school_id != $schoolId) {
                return redirect()->route('payments.index')
                    ->with('error', self::ERROR_ACCESS_DENIED);
            }

            $payment->delete();
            return redirect()->route('payments.index')->with('success', 'Payment deleted successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete payment: ' . $e->getMessage()]);
        }
    }

    /**
     * Generate and download an invoice for the payment.
     */
    public function generateInvoice(Payment $payment)
    {
        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            // Vérifier que le paiement appartient à l'école de l'utilisateur
            if ($payment->school_id != $schoolId) {
                return redirect()->route('payments.index')
                    ->with('error', self::ERROR_ACCESS_DENIED);
            }

            // Charger les relations nécessaires
            $payment->load(['student.schoolClass', 'school', 'schoolYear']);

            // Si la relation school n'est pas chargée, charger l'école manuellement
            $school = $payment->school ?? School::find($schoolId);

            // Récupérer l'année scolaire
            $schoolYear = $payment->schoolYear;

            // Retourner la vue de facture
            return view('payments.invoice', compact('payment', 'school', 'schoolYear'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to generate invoice: ' . $e->getMessage()]);
        }
    }
}
