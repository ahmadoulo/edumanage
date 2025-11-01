<?php

namespace App\Http\Controllers;

use App\Models\TransportProblemReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransportProblemReportController extends Controller
{
    public function index()
    {
        $reports = TransportProblemReport::loads('user')->latest()->paginate(10);
        dd($reports);
        return view('transports.reports-problemes', compact('reports'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:1000',
        ]);

        TransportProblemReport::create([
            'user_id' => Auth::id(),
            'description' => $validated['description'],
        ]);

        return back()->with('success', 'Le rapport a été envoyé avec succès.');
    }
}
