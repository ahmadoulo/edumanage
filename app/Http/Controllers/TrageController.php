<?php
namespace App\Http\Controllers;

use App\Models\ChefourRoute;
use App\Models\Transport;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class TrageController extends Controller
{
    // Affiche la vue HTML
    public function index(): View
    {
        return view('transports.trager');
    }

    // Retourne les trajets avec les chauffeurs et routes en JSON
    public function indexWithRoutes($id)
    {
     

        $villes = ChefourRoute::with('route')->where('chefour_id',$id)->get();

        return response()->json($villes);
    }
}
