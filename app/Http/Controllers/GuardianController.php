<?php

namespace App\Http\Controllers;

use App\Models\Guardian;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class GuardianController extends Controller
{
    // Message d'erreur pour l'accès non autorisé
    private const ERROR_ACCESS_DENIED = 'Vous n\'avez pas accès à ce parent.';

    public function __construct()
    {
        $this->middleware(['role:admin']);
    }

    public function index(Request $request)
    {
        $query = Guardian::with(['user', 'students']);

        // Filtres de recherche
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filtre par ville
        if ($request->filled('city')) {
            $query->where('city', $request->input('city'));
        }

        // Filtre par nombre d'élèves
        if ($request->filled('has_students')) {
            if ($request->input('has_students') === 'yes') {
                $query->has('students');
            } elseif ($request->input('has_students') === 'no') {
                $query->doesntHave('students');
            }
        }

        // Récupérer les villes pour le filtre
        $cities = Guardian::distinct('city')->whereNotNull('city')->pluck('city');

        // Pagination avec conservation des paramètres de recherche
        $guardians = $query->paginate(10)->withQueryString();

        return view('guardians.index', compact('guardians', 'cities'));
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

        // Récupérer tous les étudiants de l'école pour les associer au parent
        $students = \App\Models\Student::where('school_id', $schoolId)
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        return view('guardians.create', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'password' => 'required|string|min:8|confirmed',
            'student_ids' => 'nullable|array',
            'student_ids.*' => 'exists:students,id',
        ]);

        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            $user = User::create([
                'name' => $validated['first_name'] . ' ' . $validated['last_name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'school_id' => $schoolId,
            ]);
            $user->assignRole('guardian');

            $guardian = Guardian::create([
                'user_id' => $user->id,
                'school_id' => $schoolId,
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'city' => $validated['city'],
            ]);

            // Associer les étudiants sélectionnés au parent
            if ($request->has('student_ids')) {
                $guardian->students()->attach($request->student_ids);
            }

            return redirect()->route('guardians.index')->with('success', 'Parent créé avec succès.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Échec de la création du parent: ' . $e->getMessage()]);
        }
    }

    public function show(Guardian $guardian)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que le parent appartient à l'école de l'utilisateur
        if ($guardian->school_id != $schoolId) {
            return redirect()->route('guardians.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        $guardian->load(['user', 'students']);
        return view('guardians.show', compact('guardian'));
    }

    public function edit(Guardian $guardian)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que le parent appartient à l'école de l'utilisateur
        if ($guardian->school_id != $schoolId) {
            return redirect()->route('guardians.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        // Récupérer tous les étudiants de l'école pour les associer au parent
        $students = \App\Models\Student::where('school_id', $schoolId)
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        return view('guardians.edit', compact('guardian', 'students'));
    }

    public function update(Request $request, Guardian $guardian)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que le parent appartient à l'école de l'utilisateur
        if ($guardian->school_id != $schoolId) {
            return redirect()->route('guardians.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => "required|email|unique:users,email,{$guardian->user_id}",
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'password' => 'nullable|string|min:8|confirmed',
            'student_ids' => 'nullable|array',
            'student_ids.*' => 'exists:students,id',
        ]);

        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            $guardian->update([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'school_id' => $schoolId,
            ]);

            $user = $guardian->user;
            $user->update([
                'name' => $validated['first_name'] . ' ' . $validated['last_name'],
                'email' => $validated['email'],
                'password' => $validated['password'] ? Hash::make($validated['password']) : $user->password,
                'school_id' => $schoolId,
            ]);

            // Mettre à jour les associations d'étudiants
            if ($request->has('student_ids')) {
                $guardian->students()->sync($request->student_ids);
            } else {
                $guardian->students()->detach();
            }

            return redirect()->route('guardians.index')->with('success', 'Parent mis à jour avec succès.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Échec de la mise à jour du parent: ' . $e->getMessage()]);
        }
    }

    public function destroy(Guardian $guardian)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que le parent appartient à l'école de l'utilisateur
        if ($guardian->school_id != $schoolId) {
            return redirect()->route('guardians.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        try {
            $guardian->user->delete(); // Cascade deletes guardian
            return redirect()->route('guardians.index')->with('success', 'Parent supprimé avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la suppression du parent: ' . $e->getMessage()]);
        }
    }
}
