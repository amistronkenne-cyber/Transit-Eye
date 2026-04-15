<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Agence; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('agency')
            ->where('role', 'agent')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        // Récupère les agences pour la liste déroulante du formulaire de création
        $agences = Agence::orderBy('name')->get(); 
        return view('admin.users.create', compact('agences'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'phone'     => ['nullable', 'string', 'max:20'],
            'agency_id' => ['required', 'exists:agencies,id'], 
            'email'     => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password'  => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::create([
            'name'      => $request->name,
            'phone'     => $request->phone,
            'agency_id' => $request->agency_id,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => 'agent',
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'L\'agent a été créé et affecté à son agence.');
    }

    public function edit(User $user)
    {
        if ($user->role !== 'agent') {
            return redirect()->route('admin.users.index')->with('error', 'Action non autorisée.');
        }

        // CORRECTIF : On récupère les agences ici aussi pour le formulaire de modification
        $agences = Agence::orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'agences'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'phone'     => ['nullable', 'string', 'max:20'],
            'agency_id' => ['required', 'exists:agencies,id'], // Validation de l'agence ajoutée
            'email'     => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$user->id],
        ]);

        // Mise à jour incluant l'agence
        $user->update([
            'name'      => $request->name,
            'phone'     => $request->phone,
            'email'     => $request->email,
            'agency_id' => $request->agency_id, // Prise en compte du changement d'agence
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'password' => ['confirmed', Rules\Password::defaults()],
            ]);
            $user->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'Profil de l\'agent mis à jour avec succès.');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Opération impossible : vous êtes connecté avec ce compte.');
        }

        if ($user->role !== 'agent') {
            return back()->with('error', 'Seuls les comptes agents peuvent être supprimés ici.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'L\'agent a été retiré du système.');
    }
}