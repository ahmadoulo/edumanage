<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\User;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Spatie\Permission\Models\Role;

class SchoolController extends Controller
{
    /**
     * Display a listing of the schools.
     */
    public function index(Request $request)
    {
        // Only SaaS owners can view all schools
        if (!Auth::user()->isSaasOwner()) {
            return redirect()->route('dashboard')->with('error', 'Vous n\'êtes pas autorisé à accéder à cette page.');
        }

        $query = School::query();

        // Filter by name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->input('search') . '%');
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter by subscription status
        if ($request->filled('subscription_status')) {
            $query->where('subscription_status', $request->input('subscription_status'));
        }

        // Sort
        if ($request->filled('sort')) {
            $sort = $request->input('sort');
            if ($sort === 'name_asc') {
                $query->orderBy('name', 'asc');
            } elseif ($sort === 'name_desc') {
                $query->orderBy('name', 'desc');
            } elseif ($sort === 'created_asc') {
                $query->orderBy('created_at', 'asc');
            } elseif ($sort === 'created_desc') {
                $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $schools = $query->paginate(10)->withQueryString();

        return view('schools.index', compact('schools'));
    }

    /**
     * Show the form for creating a new school.
     */
    public function create()
    {
        // Only SaaS owners can create schools
        if (!Auth::user()->isSaasOwner()) {
            return redirect()->route('dashboard')->with('error', 'Vous n\'êtes pas autorisé à accéder à cette page.');
        }

        return view('schools.create');
    }

    /**
     * Store a newly created school in storage.
     */
    public function store(Request $request)
    {
        // Only SaaS owners can create schools
        if (!Auth::user()->isSaasOwner()) {
            return redirect()->route('dashboard')->with('error', 'Vous n\'êtes pas autorisé à accéder à cette page.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'owner_name' => 'required|string|max:255',
            'password' => 'required|string|min:8',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'website' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'trial_days' => 'required|integer|min:0',
        ]);

        DB::beginTransaction();

        try {
            // Create the school owner user
            $owner = User::create([
                'name' => $request->owner_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Assign admin role to the owner
            $owner->assignRole('admin');

            // Upload logo if provided
            $logoPath = null;
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('school_logos', 'public');
            }

            // Calculate trial end date
            $trialEndsAt = null;
            if ($request->trial_days > 0) {
                // Convertir trial_days en entier
                $trialDays = (int) $request->trial_days;
                $trialEndsAt = Carbon::now()->addDays($trialDays);
            }

            // Create the school
            $school = School::create([
                'uuid' => Str::uuid(),
                'name' => $request->name,
                'address' => $request->address,
                'city' => $request->city,
                'postal_code' => $request->postal_code,
                'country' => $request->country,
                'phone' => $request->phone,
                'email' => $request->email,
                'website' => $request->website,
                'logo' => $logoPath,
                'status' => 'active',
                'subscription_status' => 'trial',
                'trial_ends_at' => $trialEndsAt,
                'owner_id' => $owner->id,
            ]);

            // Update the owner's school_id
            $owner->school_id = $school->id;
            $owner->save();

            DB::commit();

            return redirect()->route('schools.index')->with('success', 'École créée avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Une erreur est survenue lors de la création de l\'école: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified school.
     */
    public function show(School $school)
    {
        // Only SaaS owners or the school owner can view the school
        if (!Auth::user()->isSaasOwner() && Auth::id() !== $school->owner_id) {
            return redirect()->route('dashboard')->with('error', 'Vous n\'êtes pas autorisé à accéder à cette page.');
        }
        
        $subscriptions = $school->subscriptions()->orderBy('created_at', 'desc')->get();

        return view('schools.show', compact('school', 'subscriptions'));
    }

    /**
     * Show the form for editing the specified school.
     */
    public function edit(School $school)
    {
        // Only SaaS owners or the school owner can edit the school
        if (!Auth::user()->isSaasOwner() && Auth::id() !== $school->owner_id) {
            return redirect()->route('dashboard')->with('error', 'Vous n\'êtes pas autorisé à accéder à cette page.');
        }

        return view('schools.edit', compact('school'));
    }

    /**
     * Update the specified school in storage.
     */
    public function update(Request $request, School $school)
    {
        // Only SaaS owners or the school owner can update the school
        if (!Auth::user()->isSaasOwner() && Auth::id() !== $school->owner_id) {
            return redirect()->route('dashboard')->with('error', 'Vous n\'êtes pas autorisé à accéder à cette page.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'website' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Upload logo if provided
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('school_logos', 'public');
            $school->logo = $logoPath;
        }

        $school->name = $request->name;
        $school->address = $request->address;
        $school->city = $request->city;
        $school->postal_code = $request->postal_code;
        $school->country = $request->country;
        $school->phone = $request->phone;
        $school->website = $request->website;
        $school->save();

        return redirect()->route('schools.show', $school)->with('success', 'École mise à jour avec succès.');
    }

    /**
     * Update the school status.
     */
    public function updateStatus(Request $request, School $school)
    {
        // Only SaaS owners can update school status
        if (!Auth::user()->isSaasOwner()) {
            return redirect()->route('dashboard')->with('error', 'Vous n\'êtes pas autorisé à accéder à cette page.');
        }

        $request->validate([
            'status' => 'required|in:active,inactive,suspended,pending',
        ]);

        $school->status = $request->status;
        $school->save();

        return redirect()->route('schools.show', $school)->with('success', 'Statut de l\'école mis à jour avec succès.');
    }

    /**
     * Remove the specified school from storage.
     */
    public function destroy(School $school)
    {
        // Only SaaS owners can delete schools
        if (!Auth::user()->isSaasOwner()) {
            return redirect()->route('dashboard')->with('error', 'Vous n\'êtes pas autorisé à accéder à cette page.');
        }

        // Soft delete the school
        $school->delete();

        return redirect()->route('schools.index')->with('success', 'École supprimée avec succès.');
    }
}
