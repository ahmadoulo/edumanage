<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Student;
use App\Models\SchoolYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    // Message d'erreur pour l'accès non autorisé
    private const ERROR_ACCESS_DENIED = 'Vous n\'avez pas accès à cet événement.';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        // Only admin and teachers can create, update or delete events
        $this->middleware('role:admin|teacher')->only(['create', 'store', 'edit', 'update', 'destroy']);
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

        $query = Event::with(['creator', 'registrations'])
            ->where('school_id', $schoolId);

        // Filtres de recherche
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filtre par prix
        if ($request->filled('price_type')) {
            if ($request->input('price_type') === 'free') {
                $query->where('is_free', true);
            } elseif ($request->input('price_type') === 'paid') {
                $query->where('is_free', false);
            }
        }

        // Filtre par date
        if ($request->filled('date_range')) {
            $dateRange = $request->input('date_range');
            if ($dateRange === 'upcoming') {
                $query->where('start_date', '>=', now());
            } elseif ($dateRange === 'past') {
                $query->where('end_date', '<', now());
            } elseif ($dateRange === 'today') {
                $query->whereDate('start_date', '<=', now())
                      ->whereDate('end_date', '>=', now());
            } elseif ($dateRange === 'this_week') {
                $query->whereBetween('start_date', [now()->startOfWeek(), now()->endOfWeek()]);
            } elseif ($dateRange === 'this_month') {
                $query->whereMonth('start_date', now()->month)
                      ->whereYear('start_date', now()->year);
            }
        }

        // Ajouter le comptage des inscriptions
        $query->withCount('registrations as registered_count');

        // Tri
        if ($request->filled('sort')) {
            $sort = $request->input('sort');
            if ($sort === 'date_asc') {
                $query->orderBy('start_date', 'asc');
            } elseif ($sort === 'date_desc') {
                $query->orderBy('start_date', 'desc');
            } elseif ($sort === 'title_asc') {
                $query->orderBy('title', 'asc');
            } elseif ($sort === 'title_desc') {
                $query->orderBy('title', 'desc');
            } elseif ($sort === 'price_asc') {
                $query->orderBy('price', 'asc');
            } elseif ($sort === 'price_desc') {
                $query->orderBy('price', 'desc');
            }
        } else {
            $query->latest();
        }

        // Pagination avec conservation des paramètres de recherche
        $events = $query->paginate(9)->withQueryString();

        return view('events.index', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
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

        return view('events.create', compact('activeYear', 'schoolId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'is_free' => 'boolean',
            'capacity' => 'nullable|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        $data['created_by'] = Auth::id();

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

        // Ajouter l'ID de l'école et l'ID de l'année scolaire aux données
        $data['school_id'] = $schoolId;
        if ($activeYear) {
            $data['school_year_id'] = $activeYear->id;
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('events', 'public');
            $data['image'] = $imagePath;
        }

        // Set is_free based on price
        $data['is_free'] = $request->price == 0;

        $event = Event::create($data);

        return redirect()->route('events.show', $event)
            ->with('success', 'Événement créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que l'événement appartient à l'école de l'utilisateur
        if ($event->school_id != $schoolId) {
            return redirect()->route('events.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        $event->load(['creator', 'registrations.student']);

        // Check if current user is a student and is registered
        $isRegistered = false;
        $registration = null;

        if (Auth::user() && Auth::user()->hasRole('student')) {
            $student = Student::where('user_id', Auth::id())->first();
            if ($student) {
                $registration = $event->registrations()
                    ->where('student_id', $student->id)
                    ->first();
                $isRegistered = (bool) $registration;
            }
        }

        return view('events.show', compact('event', 'isRegistered', 'registration'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que l'événement appartient à l'école de l'utilisateur
        if ($event->school_id != $schoolId) {
            return redirect()->route('events.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        return view('events.edit', compact('event', 'schoolId'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'is_free' => 'boolean',
            'capacity' => 'nullable|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:upcoming,ongoing,completed,cancelled',
        ]);

        $data = $request->all();

        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que l'événement appartient à l'école de l'utilisateur
        if ($event->school_id != $schoolId) {
            return redirect()->route('events.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        // Ajouter l'ID de l'école aux données
        $data['school_id'] = $schoolId;

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }

            $imagePath = $request->file('image')->store('events', 'public');
            $data['image'] = $imagePath;
        }

        // Set is_free based on price
        $data['is_free'] = $request->price == 0;

        $event->update($data);

        return redirect()->route('events.show', $event)
            ->with('success', 'Événement mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        // Vérifier que l'événement appartient à l'école de l'utilisateur
        if ($event->school_id != $schoolId) {
            return redirect()->route('events.index')
                ->with('error', self::ERROR_ACCESS_DENIED);
        }

        // Delete image if exists
        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Événement supprimé avec succès.');
    }

    /**
     * Display events in calendar view.
     */
    public function calendar()
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }
        // Always return the view, even if no schoolId is set
        $events = $schoolId ? Event::where('school_id', $schoolId)->get() : collect();
        return view('events.calendar', compact('events'));
    }

    /**
     * Display events in a simplified calendar view.
     */
    public function simpleCalendar()
    {
        // Récupérer l'ID de l'école actuelle
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }
        // Always return the view, even if no schoolId is set
        $events = $schoolId ? Event::where('school_id', $schoolId)->get() : collect();
        return view('events.simple_calendar', compact('events'));
    }
}
