<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use Illuminate\Http\Request;

class AgencyController extends Controller
{
    /**
     * Affiche la liste des agences.
     */
    public function index()
    {
        // Récupère toutes les agences de la table 'agencies'
        $agences = Agency::all();

        // Envoie les données à la vue (dossier admin/agences)
        return view('admin.agences.index', compact('agences'));
    }

    /**
     * Affiche le formulaire de création d'une agence.
     */
    public function create()
    {
        return view('admin.agences.create');
    }

    /**
     * Enregistre une nouvelle agence dans la base de données.
     */
    public function store(Request $request)
    {
        // 1. Validation : on utilise les noms 'name' et 'city' vus dans phpMyAdmin
        $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
        ]);

        // 2. Création : on fait correspondre les champs du formulaire aux colonnes SQL
        Agency::create([
            'name' => $request->name,
            'city' => $request->city,
            'address' => $request->address,
        ]);

        // 3. Redirection avec un message de succès
        return redirect()->route('agences.index')->with('success', 'L’agence a été ajoutée avec succès !');
    }

    // Affiche les détails d'une agence
    public function show($id)
    {
        $agence = Agency::findOrFail($id);

        return view('admin.agences.show', compact('agence'));
    }

    // Affiche le formulaire de modification
    public function edit($id)
    {
        $agence = Agency::findOrFail($id);

        return view('admin.agences.edit', compact('agence'));
    }

    // Supprime l'agence de la base de données
    public function destroy($id)
    {
        $agence = Agency::findOrFail($id);
        $agence->delete();

        return redirect()->route('agences.index')->with('success', 'Agence supprimée avec succès !');
    }

    /**
     * Met à jour l'agence dans la base de données.
     */
    public function update(Request $request, $id)
    {
        // 1. Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => 'required|string|max:255',
        ]);

        // 2. Récupération et mise à jour
        $agence = Agency::findOrFail($id);
        $agence->update([
            'name' => $request->name,
            'city' => $request->city,
            'address' => $request->address,
        ]);

        // 3. Redirection
        return redirect()->route('agences.index')->with('success', 'L’agence a été mise à jour avec succès !');
    }
}
