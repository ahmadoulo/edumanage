<?php

namespace App\Http\Controllers;

use App\Models\Prospect;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\SchoolYear;
use App\Models\Student;
use App\Models\Ville;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProspectController extends Controller
{
    public function create(string $uuid)
    {
        // Find school by UUID
        $school = School::where('uuid', $uuid)->first();

        if (!$school) {
            return view('404.404')->with('error', 'École introuvable.');
        }

        $villes = Ville::all();
        return view("prospects.create", compact("uuid", "villes"));
    }

    public function store(Request $request, string $uuid)
    {
        // Validate the incoming request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'telephone' => 'required|regex:/^[0-9+\-\s]+$/|min:8|max:20',
            'ville' => 'required|exists:villes,id', // assuming ville is a foreign key
            'niveau_scolaire' => 'required|string|max:255',
            'ancien_etablissement' => 'required|string|max:255',
        ]);

        try {
            // Find school by UUID
            $school = School::where('uuid', $uuid)->first();

            if (!$school) {
                return back()->withErrors(['error' => 'École introuvable.']);
            }

            // Add the school's ID to validated data
            $validated['id_school'] = $school->id;

            // Create the prospect
            Prospect::create($validated);

            return redirect()->route('prospects.create', $uuid)->with('success', 'Prospect créé avec succès.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Échec de la création : ' . $e->getMessage()]);
        }
    }
}
