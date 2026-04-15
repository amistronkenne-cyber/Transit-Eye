<?php

namespace App\Http\Controllers;

use App\Models\Agence;
use Illuminate\Http\Request;

class AgencyController extends Controller
{
    public function index()
    {
        // On récupère les agences par date de création décroissante
        $agences = Agence::latest()->paginate(10);

        return view('admin.agences.index', compact('agences'));
    }

    public function create()
    {
        return view('admin.agences.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20', // Ajout du téléphone
            'address' => 'nullable|string|max:255',
        ]);

        Agence::create($validated);

        return redirect()->route('admin.agences.index')
            ->with('success', 'L’agence a été ajoutée avec succès !');
    }

    public function edit(Agence $agence) // Utilisation du Route Model Binding
    {
        return view('admin.agences.edit', compact('agence'));
    }

    public function update(Request $request, Agence $agence)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20', // Ajout du téléphone
            'address' => 'required|string|max:255',
        ]);

        $agence->update($validated);

        return redirect()->route('admin.agences.index')
            ->with('success', 'L’agence a été mise à jour avec succès !');
    }

    public function destroy(Agence $agence)
    {
        // Ta logique de sécurité est conservée (très bien !)
        if ($agence->colis()->count() > 0) {
            return redirect()->route('admin.agences.index')
                ->with('error', 'Action impossible : cette agence est liée à des colis en transit.');
        }

        $agence->delete();

        return redirect()->route('admin.agences.index')
            ->with('success', 'Agence supprimée avec succès !');
    }

    public function show(Agence $agence)
    {
        return view('admin.agences.show', compact('agence'));
    }
}
