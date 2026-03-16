<?php

namespace App\Http\Controllers;

use App\Models\Agence;
use App\Models\Package;
use App\Models\User;
use App\Models\Agency;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        // On récupère tous les colis de la table 'colis'
        $packages = Package::all();
        return view('packages.index', compact('packages'));
    }

    public function create()
    {
        $users = User::all();
        $agencies = Agence::all();
        return view('packages.create', compact('users', 'agencies'));
    }

    public function store(Request $request)
    {
        // Validation : on vérifie que les champs du formulaire sont remplis
        $request->validate([
            'code_suivi'    => 'required|unique:colis,code_suivi',
            'agence_depart' => 'required',
            'poids'         => 'required',
            'type_colis'    => 'required',
            'date_envoi'    => 'required',
        ]);

        // On crée le colis. L'id_colis se génère tout seul grâce à la base de données.
        Package::create($request->all());

        return redirect()->route('packages.index')->with('success', 'Félicitations Kenne, le colis est enregistré !');
    }

    public function track(Request $request)
    {
        $package = null;
        if ($request->has('code')) {
            // Attention : ici on utilise 'code_suivi' car c'est le nom dans ta migration
            $package = Package::where('code_suivi', $request->code)->first();
        }
        return view('packages.track', compact('package'));
    }

    public function updateStatus(Request $request, $id)
    {
        // On cherche par 'id_colis' au lieu de 'id'
        $package = Package::findOrFail($id);

        // On utilise 'STATUT' en majuscules comme dans ta migration
        $package->STATUT = $request->status;
        $package->save();

        return back()->with('success', 'Statut mis à jour !');
    }
}
