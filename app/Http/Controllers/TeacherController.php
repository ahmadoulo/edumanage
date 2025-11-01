<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class TeacherController extends Controller
{
    // Message d'erreur pour l'accès non autorisé
    private const ERROR_ACCESS_DENIED = 'Vous n\'avez pas accès à cet enseignant.';

    public function __construct()
    {
        $this->middleware(['role:admin']);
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

        // Récupérer les paramètres de filtrage
        $search = $request->input('search');
        $classFilter = $request->input('class');
        $sortBy = $request->input('sort_by', 'last_name');
        $sortOrder = $request->input('sort_order', 'asc');

        // Construire la requête
        $query = Teacher::with(['user', 'classes', 'subjects'])
            ->where('school_id', $schoolId);

        // Appliquer le filtre de recherche
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Appliquer le filtre de classe
        if ($classFilter) {
            $query->whereHas('classes', function($q) use ($classFilter) {
                $q->where('school_classes.id', $classFilter);
            });
        }

        // Appliquer le tri
        $query->orderBy($sortBy, $sortOrder);

        // Paginer les résultats
        $teachers = $query->paginate(10)
            ->appends($request->except('page'));

        // Récupérer toutes les classes pour le filtre
        $classes = \App\Models\SchoolClass::where('school_id', $schoolId)
            ->orderBy('name')
            ->get();

        return view('teachers.index', compact('teachers', 'classes', 'search', 'classFilter', 'sortBy', 'sortOrder'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'password' => 'required|string|min:8|confirmed',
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
            $user->assignRole('teacher');

            $teacher = Teacher::create([
                'user_id' => $user->id,
                'school_id' => $schoolId,
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
            ]);

            return redirect()->route('teachers.index')->with('success', 'Enseignant créé avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la création de l\'enseignant: ' . $e->getMessage()]);
        }
    }

    public function show(Teacher $teacher)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que l'enseignant appartient à l'école de l'utilisateur
        if ($teacher->school_id != $schoolId) {
            return redirect()->route('teachers.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        $teacher->load(['user', 'classes']);
        return view('teachers.show', compact('teacher'));
    }

    public function edit(Teacher $teacher)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que l'enseignant appartient à l'école de l'utilisateur
        if ($teacher->school_id != $schoolId) {
            return redirect()->route('teachers.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que l'enseignant appartient à l'école de l'utilisateur
        if ($teacher->school_id != $schoolId) {
            return redirect()->route('teachers.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => "required|email|unique:teachers,email,{$teacher->id}|unique:users,email,{$teacher->user_id}",
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            $teacher->update([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'school_id' => $schoolId,
            ]);

            $user = $teacher->user;
            $user->update([
                'name' => $validated['first_name'] . ' ' . $validated['last_name'],
                'email' => $validated['email'],
                'password' => $validated['password'] ? Hash::make($validated['password']) : $user->password,
                'school_id' => $schoolId,
            ]);

            return redirect()->route('teachers.index')->with('success', 'Enseignant mis à jour avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la mise à jour de l\'enseignant: ' . $e->getMessage()]);
        }
    }

    public function destroy(Teacher $teacher)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que l'enseignant appartient à l'école de l'utilisateur
        if ($teacher->school_id != $schoolId) {
            return redirect()->route('teachers.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        try {
            $teacher->user->delete(); // Cascade deletes teacher via foreign key
            return redirect()->route('teachers.index')->with('success', 'Enseignant supprimé avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la suppression de l\'enseignant: ' . $e->getMessage()]);
        }
    }
}
