<?php

namespace App\Http\Controllers;

use App\Models\Livreur;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LivreurController extends Controller
{
    /**
     * Liste de tous les livreurs (admin)
     */
    public function index()
    {
        $livreurs = Livreur::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.livreurs.index', compact('livreurs'));
    }

    /**
     * Formulaire d'ajout d'un livreur via son email
     */
    public function create()
    {
        return view('admin.livreurs.create');
    }

    /**
     * Enregistre un nouveau livreur
     */
    public function store(Request $request)
    {
        $request->validate([
            'email'        => 'required|email',
            'vehicle_type' => 'required|in:moto,tricycle,fourgonnette',
            'vehicle_plate'=> 'nullable|string|max:20',
            'phone_number' => 'nullable|string|max:20',
            'notes'        => 'nullable|string',
        ]);

        // Trouver l'utilisateur par email
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Aucun utilisateur trouvé avec cet email.'])->withInput();
        }

        // Vérifier s'il n'est pas déjà livreur
        $exists = Livreur::where('user_id', $user->id)->exists();
        if ($exists) {
            return back()->withErrors(['email' => 'Cet utilisateur est déjà enregistré comme livreur.'])->withInput();
        }

        Livreur::create([
            'user_id'      => $user->id,
            'vehicle_type' => $request->vehicle_type,
            'vehicle_plate'=> $request->vehicle_plate,
            'phone_number' => $request->phone_number ?? $user->phone_number,
            'notes'        => $request->notes,
            'status'       => 'active',
            'is_available' => true,
        ]);

        return redirect()->route('admin.livreurs.index')
            ->with('success', "Livreur {$user->firstname} {$user->lastname} ajouté avec succès.");
    }

    /**
     * Modifier un livreur
     */
    public function edit(Livreur $livreur)
    {
        return view('admin.livreurs.edit', compact('livreur'));
    }

    /**
     * Mettre à jour un livreur
     */
    public function update(Request $request, Livreur $livreur)
    {
        $request->validate([
            'vehicle_type' => 'required|in:moto,tricycle,fourgonnette',
            'vehicle_plate'=> 'nullable|string|max:20',
            'phone_number' => 'nullable|string|max:20',
            'status'       => 'required|in:active,inactive,suspended',
            'notes'        => 'nullable|string',
        ]);

        $livreur->update($request->only([
            'vehicle_type', 'vehicle_plate', 'phone_number', 'status', 'notes'
        ]));

        return redirect()->route('admin.livreurs.index')
            ->with('success', 'Livreur mis à jour avec succès.');
    }

    /**
     * Supprimer un livreur
     */
    public function destroy(Livreur $livreur)
    {
        $name = $livreur->user->firstname . ' ' . $livreur->user->lastname;
        $livreur->delete();

        return redirect()->route('admin.livreurs.index')
            ->with('success', "Livreur {$name} supprimé.");
    }
}
