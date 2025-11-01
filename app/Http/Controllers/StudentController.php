<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Guardian;
use App\Models\SchoolYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    // Message d'erreur pour l'accès non autorisé
    private const ERROR_ACCESS_DENIED = 'Vous n\'avez pas accès à cet étudiant.';

    public function __construct()
    {
        $this->middleware(['role:admin'])->except(['index', 'show']);
        $this->middleware(['role:admin|guardian|student'], ['only' => ['show']]);
    }

    public function index(Request $request)
    {
        $query = Student::with(['schoolClass', 'guardians', 'user']);

        // Filtres de recherche
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('identity_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filtre par classe
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->input('class_id'));
        }

        // Filtre par genre
        if ($request->filled('gender')) {
            $query->where('gender', $request->input('gender'));
        }

        // Filtre par âge
        if ($request->filled('age_range')) {
            $ageRange = $request->input('age_range');
            if ($ageRange === 'under_12') {
                $query->whereDate('birth_date', '>', now()->subYears(12));
            } elseif ($ageRange === '12_to_15') {
                $query->whereDate('birth_date', '<=', now()->subYears(12))
                      ->whereDate('birth_date', '>', now()->subYears(15));
            } elseif ($ageRange === '15_to_18') {
                $query->whereDate('birth_date', '<=', now()->subYears(15))
                      ->whereDate('birth_date', '>', now()->subYears(18));
            } elseif ($ageRange === 'over_18') {
                $query->whereDate('birth_date', '<=', now()->subYears(18));
            }
        }

        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Récupérer les classes pour le filtre, filtrées par école
        $classes = SchoolClass::where('school_id', $schoolId)->get();

        // Pagination avec conservation des paramètres de recherche
        $students = $query->paginate(10)->withQueryString();

        return view('students.index', compact('students', 'classes'));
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

        // Filtrer les classes par école et par année scolaire active
        $classes = SchoolClass::where('school_id', $schoolId);
        if ($activeYear) {
            $classes = $classes->where('school_year_id', $activeYear->id);
        }
        $classes = $classes->get();

        // Filtrer les parents par école
        $guardians = Guardian::where('school_id', $schoolId)->get();

        return view('students.create', compact('classes', 'guardians', 'activeYear'));
    }

    public function store(Request $request)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // First, check if the email already exists
        $email = $request->input('email');
        $existingUser = User::where('email', $email)->first();

        if ($existingUser) {
            return back()->withInput()->withErrors(['email' => 'Cette adresse email est déjà utilisée. Veuillez en choisir une autre.']);
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email',  // Removed unique constraint as we check it manually above
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'postal_code' => 'nullable|string',
            'country' => 'nullable|string',
            'gender' => 'nullable|string|max:10',
            'marital_status' => 'nullable|string|max:20',
            'nationality' => 'nullable|string',
            'identity_number' => 'nullable|string',
            // Matricule is now auto-generated, so we don't need to validate it
            'guardian_name' => 'nullable|string',
            'guardian_phone' => 'nullable|string',
            'guardian_address' => 'nullable|string',
            'birth_date' => 'required|date',
            'class_id' => 'nullable|exists:school_classes,id',
            'guardian_ids' => 'nullable|array',
            'guardian_ids.*' => 'exists:guardians,id',
            'password' => 'required|string|min:8|confirmed',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Begin transaction to ensure all operations succeed or fail together
            DB::beginTransaction();

            $user = User::create([
                'name' => $validated['first_name'] . ' ' . $validated['last_name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'school_id' => $schoolId,
            ]);
            $user->assignRole('student');

            // Gérer l'upload d'image si présent
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('students', 'public');
            }

            // Matricule will be auto-generated by the model if not provided
            $student = Student::create([
                'user_id' => $user->id,
                'school_id' => $schoolId,
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'city' => $validated['city'] ?? null,
                'postal_code' => $validated['postal_code'] ?? null,
                'country' => $validated['country'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'marital_status' => $validated['marital_status'] ?? null,
                'nationality' => $validated['nationality'] ?? null,
                'identity_number' => $validated['identity_number'] ?? null,
                // Matricule will be auto-generated by the model
                'guardian_name' => $validated['guardian_name'] ?? null,
                'guardian_phone' => $validated['guardian_phone'] ?? null,
                'guardian_address' => $validated['guardian_address'] ?? null,
                'birth_date' => $validated['birth_date'],
                'class_id' => $validated['class_id'],
                'image' => $imagePath,
            ]);

            if (!empty($validated['guardian_ids'])) {
                $student->guardians()->sync($validated['guardian_ids']);
            }

            // Commit the transaction
            DB::commit();

            return redirect()->route('students.index')->with('success', 'Étudiant créé avec succès.');
        } catch (\Exception $e) {
            // Rollback the transaction in case of error
            DB::rollBack();

            // If the error is related to a duplicate email that wasn't caught earlier
            if (strpos($e->getMessage(), 'Duplicate entry') !== false && strpos($e->getMessage(), 'email') !== false) {
                return back()->withInput()->withErrors(['email' => 'Cette adresse email est déjà utilisée. Veuillez en choisir une autre.']);
            }

            return back()->withInput()->withErrors(['error' => 'Échec de la création de l\'étudiant: ' . $e->getMessage()]);
        }
    }

    public function show(Student $student)
    {
        $user = Auth::user();

        // Si l'utilisateur est un étudiant, vérifier qu'il accède à son propre profil
        if (request()->user() && request()->user()->hasRole('student')) {
            $currentStudent = Student::where('user_id', $user->id)->first();

            // Si l'étudiant essaie d'accéder à un profil qui n'est pas le sien, renvoyer une erreur 403
            if (!$currentStudent || $currentStudent->id !== $student->id) {
                abort(403, 'Vous n\'êtes pas autorisé à voir le profil d\'un autre étudiant.');
            }
        }

        // Si l'utilisateur est un parent, vérifier qu'il accède au profil de son enfant
        if (request()->user() && request()->user()->hasRole('guardian')) {
            $guardian = Guardian::where('user_id', $user->id)->first();

            // Si le parent essaie d'accéder au profil d'un étudiant qui n'est pas son enfant, renvoyer une erreur 403
            if (!$guardian || !$guardian->students->contains($student->id)) {
                abort(403, 'Vous n\'êtes pas autorisé à voir le profil de cet étudiant.');
            }
        }

        $student->load(['schoolClass', 'guardians']);
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que l'étudiant appartient à l'école de l'utilisateur
        if ($student->school_id != $schoolId) {
            return redirect()->route('students.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        // Récupérer l'année scolaire active pour cette école
        $activeYear = SchoolYear::where('is_active', true)
            ->where('school_id', $schoolId)
            ->first();

        // Filtrer les classes par école et par année scolaire active
        $classes = SchoolClass::where('school_id', $schoolId);
        if ($activeYear) {
            $classes = $classes->where('school_year_id', $activeYear->id);
        }
        $classes = $classes->get();

        // Filtrer les parents par école
        $guardians = Guardian::where('school_id', $schoolId)->get();

        return view('students.edit', compact('student', 'classes', 'guardians', 'activeYear'));
    }

    public function update(Request $request, Student $student)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que l'étudiant appartient à l'école de l'utilisateur
        if ($student->school_id != $schoolId) {
            return redirect()->route('students.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => "required|email|unique:users,email,{$student->user_id}",
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'postal_code' => 'nullable|string',
            'country' => 'nullable|string',
            'gender' => 'nullable|string|max:10',
            'marital_status' => 'nullable|string|max:20',
            'nationality' => 'nullable|string',
            'identity_number' => 'nullable|string',
            'matricule' => 'nullable|string|unique:students,matricule,'.$student->id.',id,school_id,'.$schoolId,
            'guardian_name' => 'nullable|string',
            'guardian_phone' => 'nullable|string',
            'guardian_address' => 'nullable|string',
            'birth_date' => 'required|date',
            'class_id' => 'nullable|exists:school_classes,id',
            'guardian_ids' => 'nullable|array',
            'guardian_ids.*' => 'exists:guardians,id',
            'password' => 'nullable|string|min:8|confirmed',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            // Gérer l'upload d'image si présent
            $imagePath = $student->image;
            if ($request->hasFile('image')) {
                // Supprimer l'ancienne image si elle existe
                if ($student->image) {
                    Storage::disk('public')->delete($student->image);
                }
                $imagePath = $request->file('image')->store('students', 'public');
            }

            // Matricule will be kept if it exists, otherwise it will be auto-generated on save

            $student->update([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'city' => $validated['city'] ?? null,
                'postal_code' => $validated['postal_code'] ?? null,
                'country' => $validated['country'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'marital_status' => $validated['marital_status'] ?? null,
                'nationality' => $validated['nationality'] ?? null,
                'identity_number' => $validated['identity_number'] ?? null,
                'matricule' => $validated['matricule'] ?? $student->matricule,
                'guardian_name' => $validated['guardian_name'] ?? null,
                'guardian_phone' => $validated['guardian_phone'] ?? null,
                'guardian_address' => $validated['guardian_address'] ?? null,
                'birth_date' => $validated['birth_date'],
                'class_id' => $validated['class_id'],
                'school_id' => $schoolId,
                'image' => $imagePath,
            ]);

            $user = $student->user;
            $user->update([
                'name' => $validated['first_name'] . ' ' . $validated['last_name'],
                'email' => $validated['email'],
                'password' => $validated['password'] ? Hash::make($validated['password']) : $user->password,
                'school_id' => $schoolId,
            ]);

            $student->guardians()->sync($validated['guardian_ids'] ?? []);

            return redirect()->route('students.index')->with('success', 'Étudiant mis à jour avec succès.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Échec de la mise à jour de l\'étudiant: ' . $e->getMessage()]);
        }
    }

    public function destroy(Student $student)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que l'étudiant appartient à l'école de l'utilisateur
        if ($student->school_id != $schoolId) {
            return redirect()->route('students.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        try {
            // Supprimer l'image de l'étudiant si elle existe
            if ($student->image) {
                Storage::disk('public')->delete($student->image);
            }

            $student->user->delete(); // Cascade deletes student
            return redirect()->route('students.index')->with('success', 'Étudiant supprimé avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la suppression de l\'étudiant: ' . $e->getMessage()]);
        }
    }

    /**
     * Met à jour la photo de profil de l'étudiant
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Student  $student
     * @return \Illuminate\Http\Response
     */
    public function updatePhoto(Request $request, Student $student)
    {
        // Vérifier que l'utilisateur a le droit de modifier cet étudiant
        $schoolId = app('school_id') ?? Auth::user()->school_id;
        if ($student->school_id != $schoolId) {
            return redirect()->route('students.show', $student)
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Supprimer l'ancienne image si elle existe
            if ($student->image) {
                Storage::disk('public')->delete($student->image);
            }

            // Stocker la nouvelle image
            $imagePath = $request->file('image')->store('students', 'public');

            // Mettre à jour l'étudiant
            $student->update([
                'image' => $imagePath,
            ]);

            return redirect()->route('students.show', $student)
                ->with('success', 'Photo de profil mise à jour avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la mise à jour de la photo: ' . $e->getMessage()]);
        }
    }

    /**
     * Supprime la photo de profil de l'étudiant
     *
     * @param  \App\Models\Student  $student
     * @return \Illuminate\Http\Response
     */
    public function deletePhoto(Student $student)
    {
        // Vérifier que l'utilisateur a le droit de modifier cet étudiant
        $schoolId = app('school_id') ?? Auth::user()->school_id;
        if ($student->school_id != $schoolId) {
            return redirect()->route('students.show', $student)
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        try {
            // Supprimer l'image si elle existe
            if ($student->image) {
                Storage::disk('public')->delete($student->image);

                // Mettre à jour l'étudiant
                $student->update([
                    'image' => null,
                ]);

                return redirect()->route('students.show', $student)
                    ->with('success', 'Photo de profil supprimée avec succès.');
            }

            return redirect()->route('students.show', $student)
                ->with('info', 'Aucune photo de profil à supprimer.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la suppression de la photo: ' . $e->getMessage()]);
        }
    }
}
