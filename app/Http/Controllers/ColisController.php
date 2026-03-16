<?php

namespace App\Http\Controllers;

use App\Models\Agency; // Assure-toi que c'est bien Package
use App\Models\Package;  // Assure-toi que c'est bien Agency
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // N'oublie pas d'ajouter l'import en haut !

class ColisController extends Controller
{
    public function index()
    {
        // Chargement de la relation 'agence' pour éviter les requêtes SQL inutiles
        $packages = Package::with('agence')->get();

        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        // On récupère toutes les agences pour le menu déroulant
        $agencies = Agency::all();

        return view('admin.packages.create', compact('agencies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_agence' => 'required|exists:agencies,id', // Vérifie que l'agence existe
            'nom_expediteur' => 'required|string|max:255',
            'nom_destinataire' => 'required|string|max:255',
            'telephone_destinataire' => 'required',
            'poids' => 'required|numeric',
            'date_envoi' => 'required|date',
        ]);

        Package::create([
            'agence_depart' => $request->id_agence, // On utilise id_agence venant du form
            'type_colis' => $request->id_type,
            'description' => $request->description,
            'poids' => $request->poids,
            'date_envoi' => $request->date_envoi,
            'nom_expediteur' => $request->nom_expediteur,
            'nom_destinataire' => $request->nom_destinataire,
            'telephone_destinataire' => $request->telephone_destinataire,
            'statut' => 'En attente',
            // Le code_suivi doit idéalement être généré automatiquement dans le modèle
        ]);

        return redirect()->route('packages.index')->with('success', 'Colis enregistré avec succès !');
    }

    public function edit($id)
    {
        $package = Package::findOrFail($id);
        $agencies = Agency::all();

        return view('admin.packages.edit', compact('package', 'agencies'));
    }

    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        $request->validate([
            'id_agence' => 'required|exists:agencies,id',
            'poids' => 'required|numeric',
            'statut' => 'required',
            'nom_expediteur' => 'required|string|max:255',
            'nom_destinataire' => 'required|string|max:255',
        ]);

        // On harmonise l'id_agence avec la colonne de la base de données
        $data = $request->all();
        if ($request->has('id_agence')) {
            $data['agence_depart'] = $request->id_agence;
        }

        $package->update($data);

        return redirect()->route('packages.index')->with('success', 'Le colis a été mis à jour avec succès !');
    }

    public function destroy($id)
    {
        $package = Package::findOrFail($id);
        $package->delete();

        return redirect()->route('packages.index')->with('success', 'Le colis a été supprimé.');
    }

    public function show($id)
    {
        $package = Package::with('agence')->findOrFail($id);

        return view('admin.packages.show', compact('package'));
    }

    // --- SECTION TRACKING PUBLIC ---

    public function trackingPage()
    {
        return view('tracking.index');
    }

    public function trackColis(Request $request)
    {
        $request->validate(['code_suivi' => 'required']);

        $package = Package::where('code_suivi', $request->code_suivi)->first();

        if (! $package) {
            return redirect()->back()->with('error', 'Désolé, ce code de suivi ne correspond à aucun colis.');
        }

        return view('tracking.result', compact('package'));
    }

    public function updateStatus(Request $request, $id)
    {
        // 1. Validation
        $request->validate([
            'statut' => 'required|in:En attente,En transit,Arrivé,Livré,Annulé',
        ]);

        // 2. Mise à jour (on utilise id_colis car c'est ta clé primaire)
        $colis = \App\Models\Colis::where('id_colis', $id)->firstOrFail();
        $colis->update([
            'statut' => $request->statut,
        ]);

        // 3. Retour avec message de succès
        return back()->with('success', "Le statut du colis {$colis->code_suivi} est maintenant : {$request->statut}");
    }

    public function generatePDF($id)
    {
        $colis = \App\Models\Colis::where('id_colis', $id)->firstOrFail();

        // On charge la vue et on lui passe les données du colis
        $pdf = Pdf::loadView('admin.pdf.recu', compact('colis'));

        // Télécharger le fichier PDF avec un nom dynamique
        return $pdf->download('recu-colis-'.$colis->code_suivi.'.pdf');
    }
}
