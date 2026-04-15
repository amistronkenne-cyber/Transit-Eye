<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Agence;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode; // Importation ajoutée pour le QR Code

class PackageController extends Controller
{
    /**
     * Affiche la liste des colis liés à l'agence de l'agent connecté.
     */
    public function index()
    {
        $agencyId = Auth::user()->agency_id;

        $colis = Package::with(['agenceDestination', 'agenceDepart'])
            ->where(function ($query) use ($agencyId) {
                $query->where('agence_depart', $agencyId)
                    ->orWhere('agence_destination', $agencyId);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('agent.packages.index', compact('colis'));
    }

    public function create()
    {
        $agences = Agence::orderBy('name')->get();

        return view('agent.packages.create', compact('agences'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_expediteur' => 'required|string|max:255',
            'telephone_expediteur' => 'required|string',
            'nom_destinataire' => 'required|string|max:255',
            'telephone_destinataire' => 'required|string',
            'agence_destination' => 'required|exists:agencies,id',
            'poids' => 'required|numeric|min:0.1',
            'prix' => 'required|numeric|min:0',
            'type_colis' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $package = Package::create(array_merge($validated, [
            'agence_depart' => Auth::user()->agency_id,
            'user_id' => Auth::id(),
            'statut' => 'En attente',
        ]));

        return redirect()->route('agent.packages.index')
            ->with('success', "Colis #{$package->code_suivi} enregistré avec succès !");
    }

    /**
     * Méthode mise à jour pour le reçu style Admin
     */
    public function printTicket($id)
    {
        $agencyId = Auth::user()->agency_id;

        // On charge les relations nécessaires pour afficher les noms des agences
        $package = Package::with(['agenceDestination', 'agenceDepart'])->findOrFail($id);

        // Sécurité : l'agent ne peut imprimer que les colis de son agence
        if ($package->agence_depart != $agencyId && $package->agence_destination != $agencyId) {
            abort(403, "Vous n'avez pas l'autorisation d'imprimer ce bordereau.");
        }

        // GÉNÉRATION DU QR CODE (Format SVG converti en Base64 pour le reçu)
        // Le lien pointe vers l'interface de suivi public de Transit-Eye
        $qrcode = base64_encode(QrCode::format('svg')
            ->size(100)
            ->errorCorrection('H')
            ->generate(url('/suivi/'.$package->code_suivi)));

        return view('agent.packages.print', compact('package', 'qrcode'));
    }

    public function edit(Package $package)
    {
        $agences = Agence::all();

        return view('agent.packages.edit', compact('package', 'agences'));
    }

    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'nom_expediteur' => 'required|string|max:255',
            'telephone_expediteur' => 'required|string',
            'nom_destinataire' => 'required|string|max:255',
            'telephone_destinataire' => 'required|string',
            'agence_destination' => 'required|exists:agencies,id',
            'poids' => 'required|numeric',
            'prix' => 'required|numeric',
            'type_colis' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $package->update($validated);

        return redirect()->route('agent.packages.index')
            ->with('success', "Le colis #{$package->code_suivi} a été mis à jour.");
    }

    public function updateStatus(Request $request, Package $package)
    {
        $validated = $request->validate([
            'statut' => 'required|in:En attente,En cours,Arrivé,Livré',
        ]);

        $package->update([
            'statut' => $validated['statut'],
        ]);

        // Optionnel : Tu peux ajouter ici une entrée dans une table "Historique"
        // pour garder trace de qui a changé le statut et quand.

        return redirect()->back()->with('success', 'Le statut du colis a été mis à jour avec succès.');
    }

    public function show(Package $package)
    {
        // Chargement des relations pour la vue détaillée
        $package->load(['agenceDepart', 'agenceDestination', 'user']);

        return view('agent.packages.show', compact('package'));
    }

    public function destroy(Package $package)
    {
        // Sécurité : ne supprimer que si le colis n'est pas encore en route
        if ($package->statut !== 'En attente') {
            return redirect()->back()->with('error', 'Impossible de supprimer un colis déjà en transit.');
        }

        $package->delete();

        return redirect()->route('agent.packages.index')
            ->with('success', "Le colis #{$package->code_suivi} a été supprimé.");
    }
}
