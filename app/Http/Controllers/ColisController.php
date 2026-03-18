<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\Colis;
use App\Models\Historique;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ColisController extends Controller
{
    /**
     * Liste des colis avec recherche, filtres et chargement des agences.
     */
    public function index(Request $request)
    {
        // On utilise with('agence') pour que "Non définie" disparaisse de la liste
        $query = Colis::with('agence');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('code_suivi', 'like', '%'.$request->search.'%')
                    ->orWhere('nom_expediteur', 'like', '%'.$request->search.'%')
                    ->orWhere('nom_destinataire', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $colis = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.packages.index', compact('colis'));
    }

    /**
     * Enregistrement d'un nouveau colis et création du premier historique.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_agence' => 'required|exists:agencies,id',
            'nom_expediteur' => 'required|string|max:255',
            'nom_destinataire' => 'required|string|max:255',
            'telephone_destinataire' => 'required|string',
            'poids' => 'required|numeric',
            'date_envoi' => 'required|date',
        ]);

        // Création du colis avec les bonnes clés étrangères [cite: 4]
        $colis = Colis::create([
            'agence_depart' => $request->id_agence,
            'type_colis' => $request->id_type,
            'description' => $request->description,
            'poids' => $request->poids,
            'date_envoi' => $request->date_envoi,
            'nom_expediteur' => $request->nom_expediteur,
            'nom_destinataire' => $request->nom_destinataire,
            'telephone_destinataire' => $request->telephone_destinataire,
            'statut' => 'En attente',
            'code_suivi' => 'TRX-'.strtoupper(bin2hex(random_bytes(4))),
        ]);

        // Création automatique de la première étape de l'historique [cite: 4]
        Historique::create([
            'id_colis' => $colis->id_colis,
            'statut' => 'En attente',
            'commentaire' => 'Colis enregistré à l\'agence de départ.',
        ]);

        return redirect()->route('packages.show', $colis->id_colis)
            ->with('success', 'Colis enregistré avec succès !');
    }

    /**
     * Affiche le formulaire de création d'un nouveau colis.
     */
    public function create()
    {
        // On récupère toutes les agences pour que l'utilisateur puisse choisir
        // l'agence de départ dans une liste déroulante (le champ "name" que nous avons corrigé)
        $agencies = \App\Models\Agency::all();

        // On retourne la vue du formulaire
        return view('admin.packages.create', compact('agencies'));
    }

    /**
     * Détails d'un colis avec sa Timeline.
     */
    public function show($id)
    {
        $colis = Colis::with(['agence', 'historiques' => function ($q) {
            $q->orderBy('created_at', 'desc');
        }])
            ->where('id_colis', $id)
            ->firstOrFail();

        return view('admin.packages.show', compact('colis'));
    }

    /**
     * Génération du reçu PDF avec QR Code SVG (Sans Imagick).
     */
    public function generatePDF($id)
    {
        // On charge l'agence pour éviter "Non définie" sur le reçu
        $colis = Colis::with('agence')->where('id_colis', $id)->firstOrFail();

        $urlSuivi = route('public.track', $colis->code_suivi);

        // Génération en format SVG pour la compatibilité XAMPP
        $qrcode = QrCode::size(150)->margin(1)->generate($urlSuivi);

        $pdf = Pdf::loadView('admin.pdf.recu', compact('colis', 'qrcode'));

        // Option pour forcer le support des images/svg si nécessaire
        $pdf->setOption(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]);

        return $pdf->download('recu-'.$colis->code_suivi.'.pdf');
    }

    /**
     * Formulaire d'édition.
     */
    public function edit($id)
    {
        $package = Colis::where('id_colis', $id)->firstOrFail();
        $agencies = Agency::all();

        return view('admin.packages.edit', compact('package', 'agencies'));
    }

    /**
     * Mise à jour du colis et ajout à l'historique si le statut change.
     */
    public function update(Request $request, $id)
    {
        $package = Colis::where('id_colis', $id)->firstOrFail();

        $request->validate([
            'id_agence' => 'required|exists:agencies,id',
            'statut' => 'required',
        ]);

        $oldStatus = $package->statut;

        $data = $request->all();
        $data['agence_depart'] = $request->id_agence;
        unset($data['id_agence']);

        $package->update($data);

        // Historisation automatique en cas de changement de statut [cite: 4]
        if ($oldStatus != $request->statut) {
            Historique::create([
                'id_colis' => $package->id_colis,
                'statut' => $request->statut,
                'commentaire' => 'Mise à jour automatique du statut.',
            ]);
        }

        return redirect()->route('packages.index')->with('success', 'Colis mis à jour !');
    }

    /**
     * Suppression d'un colis.
     */
    public function destroy($id)
    {
        $package = Colis::where('id_colis', $id)->firstOrFail();
        $package->delete();

        return redirect()->route('packages.index')->with('success', 'Colis supprimé.');
    }

    public function trackPublic(Request $request)
    {
        $code = $request->input('tracking_code');

        // On cherche le colis avec son agence associée
        $colis = \App\Models\Colis::with('agence')
            ->where('code_suivi', $code)
            ->first();

        if (! $colis) {
            // Si le code est mauvais, on revient en arrière avec un message d'erreur
            return back()->with('error', 'Désolé, aucun colis ne correspond à ce code.');
        }

        // Si trouvé, on affiche la vue que tu as déjà créée
        return view('public.tracking', compact('colis'));
    }
}
