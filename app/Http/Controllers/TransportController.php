<?php

namespace App\Http\Controllers;

use App\Models\ChefourRoute;
use App\Models\Transport;
use App\Models\Student;
use App\Models\Guardian;
use App\Models\School;
use App\Models\Ville;
use DB;
use App\Models\TransportProblemReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TransportController extends Controller
{
    // Message d'erreur pour l'accès non autorisé
    private const ERROR_ACCESS_DENIED = 'Vous n\'avez pas accès à ce transport.';

    public function __construct()
    {
        $this->middleware(['role:admin'])->except(['trackTransports', 'getLocation', 'studentsListe', 'routes', 'attendance', 'reportProblemes']);
        $this->middleware(['auth'])->only(['trackTransports', 'getLocation']);
        $this->middleware(['auth', 'role:admin'])->only(['gpsSimulator']);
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

            $query = Transport::query();

            // Filtrer par école
            $query->where('school_id', $schoolId);

            // Filtre par numéro de véhicule
            if ($request->filled('vehicle_number')) {
                $query->where('vehicle_number', 'like', '%' . $request->input('vehicle_number') . '%');
            }

            // Filtre par nom du conducteur
            if ($request->filled('driver_name')) {
                $query->where('driver_name', 'like', '%' . $request->input('driver_name') . '%');
            }

            // Filtre par statut
            if ($request->filled('status')) {
                $query->where('status', $request->input('status'));
            }

            // Filtre par capacité
            if ($request->filled('capacity_min')) {
                $query->where('capacity', '>=', $request->input('capacity_min'));
            }

            if ($request->filled('capacity_max')) {
                $query->where('capacity', '<=', $request->input('capacity_max'));
            }

            // Filtre par disponibilité
            if ($request->filled('availability')) {
                if ($request->input('availability') === 'available') {
                    $query->whereRaw('(SELECT COUNT(*) FROM student_transport WHERE transport_id = transports.id AND status = "active") < capacity');
                } elseif ($request->input('availability') === 'full') {
                    $query->whereRaw('(SELECT COUNT(*) FROM student_transport WHERE transport_id = transports.id AND status = "active") >= capacity');
                }
            }

            // Tri
            if ($request->filled('sort')) {
                $sort = $request->input('sort');
                if ($sort === 'vehicle_asc') {
                    $query->orderBy('vehicle_number', 'asc');
                } elseif ($sort === 'vehicle_desc') {
                    $query->orderBy('vehicle_number', 'desc');
                } elseif ($sort === 'capacity_asc') {
                    $query->orderBy('capacity', 'asc');
                } elseif ($sort === 'capacity_desc') {
                    $query->orderBy('capacity', 'desc');
                }
            }

                
                

                $transports = $query->paginate(10)->withQueryString();
                return view('transports.index', compact('transports'));
        }

    public function create()
    {
        return view('transports.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_number' => 'required|string|max:50|unique:transports',
            'driver_name' => 'required|string|max:255',
            'driver_email' => 'required|email|unique:users,email',
            'driver_password' => 'required|string|min:8',
            'route_description' => 'required|string',
            'capacity' => 'required|integer|min:1',
            'gps_id' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
            'current_location' => 'nullable|string|max:255',
            'estimated_arrival_time' => 'nullable|date_format:H:i',
        ]);

        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            // Créer le conducteur
            $driver = \App\Models\User::create([
                'name' => $validated['driver_name'],
                'email' => $validated['driver_email'],
                'password' => Hash::make($validated['driver_password']),
                'school_id' => $schoolId,
            ]);
            $driver->assignRole('conducteur');

            // Préparer les données pour le transport
            $validated['school_id'] = $schoolId;
            $validated['driver_id'] = $driver->id;

            // Supprimer les champs inutiles pour la table transports
            unset($validated['driver_email'], $validated['driver_password']);

            // Créer le transport
            Transport::create($validated);

            return redirect()->route('transports.index')->with('success', 'Transport et conducteur créés avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la création : ' . $e->getMessage()]);
        }
    }


    public function show(Transport $transport)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que le transport appartient à l'école de l'utilisateur
        if ($transport->school_id != $schoolId) {
            return redirect()->route('transports.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        $transport->load('students');
        return view('transports.show', compact('transport'));
    }

    public function edit(Transport $transport)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que le transport appartient à l'école de l'utilisateur
        if ($transport->school_id != $schoolId) {
            return redirect()->route('transports.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        return view('transports.edit', compact('transport'));
    }

    public function update(Request $request, Transport $transport)
    {
        $validated = $request->validate([
            'vehicle_number' => 'required|string|max:50|unique:transports,vehicle_number,' . $transport->id,
            'driver_name' => 'required|string|max:255',
            'route_description' => 'required|string',
            'capacity' => 'required|integer|min:1',
            'gps_id' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            // Vérifier que le transport appartient à l'école de l'utilisateur
            if ($transport->school_id != $schoolId) {
                return redirect()->route('transports.index')
                    ->with('error', self::ERROR_ACCESS_DENIED);
            }

            // Ajouter l'ID de l'école aux données validées
            $validated['school_id'] = $schoolId;

            $transport->update($validated);
            return redirect()->route('transports.index')->with('success', 'Transport mis à jour avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la mise à jour du transport : ' . $e->getMessage()]);
        }
    }

    public function destroy(Transport $transport)
    {
        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            // Vérifier que le transport appartient à l'école de l'utilisateur
            if ($transport->school_id != $schoolId) {
                return redirect()->route('transports.index')
                    ->with('error', self::ERROR_ACCESS_DENIED);
            }

            $transport->delete();
            return redirect()->route('transports.index')->with('success', 'Transport supprimé avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la suppression du transport : ' . $e->getMessage()]);
        }
    }

    public function assignStudents(Transport $transport)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que le transport appartient à l'école de l'utilisateur
        if ($transport->school_id != $schoolId) {
            return redirect()->route('transports.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        // Filtrer les étudiants par école
        $students = Student::where('school_id', $schoolId)->get();

        return view('transports.assign-students', compact('transport', 'students'));
    }

    public function storeAssignedStudents(Request $request, Transport $transport)
    {
        $validated = $request->validate([
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,id',
            'start_date' => 'nullable|date',
            'status' => 'required|in:active,inactive',
        ]);

        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            // Vérifier que le transport appartient à l'école de l'utilisateur
            if ($transport->school_id != $schoolId) {
                return redirect()->route('transports.index')
                    ->with('error', self::ERROR_ACCESS_DENIED);
            }

            // Vérifier que les étudiants appartiennent à la même école
            $studentCount = Student::whereIn('id', $validated['student_ids'])
                ->where('school_id', $schoolId)
                ->count();

            if ($studentCount != count($validated['student_ids'])) {
                return back()->withErrors(['error' => 'Certains étudiants n\'appartiennent pas à votre école.']);
            }

            $transport->students()->syncWithoutDetaching(
                collect($validated['student_ids'])->mapWithKeys(function ($student_id) use ($validated) {
                    return [$student_id => [
                        'start_date' => $validated['start_date'],
                        'status' => $validated['status'],
                    ]];
                })->toArray()
            );

            return redirect()->route('transports.show', $transport)->with('success', 'Étudiants assignés avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de l\'assignation des étudiants : ' . $e->getMessage()]);
        }
    }

    /**
     * Update the location of a transport
     */
    public function updateLocation(Request $request, Transport $transport)
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'estimated_arrival_time' => 'nullable|string',
        ]);

        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            // Vérifier que le transport appartient à l'école de l'utilisateur
            if ($transport->school_id != $schoolId) {
                return response()->json([
                    'success' => false,
                    'message' => self::ERROR_ACCESS_DENIED
                ], 403);
            }

            $transport->updateLocation($validated['latitude'], $validated['longitude']);

            if (isset($validated['estimated_arrival_time'])) {
                $transport->updateEstimatedArrivalTime($validated['estimated_arrival_time']);
            }

            return response()->json([
                'success' => true,
                'message' => 'Position du transport mise à jour avec succès',
                'data' => [
                    'transport_id' => $transport->id,
                    'current_location' => $transport->current_location,
                    'last_updated' => $transport->last_updated,
                    'estimated_arrival_time' => $transport->estimated_arrival_time,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Échec de la mise à jour de la position : ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get the current location of a transport
     */
    public function getLocation(Transport $transport)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que le transport appartient à l'école de l'utilisateur
        if ($transport->school_id != $schoolId) {
            return response()->json([
                'success' => false,
                'message' => self::ERROR_ACCESS_DENIED
            ], 403);
        }

        // Parse current_location to lat/lng if possible
        $lat = null;
        $lng = null;
        if (!empty($transport->current_location)) {
            $parts = explode(',', $transport->current_location);
            if (count($parts) === 2) {
                $lat = floatval(trim($parts[0]));
                $lng = floatval(trim($parts[1]));
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'transport_id' => $transport->id,
                'vehicle_number' => $transport->vehicle_number,
                'driver_name' => $transport->driver_name,
                'capacity' => $transport->capacity,
                'available_seats' => $transport->available_seats,
                'current_location' => $transport->current_location,
                'latitude' => $lat,
                'longitude' => $lng,
                'last_updated' => $transport->last_updated ? $transport->last_updated->diffForHumans() : null,
                'estimated_arrival_time' => $transport->estimated_arrival_time,
                'status' => $transport->status,
                'route_description' => $transport->route_description,
            ]
        ]);
    }

    /**
     * Show the transport tracking page for parents
     */
    public function trackTransports()
    {
        $user = Auth::user();
        $transports = collect();

        // Get current school ID
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif ($user && $user->school_id) {
            $schoolId = $user->school_id;
        }

        if ($user->hasRole('guardian')) {
            // Get the parent's guardian record
            $guardian = Guardian::where('user_id', $user->id)->first();

            if ($guardian) {
                // Get the guardian's student IDs through the pivot table
                $studentIds = $guardian->students()->pluck('students.id');

                // Get transports with only the guardian's students
                $transports = Transport::with(['students' => function ($query) use ($studentIds) {
                    $query->whereIn('students.id', $studentIds)
                        ->select('students.id', 'students.first_name', 'students.last_name');
                }])
                    ->whereHas('students', function ($query) use ($studentIds) {
                        $query->whereIn('student_id', $studentIds)
                            ->where('student_transport.status', 'active');
                    })
                        ->where('transports.status', 'active')
                        ->where('transports.school_id', $schoolId)
                        ->get()
                    ->map(function ($transport) use ($studentIds) {
                        // Filter students to only include those belonging to this guardian
                        $transport->students = $transport->students->whereIn('id', $studentIds);
                        return $transport;
                    });
            }
        } elseif ($user->hasRole('student')) {
            $student = Student::where('user_id', $user->id)->first();

            if ($student) {
                $transports = $student->transports()
                    ->where('transports.status', 'active')
                    ->where('student_transport.status', 'active')
                    ->where('transports.school_id', $schoolId)
                    ->get();
            }
        } elseif ($user->hasRole('admin') || $user->hasRole('teacher')) {
            $transports = Transport::with('students')
                ->where('transports.status', 'active')
                ->where('transports.school_id', $schoolId)
                ->get();
        }

        return view('transports.track', compact('transports'));
    }

    /**
     * Show the GPS simulator page.
     */
    public function gpsSimulator()
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Récupérer tous les transports actifs
        $transports = Transport::where('transports.status', 'active')
            ->where('transports.school_id', $schoolId)
            ->get();

            $villes = Ville::with('routes')->get();

        return view('transports.gps-simulator', compact('transports','villes'));
    }

    // students list belong to this driver or transport
    public function studentsListe()
    {
        $user = Auth::user();
        // Find transports assigned to this conducteur (by name only)
        $transports = Transport::where('driver_name', $user->name)->get();
        $students = collect();
        foreach ($transports as $transport) {
            $students = $students->merge($transport->students);
        }
        $students = $students->unique('id');
        return view('transports.students-liste', compact('students', 'transports'));
    }

    // route must be followed by the driver or transport
    public function routes()
    {
        $user = Auth::user();
        $transports = Transport::where('driver_name', $user->name)->get();
        // Assuming each transport has a 'route_description' field
        $routes = $transports->pluck('route_description');
        return view('transports.routes', compact('routes', 'transports'));
    }

    // students attendance
    public function attendance()
    {
        $user = Auth::user();
        $transports = Transport::where('driver_name', $user->name)->get();
        $students = collect();
        foreach ($transports as $transport) {
            $students = $students->merge($transport->students);
        }
        $students = $students->unique('id');
        // Assuming there is an 'absences' relationship on Student
        $attendanceData = [];
        foreach ($students as $student) {
            $attendanceData[] = [
                'student' => $student,
                'absences' => $student->absences ?? collect(),
            ];
        }
        return view('transports.attendance', compact('attendanceData', 'transports'));
    }

    // report problemes for driver
    public function reportProblemes()
    {
        $user = Auth::user();
        // Only show an empty list or implement if Problem model exists
        $problems = TransportProblemReport::with('user')->latest()->paginate(10);
        return view('transports.reports-problemes', compact('problems'));
    }

    public function storeTrager(Request $request)
    {
        // Validation des données
        $request->validate([
            'driver_id' => 'required|integer|exists:transports,id',
            'quartiers' => 'required|array|min:1',
            'quartiers.*' => 'required|integer|exists:routes,id',
        ]);

        // Démarrer une transaction
    DB::beginTransaction();

    try {
        $chefourId = $request->driver_id;
        $qartyIds = $request->quartiers;
        $villeId = $request->ville_id;
        // 2. Créer les associations dans la table pivot
        $associations = [];
        foreach ($qartyIds as $qartyId) {
            $associations[] = [
                'chefour_id' => $chefourId,
                'route_id' => $qartyId,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Utilisation d'insert pour une insertion en masse
        DB::table('chefour_route')->insert($associations);

        // Valider la transaction
        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Trajet créé avec succès!',
            'data' => [
                'chefour_id' => $chefourId,
                'routes' => $qartyIds
            ]
        ]);

    } catch (\Exception $e) {
        // Annuler la transaction en cas d'erreur
        DB::rollBack();
        
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la création du trajet: ' . $e->getMessage()
        ], 500);
    }
}
}   