<?php

namespace App\Http\Controllers;

use App\Models\Bulletin;
use App\Models\Grade;
use App\Models\Guardian;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentTransfer;
use App\Models\User;
use App\Services\BackupService;
use App\Mail\StudentTransferMail;
use App\Exports\CsvExporter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class StudentTransferController extends Controller
{
    // Message d'erreur pour l'accès non autorisé
    private const ERROR_ACCESS_DENIED = 'Vous n\'avez pas accès à ce transfert.';

    public function __construct()
    {
        // No middleware for now, but can be added if needed
    }

    /**
     * Get the current school ID from the application or authenticated user.
     *
     * @return int|null
     */
    private function getCurrentSchoolId(): ?int
    {
        return app()->has('school_id') ? app('school_id') : (Auth::check() ? Auth::user()->school_id : null);
    }

    /**
     * Exporter les transferts au format CSV
     */
    public function export(Request $request)
    {
        $schoolId = $this->getCurrentSchoolId();

        // Validate input parameters
        $validator = Validator::make($request->all(), [
            'status' => 'nullable|in:pending,approved,rejected,completed',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Build query
        $query = StudentTransfer::query();

        if ($schoolId) {
            $query->where(function ($q) use ($schoolId) {
                $q->where('from_school_id', $schoolId)
                  ->orWhere('to_school_id', $schoolId);
            });
        }

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        // Fetch transfers with relationships
        $transfers = $query->with(['student', 'fromSchool', 'toSchool', 'requestedBy', 'approvedBy'])
                          ->orderBy('created_at', 'desc')
                          ->get();

        // Prepare data for export
        $data = $transfers->map(function ($transfer) {
            $studentName = $transfer->student
                ? $transfer->student->first_name . ' ' . $transfer->student->last_name
                : 'Élève supprimé';

            $matricule = $transfer->student ? ($transfer->student->matricule ?? 'Non défini') : 'Non disponible';

            $status = match ($transfer->status) {
                'pending' => 'En attente',
                'approved' => 'Approuvé',
                'rejected' => 'Rejeté',
                'completed' => 'Complété',
                default => $transfer->status,
            };

            return [
                $transfer->id,
                $studentName,
                $matricule,
                $transfer->fromSchool->name,
                $transfer->toSchool->name,
                $status,
                Str::limit($transfer->reason, 100), // Limit reason length
                $transfer->rejection_reason ?? 'N/A',
                $transfer->requestedBy ? $transfer->requestedBy->name : 'Utilisateur inconnu',
                $transfer->approvedBy ? $transfer->approvedBy->name : 'Non applicable',
                $transfer->created_at->format('d/m/Y H:i'),
                $transfer->approved_at ? $transfer->approved_at->format('d/m/Y H:i') : 'N/A',
                $transfer->completed_at ? $transfer->completed_at->format('d/m/Y H:i') : 'N/A',
            ];
        });

        $headers = [
            'ID',
            'Élève',
            'Matricule',
            'École d\'origine',
            'École de destination',
            'Statut',
            'Raison du transfert',
            'Raison du rejet',
            'Demandé par',
            'Approuvé par',
            'Date de demande',
            'Date d\'approbation',
            'Date de complétion',
        ];

        $filename = 'transferts_eleves_' . now()->format('Y-m-d_His') . '.csv';

        return CsvExporter::export($data, $headers, $filename);
    }

    /**
     * Display a listing of the transfers.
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

        // Récupérer les transferts en fonction du rôle de l'utilisateur
        $user = Auth::user();
        // Vérifier si l'utilisateur a le rôle admin
        $isAdmin = false;
        if (method_exists($user, 'hasRole')) {
            $isAdmin = $user->hasRole('admin');
        }

        // Récupérer les paramètres de recherche
        $search = $request->input('search');
        $status = $request->input('status');
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        // Construire la requête de base
        if ($isAdmin) {
            // Les administrateurs voient tous les transferts entrants et sortants de leur école
            $query = StudentTransfer::where(function($q) use ($schoolId) {
                $q->where('from_school_id', $schoolId)
                  ->orWhere('to_school_id', $schoolId);
            });
        } else {
            // Les autres utilisateurs ne voient que les transferts qu'ils ont demandés
            $query = StudentTransfer::where('requested_by_user_id', $user->id);
        }

        // Appliquer les filtres de recherche
        if ($search) {
            $query->whereHas('student', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('matricule', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        // Récupérer les résultats avec les relations
        $transfers = $query->with(['student', 'fromSchool', 'toSchool', 'requestedBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->appends([
                'search' => $search,
                'status' => $status,
                'date_from' => $dateFrom,
                'date_to' => $dateTo
            ]);

        return view('student_transfers.index', compact('transfers', 'search', 'status', 'dateFrom', 'dateTo'));
    }

    /**
     * Show the form for creating a new transfer.
     */
    public function create()
    {
        // Redirect to the global search page
        return redirect()->route('student_transfers.global_search');
    }

    /**
     * Store a newly created transfer in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'to_school_id' => 'required|exists:schools,id',
            'reason' => 'nullable|string',
        ]);

        try {
            // Récupérer l'ID de l'école actuelle
            $schoolId = null;
            if (app()->has('school_id')) {
                $schoolId = app('school_id');
            } elseif (Auth::check() && Auth::user()->school_id) {
                $schoolId = Auth::user()->school_id;
            }

            // Vérifier que l'étudiant appartient à l'école de l'utilisateur
            $student = Student::findOrFail($validated['student_id']);
            if ($student->school_id != $schoolId) {
                return redirect()->route('student_transfers.index')
                    ->with('error', self::ERROR_ACCESS_DENIED);
            }

            // Vérifier que l'école de destination est différente de l'école actuelle
            if ($validated['to_school_id'] == $schoolId) {
                return back()->withErrors(['to_school_id' => 'L\'école de destination doit être différente de l\'école actuelle.']);
            }

            // Créer le transfert
            $transfer = StudentTransfer::create([
                'student_id' => $validated['student_id'],
                'from_school_id' => $schoolId,
                'to_school_id' => $validated['to_school_id'],
                'requested_by_user_id' => Auth::id(),
                'status' => 'pending',
                'reason' => $validated['reason'],
            ]);

            // Charger les relations pour l'email
            $transfer->load(['student', 'fromSchool', 'toSchool', 'requestedBy']);

            try {
                // Envoyer un email à l'administrateur de l'école de destination
                $destinationSchool = School::find($validated['to_school_id']);
                if ($destinationSchool) {
                    // Récupérer les administrateurs de l'école de destination
                    // Vérifier si la table roles existe
                    $adminUsers = [];
                    try {
                        $adminUsers = User::whereHas('roles', function($q) {
                            $q->where('name', 'admin');
                        })->where('school_id', $destinationSchool->id)->get();
                    } catch (\Exception $e) {
                        // Si la table roles n'existe pas, récupérer tous les utilisateurs de l'école
                        $adminUsers = User::where('school_id', $destinationSchool->id)->get();
                        Log::warning('Impossible de filtrer par rôle admin, récupération de tous les utilisateurs', [
                            'school_id' => $destinationSchool->id,
                            'error' => $e->getMessage()
                        ]);
                    }

                    foreach ($adminUsers as $admin) {
                        Mail::to($admin->email)->send(new StudentTransferMail($transfer, 'requested'));
                    }

                    Log::info('Email de demande de transfert envoyé', [
                        'transfer_id' => $transfer->id,
                        'to_school_id' => $validated['to_school_id']
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Erreur lors de l\'envoi de l\'email de demande de transfert', [
                    'transfer_id' => $transfer->id,
                    'error' => $e->getMessage()
                ]);
            }

            return redirect()->route('student_transfers.index')
                ->with('success', 'Demande de transfert créée avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la création de la demande de transfert : ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified transfer.
     */
    public function show(StudentTransfer $studentTransfer)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que le transfert concerne l'école de l'utilisateur
        if ($studentTransfer->from_school_id != $schoolId && $studentTransfer->to_school_id != $schoolId) {
            return redirect()->route('student_transfers.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        $studentTransfer->load(['student', 'fromSchool', 'toSchool', 'requestedBy', 'approvedBy', 'completedBy']);
        return view('student_transfers.show', compact('studentTransfer'));
    }

    /**
     * Approve a transfer request.
     */
    public function approve(StudentTransfer $studentTransfer)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que l'utilisateur appartient à l'école d'origine uniquement
        if ($studentTransfer->from_school_id != $schoolId) {
            return redirect()->route('student_transfers.index')
                ->with('error', 'Seule l\'école d\'origine peut approuver un transfert.');
        }

        // Vérifier que le transfert est en attente
        if (!$studentTransfer->isPending()) {
            return redirect()->route('student_transfers.show', $studentTransfer)
                ->with('error', 'Ce transfert ne peut plus être approuvé.');
        }

        try {
            // Mettre à jour le statut du transfert
            $studentTransfer->update([
                'status' => 'approved',
                'approved_by_user_id' => Auth::id(),
                'approved_at' => now(),
            ]);

            // Charger les relations pour l'email
            $studentTransfer->load(['student', 'fromSchool', 'toSchool', 'requestedBy', 'approvedBy']);

            // Créer une sauvegarde des données de l'étudiant
            if ($studentTransfer->student) {
                try {
                    $backupService = new BackupService();
                    $backupPath = $backupService->backupStudentData($studentTransfer->student, $studentTransfer);

                    Log::info('Sauvegarde des données de l\'étudiant créée', [
                        'transfer_id' => $studentTransfer->id,
                        'student_id' => $studentTransfer->student_id,
                        'backup_path' => $backupPath
                    ]);
                } catch (\Exception $e) {
                    Log::error('Erreur lors de la sauvegarde des données de l\'étudiant', [
                        'transfer_id' => $studentTransfer->id,
                        'student_id' => $studentTransfer->student_id,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            // Envoyer des emails de notification
            try {
                // Email à l'administrateur qui a fait la demande
                if ($studentTransfer->requestedBy) {
                    Mail::to($studentTransfer->requestedBy->email)
                        ->send(new StudentTransferMail($studentTransfer, 'approved'));
                }

                // Email à l'étudiant et/ou ses tuteurs
                if ($studentTransfer->student && $studentTransfer->student->user) {
                    Mail::to($studentTransfer->student->user->email)
                        ->send(new StudentTransferMail($studentTransfer, 'approved'));

                    // Envoyer aux tuteurs si disponibles
                    foreach ($studentTransfer->student->guardians as $guardian) {
                        if ($guardian->user && $guardian->user->email) {
                            Mail::to($guardian->user->email)
                                ->send(new StudentTransferMail($studentTransfer, 'approved'));
                        }
                    }
                }

                Log::info('Emails d\'approbation de transfert envoyés', [
                    'transfer_id' => $studentTransfer->id
                ]);
            } catch (\Exception $e) {
                Log::error('Erreur lors de l\'envoi des emails d\'approbation', [
                    'transfer_id' => $studentTransfer->id,
                    'error' => $e->getMessage()
                ]);
            }

            return redirect()->route('student_transfers.show', $studentTransfer)
                ->with('success', 'Transfert approuvé avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de l\'approbation du transfert : ' . $e->getMessage()]);
        }
    }

    /**
     * Reject a transfer request.
     */
    public function reject(Request $request, StudentTransfer $studentTransfer)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string',
        ]);

        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que l'utilisateur appartient à l'école d'origine uniquement
        if ($studentTransfer->from_school_id != $schoolId) {
            return redirect()->route('student_transfers.index')
                ->with('error', 'Seule l\'école d\'origine peut rejeter un transfert.');
        }

        // Vérifier que le transfert est en attente
        if (!$studentTransfer->isPending()) {
            return redirect()->route('student_transfers.show', $studentTransfer)
                ->with('error', 'Ce transfert ne peut plus être rejeté.');
        }

        try {
            $studentTransfer->update([
                'status' => 'rejected',
                'rejection_reason' => $validated['rejection_reason'],
                'approved_by_user_id' => Auth::id(),
                'approved_at' => now(),
            ]);

            return redirect()->route('student_transfers.show', $studentTransfer)
                ->with('success', 'Transfert rejeté avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec du rejet du transfert : ' . $e->getMessage()]);
        }
    }

    /**
     * Complete a transfer by moving the student to the new school.
     */
    public function complete(StudentTransfer $studentTransfer)
    {
        // Ajouter des logs de débogage détaillés
        Log::info('Début de la méthode complete', [
            'transfer_id' => $studentTransfer->id,
            'student_id' => $studentTransfer->student_id,
            'from_school_id' => $studentTransfer->from_school_id,
            'to_school_id' => $studentTransfer->to_school_id,
            'status' => $studentTransfer->status,
            'user_id' => Auth::id(),
        ]);

        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
            Log::info('School ID récupéré depuis app container', ['school_id' => $schoolId]);
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
            Log::info('School ID récupéré depuis l\'utilisateur authentifié', ['school_id' => $schoolId]);
        }

        // Vérifier que l'utilisateur appartient à l'école de destination uniquement
        Log::info('Vérification de l\'appartenance à l\'école de destination', [
            'transfer_to_school_id' => $studentTransfer->to_school_id,
            'user_school_id' => $schoolId,
            'match' => ($studentTransfer->to_school_id == $schoolId)
        ]);

        if ($studentTransfer->to_school_id != $schoolId) {
            Log::warning('Accès refusé: l\'utilisateur n\'appartient pas à l\'école de destination', [
                'transfer_to_school_id' => $studentTransfer->to_school_id,
                'user_school_id' => $schoolId
            ]);
            return redirect()->route('student_transfers.index')
                ->with('error', 'Seule l\'école de destination peut finaliser un transfert.');
        }

        // Vérifier que le transfert est approuvé
        Log::info('Vérification du statut du transfert', [
            'status' => $studentTransfer->status,
            'is_approved' => $studentTransfer->isApproved()
        ]);

        if (!$studentTransfer->isApproved()) {
            Log::warning('Transfert non approuvé', [
                'transfer_id' => $studentTransfer->id,
                'status' => $studentTransfer->status
            ]);
            return redirect()->route('student_transfers.show', $studentTransfer)
                ->with('error', 'Ce transfert doit être approuvé avant d\'être complété.');
        }

        try {
            Log::info('Début de la transaction pour compléter le transfert', [
                'transfer_id' => $studentTransfer->id
            ]);

            DB::beginTransaction();

            // Récupérer l'étudiant directement avec Eloquent
            Log::info('Tentative de récupération de l\'étudiant', [
                'student_id' => $studentTransfer->student_id
            ]);

            $student = Student::find($studentTransfer->student_id);

            // Vérifier si l'étudiant a été trouvé
            if ($student) {
                Log::info('Étudiant trouvé avec Eloquent', [
                    'student_id' => $student->id,
                    'student_name' => $student->first_name . ' ' . $student->last_name,
                    'current_school_id' => $student->school_id
                ]);
            } else {
                // Si l'étudiant n'est pas trouvé, essayer avec une requête SQL directe
                Log::warning('Étudiant non trouvé avec Eloquent, tentative avec SQL direct', [
                    'student_id' => $studentTransfer->student_id
                ]);

                $rawStudent = DB::select("SELECT * FROM students WHERE id = ?", [$studentTransfer->student_id]);

                if (!empty($rawStudent)) {
                    Log::info('Étudiant trouvé avec SQL direct', [
                        'student_id' => $rawStudent[0]->id,
                        'student_name' => $rawStudent[0]->first_name . ' ' . $rawStudent[0]->last_name
                    ]);
                }
            }

            // Vérifier si l'étudiant existe
            if (!$student) {
                // Si nous avons trouvé l'étudiant avec SQL direct, créer un objet Student
                if (!empty($rawStudent)) {
                    Log::info('Création d\'un objet Student à partir des données SQL', [
                        'student_id' => $rawStudent[0]->id
                    ]);

                    $student = new Student();
                    foreach ((array)$rawStudent[0] as $key => $value) {
                        $student->$key = $value;
                    }

                    // S'assurer que l'ID est correctement défini
                    $student->id = $rawStudent[0]->id;

                    Log::info('Objet Student créé avec succès', [
                        'student_id' => $student->id,
                        'student_name' => $student->first_name . ' ' . $student->last_name
                    ]);
                } else {
                    Log::error('Étudiant non trouvé dans la base de données', [
                        'transfer_id' => $studentTransfer->id,
                        'student_id' => $studentTransfer->student_id
                    ]);
                    throw new \Exception('L\'étudiant associé à ce transfert n\'existe pas ou a été supprimé. Veuillez contacter le support technique.');
                }
            }

            // Récupérer l'utilisateur associé à l'étudiant
            Log::info('Tentative de récupération de l\'utilisateur associé à l\'étudiant', [
                'student_id' => $student->id,
                'user_id' => $student->user_id
            ]);

            $user = User::find($student->user_id);

            if ($user) {
                Log::info('Utilisateur trouvé avec Eloquent', [
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'user_email' => $user->email
                ]);
            } else {
                // Si l'utilisateur n'est pas trouvé, essayer avec une requête SQL directe
                Log::warning('Utilisateur non trouvé avec Eloquent, tentative avec SQL direct', [
                    'user_id' => $student->user_id
                ]);

                $rawUser = DB::select("SELECT * FROM users WHERE id = ?", [$student->user_id]);

                if (!empty($rawUser)) {
                    Log::info('Utilisateur trouvé avec SQL direct', [
                        'user_id' => $rawUser[0]->id,
                        'user_name' => $rawUser[0]->name
                    ]);

                    // Créer un objet User à partir des données SQL
                    $user = new User();
                    foreach ((array)$rawUser[0] as $key => $value) {
                        $user->$key = $value;
                    }

                    // S'assurer que l'ID est correctement défini
                    $user->id = $rawUser[0]->id;

                    Log::info('Objet User créé avec succès', [
                        'user_id' => $user->id,
                        'user_name' => $user->name
                    ]);
                } else {
                    Log::error('Utilisateur associé à l\'étudiant non trouvé', [
                        'transfer_id' => $studentTransfer->id,
                        'student_id' => $student->id,
                        'user_id' => $student->user_id
                    ]);
                    throw new \Exception('L\'utilisateur associé à cet étudiant n\'existe pas. Veuillez contacter le support technique.');
                }
            }

            // Mettre à jour l'école de l'élève et définir class_id à NULL
            Log::info('Mise à jour de l\'école de l\'élève', [
                'transfer_id' => $studentTransfer->id,
                'student_id' => $student->id,
                'from_school_id' => $student->school_id,
                'to_school_id' => $studentTransfer->to_school_id
            ]);

            // Mettre à jour l'étudiant avec Eloquent ou SQL direct selon le cas
            try {
                Log::info('Tentative de mise à jour de l\'école de l\'étudiant', [
                    'student_id' => $student->id,
                    'from_school_id' => $student->school_id,
                    'to_school_id' => $studentTransfer->to_school_id
                ]);

                // Utiliser directement SQL pour mettre à jour l'étudiant
                // Cela évite les problèmes avec les modèles Eloquent qui pourraient ne pas être correctement initialisés
                $updatedRows = DB::update("UPDATE students SET school_id = ?, class_id = NULL WHERE id = ?",
                    [$studentTransfer->to_school_id, $student->id]);

                // Mettre à jour l'objet local
                $student->school_id = $studentTransfer->to_school_id;
                $student->class_id = null;

                Log::info('Étudiant mis à jour avec SQL direct', [
                    'student_id' => $student->id,
                    'from_school_id' => $student->school_id,
                    'to_school_id' => $studentTransfer->to_school_id,
                    'updated_rows' => $updatedRows
                ]);
            } catch (\Exception $e) {
                Log::error('Erreur lors de la mise à jour de l\'étudiant', [
                    'student_id' => $student->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                throw new \Exception('Erreur lors de la mise à jour de l\'école de l\'étudiant: ' . $e->getMessage());
            }

            // Mettre à jour l'utilisateur avec Eloquent ou SQL direct selon le cas
            try {
                Log::info('Tentative de mise à jour de l\'école de l\'utilisateur', [
                    'user_id' => $user->id,
                    'from_school_id' => $user->school_id,
                    'to_school_id' => $studentTransfer->to_school_id
                ]);

                // Utiliser directement SQL pour mettre à jour l'utilisateur
                // Cela évite les problèmes avec les modèles Eloquent qui pourraient ne pas être correctement initialisés
                $updatedRows = DB::update("UPDATE users SET school_id = ? WHERE id = ?",
                    [$studentTransfer->to_school_id, $user->id]);

                // Mettre à jour l'objet local
                $user->school_id = $studentTransfer->to_school_id;

                Log::info('Utilisateur mis à jour avec SQL direct', [
                    'user_id' => $user->id,
                    'from_school_id' => $user->school_id,
                    'to_school_id' => $studentTransfer->to_school_id,
                    'updated_rows' => $updatedRows
                ]);
            } catch (\Exception $e) {
                Log::error('Erreur lors de la mise à jour de l\'utilisateur', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                throw new \Exception('Erreur lors de la mise à jour de l\'école de l\'utilisateur: ' . $e->getMessage());
            }

            // Mettre à jour les tuteurs associés à l'étudiant
            try {
                Log::info('Tentative de récupération des tuteurs de l\'étudiant', [
                    'student_id' => $student->id
                ]);

                // Vérifier si l'objet Student a la relation guardians
                if (method_exists($student, 'guardians') && is_callable([$student, 'guardians'])) {
                    $guardians = $student->guardians;
                    Log::info('Tuteurs récupérés avec la relation Eloquent', [
                        'count' => count($guardians)
                    ]);
                } else {
                    // Récupérer les tuteurs avec SQL direct
                    $rawGuardians = DB::select("
                        SELECT g.* FROM guardians g
                        JOIN guardian_student gs ON g.id = gs.guardian_id
                        WHERE gs.student_id = ?
                    ", [$student->id]);

                    $guardians = collect($rawGuardians);
                    Log::info('Tuteurs récupérés avec SQL direct', [
                        'count' => count($guardians)
                    ]);
                }

                foreach ($guardians as $guardian) {
                    if ($guardian->user_id) {
                        Log::info('Tentative de mise à jour du tuteur', [
                            'guardian_id' => $guardian->id,
                            'user_id' => $guardian->user_id
                        ]);

                        // Utiliser directement SQL pour mettre à jour l'utilisateur du tuteur
                        // Cela évite les problèmes avec les modèles Eloquent qui pourraient ne pas être correctement initialisés
                        Log::info('Mise à jour de l\'école du tuteur avec SQL direct', [
                            'guardian_id' => $guardian->id,
                            'user_id' => $guardian->user_id,
                            'to_school_id' => $studentTransfer->to_school_id
                        ]);

                        $updatedRows = DB::update("UPDATE users SET school_id = ? WHERE id = ?",
                            [$studentTransfer->to_school_id, $guardian->user_id]);

                        Log::info('Tuteur mis à jour', [
                            'guardian_id' => $guardian->id,
                            'user_id' => $guardian->user_id,
                            'to_school_id' => $studentTransfer->to_school_id,
                            'updated_rows' => $updatedRows
                        ]);
                    }
                }
            } catch (\Exception $e) {
                Log::warning('Erreur lors de la mise à jour des tuteurs, mais continuons le processus', [
                    'student_id' => $student->id,
                    'error' => $e->getMessage()
                ]);
                // Ne pas bloquer le processus si la mise à jour des tuteurs échoue
            }

            // Mettre à jour les bulletins, notes et absences de l'étudiant
            try {
                Log::info('Mise à jour des bulletins, notes et absences de l\'étudiant', [
                    'student_id' => $student->id,
                    'to_school_id' => $studentTransfer->to_school_id
                ]);

                // Mettre à jour les bulletins
                $bulletinsCount = DB::table('bulletins')->where('student_id', $student->id)->count();
                Log::info('Bulletins trouvés', ['count' => $bulletinsCount]);

                $updatedBulletins = DB::table('bulletins')->where('student_id', $student->id)
                    ->update(['school_id' => $studentTransfer->to_school_id]);
                Log::info('Bulletins mis à jour', ['count' => $updatedBulletins]);

                // Mettre à jour les notes
                $gradesCount = DB::table('grades')->where('student_id', $student->id)->count();
                Log::info('Notes trouvées', ['count' => $gradesCount]);

                $updatedGrades = DB::table('grades')->where('student_id', $student->id)
                    ->update(['school_id' => $studentTransfer->to_school_id]);
                Log::info('Notes mises à jour', ['count' => $updatedGrades]);

                // Mettre à jour les absences
                $absencesCount = DB::table('absences')->where('student_id', $student->id)->count();
                Log::info('Absences trouvées', ['count' => $absencesCount]);

                $updatedAbsences = DB::table('absences')->where('student_id', $student->id)
                    ->update(['school_id' => $studentTransfer->to_school_id]);
                Log::info('Absences mises à jour', ['count' => $updatedAbsences]);
            } catch (\Exception $e) {
                Log::warning('Erreur lors de la mise à jour des données associées, mais continuons le processus', [
                    'student_id' => $student->id,
                    'error' => $e->getMessage()
                ]);
                // Ne pas bloquer le processus si la mise à jour des données associées échoue
            }

            // Mettre à jour le statut du transfert
            try {
                Log::info('Mise à jour du statut du transfert', [
                    'transfer_id' => $studentTransfer->id,
                    'from_status' => $studentTransfer->status,
                    'to_status' => 'completed'
                ]);

                // Utiliser directement SQL pour mettre à jour le statut du transfert
                // Cela évite les problèmes avec les modèles Eloquent qui pourraient ne pas être correctement initialisés
                $now = now();
                $authId = Auth::id();

                $updatedRows = DB::update("UPDATE student_transfers SET status = ?, completed_at = ?, completed_by_user_id = ? WHERE id = ?",
                    ['completed', $now, $authId, $studentTransfer->id]);

                // Mettre à jour l'objet local
                $studentTransfer->status = 'completed';
                $studentTransfer->completed_at = $now;
                $studentTransfer->completed_by_user_id = $authId;

                Log::info('Transfert mis à jour avec SQL direct', [
                    'transfer_id' => $studentTransfer->id,
                    'new_status' => 'completed',
                    'updated_rows' => $updatedRows
                ]);
            } catch (\Exception $e) {
                Log::error('Erreur lors de la mise à jour du statut du transfert', [
                    'transfer_id' => $studentTransfer->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                throw new \Exception('Erreur lors de la mise à jour du statut du transfert: ' . $e->getMessage());
            }

            // Charger les relations pour l'email
            $studentTransfer->load(['fromSchool', 'toSchool', 'requestedBy', 'approvedBy', 'completedBy']);

            DB::commit();

            // Vérifier que les mises à jour ont bien été effectuées
            try {
                // Vérifier que l'étudiant a bien été mis à jour
                $checkStudent = DB::select("SELECT school_id FROM students WHERE id = ?", [$student->id]);
                if (empty($checkStudent) || $checkStudent[0]->school_id != $studentTransfer->to_school_id) {
                    Log::warning('L\'école de l\'étudiant n\'a pas été correctement mise à jour', [
                        'student_id' => $student->id,
                        'expected_school_id' => $studentTransfer->to_school_id,
                        'actual_school_id' => empty($checkStudent) ? 'Non trouvé' : $checkStudent[0]->school_id
                    ]);

                    // Faire une dernière tentative de mise à jour
                    DB::update("UPDATE students SET school_id = ? WHERE id = ?",
                        [$studentTransfer->to_school_id, $student->id]);

                    Log::info('Tentative supplémentaire de mise à jour de l\'école de l\'étudiant');
                } else {
                    Log::info('Vérification réussie : l\'école de l\'étudiant a bien été mise à jour', [
                        'student_id' => $student->id,
                        'school_id' => $checkStudent[0]->school_id
                    ]);
                }

                // Vérifier que l'utilisateur a bien été mis à jour
                $checkUser = DB::select("SELECT school_id FROM users WHERE id = ?", [$user->id]);
                if (empty($checkUser) || $checkUser[0]->school_id != $studentTransfer->to_school_id) {
                    Log::warning('L\'école de l\'utilisateur n\'a pas été correctement mise à jour', [
                        'user_id' => $user->id,
                        'expected_school_id' => $studentTransfer->to_school_id,
                        'actual_school_id' => empty($checkUser) ? 'Non trouvé' : $checkUser[0]->school_id
                    ]);

                    // Faire une dernière tentative de mise à jour
                    DB::update("UPDATE users SET school_id = ? WHERE id = ?",
                        [$studentTransfer->to_school_id, $user->id]);

                    Log::info('Tentative supplémentaire de mise à jour de l\'école de l\'utilisateur');
                } else {
                    Log::info('Vérification réussie : l\'école de l\'utilisateur a bien été mise à jour', [
                        'user_id' => $user->id,
                        'school_id' => $checkUser[0]->school_id
                    ]);
                }
            } catch (\Exception $e) {
                Log::warning('Erreur lors de la vérification des mises à jour, mais continuons le processus', [
                    'error' => $e->getMessage()
                ]);
            }

            // Envoyer des emails de notification
            try {
                // Email à l'administrateur qui a fait la demande
                if ($studentTransfer->requestedBy) {
                    Mail::to($studentTransfer->requestedBy->email)
                        ->send(new StudentTransferMail($studentTransfer, 'completed'));
                }

                // Email à l'administrateur qui a approuvé la demande
                if ($studentTransfer->approvedBy && $studentTransfer->approvedBy->id != Auth::id()) {
                    Mail::to($studentTransfer->approvedBy->email)
                        ->send(new StudentTransferMail($studentTransfer, 'completed'));
                }

                // Email à l'étudiant si l'utilisateur existe
                if ($user && $user->email) {
                    Mail::to($user->email)
                        ->send(new StudentTransferMail($studentTransfer, 'completed'));
                }

                // Email aux tuteurs
                foreach ($guardians as $guardian) {
                    if ($guardian->user_id) {
                        $guardianUser = User::find($guardian->user_id);
                        if ($guardianUser && $guardianUser->email) {
                            Mail::to($guardianUser->email)
                                ->send(new StudentTransferMail($studentTransfer, 'completed'));
                        }
                    }
                }

                Log::info('Emails de complétion de transfert envoyés', [
                    'transfer_id' => $studentTransfer->id,
                    'student_id' => $student->id,
                    'user_id' => $user->id
                ]);
            } catch (\Exception $e) {
                Log::error('Erreur lors de l\'envoi des emails de complétion', [
                    'transfer_id' => $studentTransfer->id,
                    'error' => $e->getMessage()
                ]);
                // Ne pas bloquer le processus si les emails échouent
            }

            return redirect()->route('student_transfers.show', $studentTransfer)
                ->with('success', 'Transfert complété avec succès. L\'étudiant a été transféré à la nouvelle école sans classe assignée.');
        } catch (\Exception $e) {
            DB::rollBack();

            // Enregistrer l'erreur avec des détails supplémentaires
            Log::error('Échec de la complétion du transfert', [
                'transfer_id' => $studentTransfer->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            // Créer un message d'erreur plus détaillé pour l'utilisateur
            $errorMessage = 'Échec de la complétion du transfert : ' . $e->getMessage();

            // Ajouter un identifiant d'erreur pour faciliter la recherche dans les logs
            $errorId = uniqid('ERR-');
            Log::error('ID d\'erreur généré: ' . $errorId);
            $errorMessage .= "\n\nID d'erreur: " . $errorId . " - Veuillez communiquer cet identifiant au support technique.";

            return back()->withErrors(['error' => $errorMessage]);
        }
    }

    /**
     * Show the global student search form.
     */
    public function globalSearch()
    {
        return view('student_transfers.global_search');
    }

    /**
     * Show the user transfers page.
     */
    public function userTransfers($userId)
    {
        // Vérifier si l'utilisateur existe
        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('student_transfers.index')
                ->with('error', 'Utilisateur non trouvé.');
        }

        return view('student_transfers.user_transfers', compact('userId'));
    }

    /**
     * Get student transfers by user ID.
     */
    public function getTransfersByUserId($userId)
    {
        try {
            // Récupérer l'utilisateur
            $user = User::findOrFail($userId);

            // Récupérer l'étudiant associé à cet utilisateur
            $student = Student::where('user_id', $userId)->first();

            if (!$student) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun étudiant trouvé pour cet utilisateur',
                    'data' => null
                ]);
            }

            // Récupérer tous les transferts liés à cet étudiant
            $transfers = StudentTransfer::where('student_id', $student->id)
                ->with(['fromSchool', 'toSchool', 'requestedBy', 'approvedBy', 'completedBy'])
                ->orderBy('created_at', 'desc')
                ->get();

            // Charger les relations de l'étudiant
            $student->load(['school', 'schoolClass']);

            // Ajouter des informations supplémentaires sur l'étudiant
            $studentData = [
                'id' => $student->id,
                'first_name' => $student->first_name,
                'last_name' => $student->last_name,
                'matricule' => $student->matricule,
                'school_id' => $student->school_id,
                'school_name' => $student->school ? $student->school->name : 'Non défini',
                'class_id' => $student->class_id,
                'class_name' => $student->schoolClass ? $student->schoolClass->name : 'Non défini',
                'user_id' => $student->user_id,
                'email' => $user->email,
            ];

            return response()->json([
                'success' => true,
                'message' => 'Transferts récupérés avec succès',
                'data' => [
                    'student' => $studentData,
                    'transfers' => $transfers
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des transferts: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }

    /**
     * Search for students across all schools by matricule.
     */
    public function searchStudents(Request $request)
    {
        $request->validate([
            'matricule' => 'required|string|min:1',
        ]);

        $matricule = $request->input('matricule');

        // Get current school ID
        $currentSchoolId = Auth::user()->school_id;

        // Log the search query for debugging
        Log::info('Searching for student with matricule', [
            'matricule' => $matricule,
            'current_school_id' => $currentSchoolId
        ]);

        // Utiliser une requête SQL brute pour vérifier si l'élève existe
        $rawStudent = DB::select("SELECT * FROM students WHERE matricule = ?", [$matricule]);

        $debugInfo = [
            'search_term' => $matricule,
            'raw_sql_result' => !empty($rawStudent) ? 'Trouvé' : 'Non trouvé',
            'raw_sql_count' => count($rawStudent)
        ];

        if (!empty($rawStudent)) {
            $debugInfo['raw_student'] = json_encode($rawStudent[0]);
        }

        // Get all students to check if the database has any students at all
        $allStudents = DB::select("SELECT COUNT(*) as count FROM students");
        $debugInfo['total_students_in_db'] = $allStudents[0]->count;

        // Get a sample of students to see what matricules look like
        $sampleStudents = DB::select("SELECT id, matricule, first_name, last_name, school_id FROM students LIMIT 5");
        $debugInfo['sample_students'] = $sampleStudents;

        // Initialiser une collection vide pour stocker les étudiants
        $students = collect();

        // Essayer une correspondance exacte d'abord
        if (!empty($rawStudent)) {
            // Si nous avons trouvé l'élève avec SQL brut, essayons de le récupérer avec Eloquent
            $studentId = $rawStudent[0]->id;
            $eloquentStudent = Student::find($studentId);

            if ($eloquentStudent) {
                // Charger les relations avant de créer la collection
                $eloquentStudent->load(['school', 'schoolClass']);
                $students = collect([$eloquentStudent]);
                $debugInfo['eloquent_student_found'] = true;
            } else {
                // Si Eloquent ne trouve pas l'élève, créons un objet Student manuellement
                $debugInfo['eloquent_student_found'] = false;
                $debugInfo['creating_manual_student'] = true;

                $rawStudentData = $rawStudent[0];
                $manualStudent = new Student();

                // Remplir les propriétés de l'objet Student
                foreach ((array)$rawStudentData as $key => $value) {
                    $manualStudent->$key = $value;
                }

                // Charger les relations manuellement
                $school = School::find($rawStudentData->school_id);
                $schoolClass = SchoolClass::find($rawStudentData->class_id);

                $manualStudent->setRelation('school', $school);
                $manualStudent->setRelation('schoolClass', $schoolClass);

                $students = collect([$manualStudent]);
            }
        } else {
            // Si nous n'avons pas trouvé l'élève avec SQL brut, essayons d'autres méthodes
            // Essayer une recherche insensible à la casse
            $lowerMatricule = strtolower($matricule);
            $upperMatricule = strtoupper($matricule);

            $caseInsensitiveStudents = DB::select(
                "SELECT * FROM students WHERE LOWER(matricule) = ? OR UPPER(matricule) = ?",
                [$lowerMatricule, $upperMatricule]
            );

            $debugInfo['case_insensitive_count'] = count($caseInsensitiveStudents);

            if (!empty($caseInsensitiveStudents)) {
                // Convertir les résultats en modèles Eloquent
                foreach ($caseInsensitiveStudents as $rawData) {
                    $student = Student::find($rawData->id);
                    if ($student) {
                        // Charger les relations pour chaque étudiant individuellement
                        $student->load(['school', 'schoolClass']);
                        $students->push($student);
                    }
                }
            } else {
                // Essayer une recherche LIKE
                $cleanMatricule = trim($matricule);

                $likeStudents = DB::select(
                    "SELECT * FROM students WHERE matricule LIKE ?",
                    ["%{$cleanMatricule}%"]
                );

                $debugInfo['like_search_count'] = count($likeStudents);

                if (!empty($likeStudents)) {
                    // Convertir les résultats en modèles Eloquent
                    foreach ($likeStudents as $rawData) {
                        $student = Student::find($rawData->id);
                        if ($student) {
                            // Charger les relations pour chaque étudiant individuellement
                            $student->load(['school', 'schoolClass']);
                            $students->push($student);
                        }
                    }
                }
            }
        }

        // Flag students from current school
        foreach ($students as $student) {
            $student->is_current_school = $student->school_id == $currentSchoolId;
        }

        // Add the debug info to the view
        return view('student_transfers.global_search', compact('students', 'matricule', 'debugInfo'));
    }

    /**
     * Show the form to request a transfer for a specific student.
     */
    public function requestTransferForm($matricule)
    {
        // Log the matricule for debugging
        Log::info('Requesting transfer form for matricule', [
            'matricule' => $matricule,
            'user_id' => Auth::id(),
            'school_id' => Auth::user()->school_id
        ]);

        // Find the student by matricule using raw SQL to ensure we get the correct result
        $rawStudent = DB::select("SELECT * FROM students WHERE matricule = ?", [$matricule]);

        if (empty($rawStudent)) {
            Log::warning('Student not found with matricule', ['matricule' => $matricule]);
            return redirect()->route('student_transfers.global_search')
                ->with('error', 'Étudiant non trouvé avec ce matricule: ' . $matricule);
        }

        // Convert to Eloquent model
        $student = Student::find($rawStudent[0]->id);

        if (!$student) {
            Log::error('Student found in raw SQL but not with Eloquent', [
                'matricule' => $matricule,
                'raw_id' => $rawStudent[0]->id
            ]);

            // Create a new Student instance from the raw data as fallback
            $student = new Student();
            foreach ((array)$rawStudent[0] as $key => $value) {
                $student->$key = $value;
            }

            // Load the school relation manually
            $school = School::find($rawStudent[0]->school_id);
            $student->setRelation('school', $school);

            // Load the class relation manually if it exists
            if (!empty($rawStudent[0]->class_id)) {
                $schoolClass = SchoolClass::find($rawStudent[0]->class_id);
                $student->setRelation('schoolClass', $schoolClass);
            }
        }

        // Get current school
        $currentSchoolId = Auth::user()->school_id;
        $currentSchool = School::find($currentSchoolId);

        // Check if student is already in current school
        if ($student->school_id == $currentSchoolId) {
            return redirect()->route('student_transfers.global_search')
                ->with('error', 'Cet étudiant est déjà inscrit dans votre école.');
        }

        // Check if there's already a pending transfer request for this student to this school
        $pendingTransfer = StudentTransfer::where('student_id', $student->id)
            ->where('to_school_id', $currentSchoolId)
            ->where('status', 'pending')
            ->first();

        if ($pendingTransfer) {
            return redirect()->route('student_transfers.global_search')
                ->with('error', 'Une demande de transfert est déjà en cours pour cet étudiant vers votre école.');
        }

        return view('student_transfers.request_form', compact('student', 'currentSchool'));
    }

    /**
     * Process the transfer request.
     */
    public function requestTransfer(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'reason' => 'required|string|min:10',
            'matricule' => 'sometimes|string',
        ]);

        // Get current school ID
        $currentSchoolId = Auth::user()->school_id;

        // Log the request for debugging
        Log::info('Processing transfer request', [
            'student_id' => $request->student_id,
            'matricule' => $request->matricule,
            'user_id' => Auth::id(),
            'school_id' => $currentSchoolId
        ]);

        // Try to get the student by ID first
        $student = Student::find($request->student_id);

        // If student not found by ID but matricule is provided, try to find by matricule
        if (!$student && $request->has('matricule')) {
            // Use raw SQL to ensure we get the correct result
            $rawStudent = DB::select("SELECT * FROM students WHERE matricule = ?", [$request->matricule]);

            if (!empty($rawStudent)) {
                $student = Student::find($rawStudent[0]->id);

                // If still not found with Eloquent, create a temporary instance
                if (!$student) {
                    $student = new Student();
                    foreach ((array)$rawStudent[0] as $key => $value) {
                        $student->$key = $value;
                    }
                }
            }
        }

        // If student still not found, return error
        if (!$student) {
            Log::error('Student not found for transfer request', [
                'student_id' => $request->student_id,
                'matricule' => $request->matricule
            ]);
            return redirect()->route('student_transfers.global_search')
                ->with('error', 'Étudiant non trouvé. Veuillez réessayer la recherche.');
        }

        // Check if student is already in current school
        if ($student->school_id == $currentSchoolId) {
            return redirect()->route('student_transfers.global_search')
                ->with('error', 'Cet étudiant est déjà inscrit dans votre école.');
        }

        // Check if there's already a pending transfer request for this student to this school
        $pendingTransfer = StudentTransfer::where('student_id', $student->id)
            ->where('to_school_id', $currentSchoolId)
            ->where('status', 'pending')
            ->first();

        if ($pendingTransfer) {
            return redirect()->route('student_transfers.global_search')
                ->with('error', 'Une demande de transfert est déjà en cours pour cet étudiant vers votre école.');
        }

        try {
            // Create the transfer request
            $transfer = StudentTransfer::create([
                'student_id' => $student->id,
                'from_school_id' => $student->school_id,
                'to_school_id' => $currentSchoolId,
                'requested_by_user_id' => Auth::id(),
                'status' => 'pending',
                'reason' => $request->reason,
            ]);

            // Load relations for email
            $transfer->load(['student', 'fromSchool', 'toSchool', 'requestedBy']);

            try {
                // Send email to the administrators of the source school
                $adminUsers = User::whereHas('roles', function($q) {
                    $q->where('name', 'admin');
                })->where('school_id', $student->school_id)->get();

                foreach ($adminUsers as $admin) {
                    Mail::to($admin->email)->send(new StudentTransferMail($transfer, 'requested'));
                }

                Log::info('Email de demande de transfert envoyé', [
                    'transfer_id' => $transfer->id,
                    'from_school_id' => $student->school_id
                ]);
            } catch (\Exception $e) {
                Log::error('Erreur lors de l\'envoi de l\'email de demande de transfert', [
                    'transfer_id' => $transfer->id,
                    'error' => $e->getMessage()
                ]);
            }

            return redirect()->route('student_transfers.index')
                ->with('success', 'Demande de transfert créée avec succès. Vous serez notifié lorsque l\'école d\'origine aura traité votre demande.');

        } catch (\Exception $e) {
            Log::error('Erreur lors de la création de la demande de transfert', [
                'student_id' => $student->id,
                'error' => $e->getMessage()
            ]);

            return back()->withErrors(['error' => 'Échec de la création de la demande de transfert : ' . $e->getMessage()]);
        }
    }
}
