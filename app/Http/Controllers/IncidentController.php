<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incident;

class IncidentController extends Controller
{
    // Affiche le formulaire de signalement
    public function create($id_colis)
    {
        return view('admin.incidents.create', compact('id_colis'));
    }

    // Enregistre l'incident dans la base de données
    public function store(Request $request)
    {
        $request->validate([
            'ID_COLIS' => 'required',
            'TYPE_INCIDENT' => 'required',
            'DESCRIPTION' => 'required',
            'DATE_INCIDENT' => 'required|date',
        ]);

        Incident::create($request->all());

        return redirect()->route('packages.index')->with('success', 'Incident enregistré !');
    }
}
