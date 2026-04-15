<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agence;
use App\Models\Package;
use App\Models\Historique;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PackageController extends Controller
{
    /**
     * Liste des colis avec affichage global pour l'admin
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        // On récupère les colis avec l'agence, classés du plus récent au plus ancien
        $query = Package::with(['agence'])->latest();

        // Recherche par mot-clé
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('code_suivi', 'LIKE', "%{$search}%")
                  ->orWhere('nom_expediteur', 'LIKE', "%{$search}%")
                  ->orWhere('telephone_expediteur', 'LIKE', "%{$search}%")
                  ->orWhere('nom_destinataire', 'LIKE', "%{$search}%");
            });
        }

        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        /**
         * CORRECTION : Visibilité des colis
         * Si l'utilisateur n'est pas admin (ex: un agent d'agence), 
         * il ne voit que les colis de son agence.
         */
        if ($user->role !== 'admin' && $user->agency_id) {
            $query->where('agence_depart', $user->agency_id);
        }

        $colis = $query->paginate(15);

        return view('admin.packages.index', compact('colis'));
    }

    public function create(): View
    {
        $agencies = Agence::all();
        return view('admin.packages.create', compact('agencies'));
    }

    /**
     * Enregistrement sécurisé avec user_id
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom_expediteur' => 'required|string|max:255',
            'telephone_expediteur' => 'required|string|max:20',
            'nom_destinataire' => 'required|string|max:255',
            'telephone_destinataire' => 'required|string',
            'type_colis' => 'required|string',
            'agence_depart' => 'required|exists:agencies,id',
            'poids' => 'required|numeric|min:0.1',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
        ]);

        // Création du colis lié à l'utilisateur connecté
        $package = Package::create(array_merge($validated, [
            'user_id' => Auth::id(),
            'date_envoi' => now(),
            'statut' => 'En attente',
        ]));

        // Historique initial
        Historique::create([
            'id_colis' => $package->id_colis,
            'statut' => 'En attente',
            'commentaire' => 'Colis enregistré par ' . Auth::user()->name . ' dans le système TRANSIT-EYE.'
        ]);

        return redirect()->route('admin.packages.index')
            ->with('success', "Le colis {$package->code_suivi} a été enregistré avec succès.");
    }

    public function generatePDF(int $id)
    {
        $package = Package::with('agence')->where('id_colis', $id)->firstOrFail();

        $qrcode = base64_encode(QrCode::format('svg')
            ->size(150)
            ->margin(1)
            ->errorCorrection('H')
            ->generate(route('tracking.search', ['code' => $package->code_suivi])));

        $pdf = Pdf::loadView('admin.packages.pdf.recu', compact('package', 'qrcode'))
                  ->setPaper('a5', 'portrait');

        return $pdf->stream("Recu-TransitEye-{$package->code_suivi}.pdf");
    }

    public function show(int $id): View
    {
        $package = Package::with(['agence', 'historiques'])->where('id_colis', $id)->firstOrFail();
        return view('admin.packages.show', compact('package'));
    }

    public function edit(int $id): View
    {
        $package = Package::where('id_colis', $id)->firstOrFail();
        $agencies = Agence::all();
        return view('admin.packages.edit', compact('package', 'agencies'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $package = Package::where('id_colis', $id)->firstOrFail();
        $ancienStatut = $package->statut;

        $validated = $request->validate([
            'nom_expediteur' => 'required|string|max:255',
            'telephone_expediteur' => 'required|string|max:20',
            'nom_destinataire' => 'required|string|max:255',
            'telephone_destinataire' => 'required|string',
            'statut' => 'required|string',
            'agence_depart' => 'required|exists:agencies,id',
            'prix' => 'required|numeric|min:0',
        ]);

        $package->update($validated);

        if ($ancienStatut !== $request->statut) {
            Historique::create([
                'id_colis' => $package->id_colis,
                'statut' => $request->statut,
                'commentaire' => 'Mise à jour du statut par ' . Auth::user()->name
            ]);
        }

        return redirect()->route('admin.packages.index')->with('success', "Colis mis à jour.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $package = Package::where('id_colis', $id)->firstOrFail();
        $package->delete();

        return redirect()->route('admin.packages.index')->with('success', 'Le colis a été retiré.');
    }
}