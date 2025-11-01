<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    /**
     * Display a listing of the subscriptions.
     */
    public function index(Request $request)
    {
        // Only SaaS owners can view all subscriptions
        if (!Auth::user()->isSaasOwner()) {
            return redirect()->route('dashboard')->with('error', 'Vous n\'êtes pas autorisé à accéder à cette page.');
        }

        $query = Subscription::with('school');

        // Filter by school
        if ($request->filled('school_id')) {
            $query->where('school_id', $request->input('school_id'));
        }

        // Filter by plan
        if ($request->filled('plan')) {
            $query->where('plan', $request->input('plan'));
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('start_date', '>=', $request->input('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('end_date', '<=', $request->input('end_date'));
        }

        // Sort
        if ($request->filled('sort')) {
            $sort = $request->input('sort');
            if ($sort === 'date_asc') {
                $query->orderBy('start_date', 'asc');
            } elseif ($sort === 'date_desc') {
                $query->orderBy('start_date', 'desc');
            } elseif ($sort === 'amount_asc') {
                $query->orderBy('amount', 'asc');
            } elseif ($sort === 'amount_desc') {
                $query->orderBy('amount', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $subscriptions = $query->paginate(10)->withQueryString();
        $schools = School::orderBy('name')->get();

        return view('subscriptions.index', compact('subscriptions', 'schools'));
    }

    /**
     * Show the form for creating a new subscription.
     */
    public function create(Request $request)
    {
        // Only SaaS owners can create subscriptions
        if (!Auth::user()->isSaasOwner()) {
            return redirect()->route('dashboard')->with('error', 'Vous n\'êtes pas autorisé à accéder à cette page.');
        }

        $schools = School::orderBy('name')->get();
        $schoolId = $request->input('school_id');
        $school = $schoolId ? School::find($schoolId) : null;

        return view('subscriptions.create', compact('schools', 'school'));
    }

    /**
     * Store a newly created subscription in storage.
     */
    public function store(Request $request)
    {
        // Only SaaS owners can create subscriptions
        if (!Auth::user()->isSaasOwner()) {
            return redirect()->route('dashboard')->with('error', 'Vous n\'êtes pas autorisé à accéder à cette page.');
        }

        $request->validate([
            'school_id' => 'required|exists:schools,id',
            'plan' => 'required|string|in:basic,standard,premium',
            'duration' => 'required|integer|min:1',
            'duration_unit' => 'required|in:days,months,years',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'transaction_id' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // Always use today's date as the start date
        $startDate = Carbon::today();

        $endDate = null;

        // Convertir la durée en entier
        $duration = (int) $request->duration;

        // Calculate the end date
        if ($request->duration_unit === 'days') {
            $endDate = $startDate->copy()->addDays($duration);
        } elseif ($request->duration_unit === 'months') {
            $endDate = $startDate->copy()->addMonths($duration);
        } elseif ($request->duration_unit === 'years') {
            $endDate = $startDate->copy()->addYears($duration);
        }

        // Check if the end date is beyond the MySQL DATETIME limit (2038-01-19)
        $maxDate = Carbon::parse('2038-01-01');
        if ($endDate->gt($maxDate)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'La date de fin ne peut pas dépasser le 1er janvier 2038. Veuillez réduire la durée de l\'abonnement.');
        }

        // Generate invoice number
        $invoiceNumber = 'INV-' . strtoupper(Str::random(8));

        // Create the subscription
        $subscription = Subscription::create([
            'school_id' => $request->school_id,
            'plan' => $request->plan,
            'status' => 'active',
            'start_date' => $startDate,
            'end_date' => $endDate,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id,
            'invoice_number' => $invoiceNumber,
            'notes' => $request->notes,
        ]);

        // Update the school's subscription status
        $school = School::find($request->school_id);
        $school->subscription_status = 'active';
        $school->subscription_ends_at = $endDate;
        $school->save();

        return redirect()->route('subscriptions.show', $subscription)->with('success', 'Abonnement créé avec succès.');
    }

    /**
     * Display the specified subscription.
     */
    public function show(Subscription $subscription)
    {
        // Only SaaS owners or the school owner can view the subscription
        if (!Auth::user()->isSaasOwner() && Auth::id() !== $subscription->school->owner_id) {
            return redirect()->route('dashboard')->with('error', 'Vous n\'êtes pas autorisé à accéder à cette page.');
        }

        return view('subscriptions.show', compact('subscription'));
    }

    /**
     * Cancel the specified subscription.
     */
    public function cancel(Subscription $subscription)
    {
        // Only SaaS owners can cancel subscriptions
        if (!Auth::user()->isSaasOwner()) {
            return redirect()->route('dashboard')->with('error', 'Vous n\'êtes pas autorisé à accéder à cette page.');
        }

        $subscription->status = 'cancelled';
        $subscription->save();

        // Update the school's subscription status if this is the current subscription
        $school = $subscription->school;
        if ($school->subscription_ends_at && $school->subscription_ends_at->isSameDay($subscription->end_date)) {
            $school->subscription_status = 'cancelled';
            $school->save();
        }

        return redirect()->route('subscriptions.show', $subscription)->with('success', 'Abonnement annulé avec succès.');
    }

    /**
     * Generate an invoice for the subscription.
     */
    public function invoice(Subscription $subscription)
    {
        // Only SaaS owners or the school owner can view the invoice
        if (!Auth::user()->isSaasOwner() && Auth::id() !== $subscription->school->owner_id) {
            return redirect()->route('dashboard')->with('error', 'Vous n\'êtes pas autorisé à accéder à cette page.');
        }

        return view('subscriptions.invoice', compact('subscription'));
    }
}
