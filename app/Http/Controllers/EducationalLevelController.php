<?php

namespace App\Http\Controllers;

use App\Models\EducationalLevel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EducationalLevelController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role:admin']);
    }

    public function index()
    {
       
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        
        $levels = EducationalLevel::where('school_id', $schoolId)
            ->paginate(10);

        return view('educational_levels.index', compact('levels'));
    }

    public function create()
    {
        return view('educational_levels.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:educational_levels',
            'description' => 'nullable|string',
            'order' => 'required|integer|min:0',
        ]);

       
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

        
        $validated['school_id'] = $schoolId;

        try {
            EducationalLevel::create($validated);
            return redirect()->route('educational_levels.index')->with('success', 'Niveau éducatif créé avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la création du niveau éducatif: ' . $e->getMessage()]);
        }
    }

    public function show(EducationalLevel $educationalLevel)
    {
        $educationalLevel->load('schoolClasses');
        return view('educational_levels.show', compact('educationalLevel'));
    }

    public function edit(EducationalLevel $educationalLevel)
    {
        return view('educational_levels.edit', compact('educationalLevel'));
    }

    public function update(Request $request, EducationalLevel $educationalLevel)
    {
        $validated = $request->validate([
            'name' => "required|string|max:255|unique:educational_levels,name,{$educationalLevel->id}",
            'description' => 'nullable|string',
            'order' => 'required|integer|min:0',
        ]);

      
        $schoolId = null;
        if (app()->has('school_id')) {
            $schoolId = app('school_id');
        } elseif (Auth::check() && Auth::user()->school_id) {
            $schoolId = Auth::user()->school_id;
        }

       
        $validated['school_id'] = $schoolId;

        try {
            $educationalLevel->update($validated);
            return redirect()->route('educational_levels.index')->with('success', 'Niveau éducatif mis à jour avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la mise à jour du niveau éducatif: ' . $e->getMessage()]);
        }
    }

    public function destroy(EducationalLevel $educationalLevel)
    {
        try {
            $educationalLevel->delete();
            return redirect()->route('educational_levels.index')->with('success', 'Educational Level deleted successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete educational level: ' . $e->getMessage()]);
        }
    }
}
