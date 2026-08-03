<?php

namespace App\Http\Controllers;

use App\Models\Livraison;
use App\Models\Livreur;
use App\Models\LivraisonTarif;
use App\Models\LivreurPosition;
use App\Services\LivraisonNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Version mise à jour du LivraisonController avec les notifications intégrées.
 * Remplace le fichier controllers/LivraisonController.php
 */
class LivraisonController extends Controller
{
    public function __construct(
        private LivraisonNotificationService $notif
    ) {}

    // ══════════════════════════════════════════════
    // ADMIN
    // ══════════════════════════════════════════════
    public function apiClientIndex()
{
    $livraisons = Livraison::with(['livreur.user'])
        ->where('client_id', Auth::id())
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json([
        'success'    => true,
        'livraisons' => $livraisons->map(function ($liv) {
            return [
                'id'               => $liv->id,
                'reference'        => $liv->reference,
                'status'           => $liv->status,
                'status_label'     => $liv->status_label,
                'depart_quartier'  => $liv->depart_quartier,
                'depart_ville'     => $liv->depart_ville,
                'depart_lat'       => (float) $liv->depart_lat,
                'depart_lng'       => (float) $liv->depart_lng,
                'depart_contact'   => $liv->depart_contact,
                'arrivee_quartier' => $liv->arrivee_quartier,
                'arrivee_ville'    => $liv->arrivee_ville,
                'arrivee_lat'      => (float) $liv->arrivee_lat,
                'arrivee_lng'      => (float) $liv->arrivee_lng,
                'arrivee_contact'  => $liv->arrivee_contact,
                'vehicle_type'     => $liv->vehicle_type,
                'vehicle_type_label' => $liv->vehicle_type_label,
                'distance_km'      => number_format($liv->distance_km, 2),
                'montant_total'    => $liv->montant_total,
                'notes'            => $liv->notes,
                'created_at'       => $liv->created_at->format('d/m/Y H:i'),
                'assigned_at'      => $liv->assigned_at?->toISOString(),
                'accepted_at'      => $liv->accepted_at?->toISOString(),
                'picked_up_at'     => $liv->picked_up_at?->toISOString(),
                'delivered_at'     => $liv->delivered_at?->toISOString(),
                'livreur'          => $liv->livreur ? [
                    'nom'          => $liv->livreur->user->firstname . ' ' . $liv->livreur->user->lastname,
                    'phone'        => $liv->livreur->phone_number,
                    'vehicle_type' => $liv->livreur->vehicle_type_label,
                ] : null,
            ];
        }),
    ]);
}
    public function adminIndex()
    {
        $livraisons = Livraison::with(['client', 'livreur.user'])
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'pending'   => $livraisons->where('status', 'pending')->count(),
            'en_cours'  => $livraisons->whereIn('status', ['assigned','accepted','picked_up'])->count(),
            'delivered' => $livraisons->where('status', 'delivered')->count(),
            'cancelled' => $livraisons->where('status', 'cancelled')->count(),
        ];

        return view('admin.livraisons.index', compact('livraisons', 'stats'));
    }

    public function adminShow(Livraison $livraison)
    {
        $livraison->load(['client', 'livreur.user', 'positions']);
        $livreurs = Livreur::with('user')->actif()->orderBy('is_available', 'desc')->get();

        return view('admin.livraisons.show', compact('livraison', 'livreurs'));
    }
public function assigner(Request $request, Livraison $livraison)
{
    $request->validate([
        'livreur_id'    => 'required|exists:livreurs,id',
        'montant_total' => 'required|numeric|min:0',
    ]);

    if (!in_array($livraison->status, ['pending', 'assigned'])) {
        return back()->withErrors(['status' => 'Cette livraison ne peut plus être assignée.']);
    }

    $livraison->update([
        'livreur_id'    => $request->livreur_id,
        'montant_total' => $request->montant_total,
        'status'        => 'assigned',
        'assigned_at'   => now(),
    ]);

    $livraison->load('livreur.user');
    $this->notif->notifyLivreurAssigne($livraison);

    return back()->with('success', 'Livreur assigné. Montant fixé à ' . number_format($request->montant_total, 0, ',', ' ') . ' XOF.');
}
    public function annulerAdmin(Request $request, Livraison $livraison)
    {
        $request->validate(['cancel_reason' => 'nullable|string|max:500']);

        $livraison->update([
            'status'        => 'cancelled',
            'cancelled_at'  => now(),
            'cancel_reason' => $request->cancel_reason,
        ]);

        if ($livraison->livreur_id) {
            $livraison->livreur?->update(['is_available' => true]);
        }

        return back()->with('success', 'Livraison annulée.');
    }

    // ══════════════════════════════════════════════
    // TARIFS
    // ══════════════════════════════════════════════

    public function tarifIndex()
    {
        $tarifs = LivraisonTarif::all()->keyBy('vehicle_type');
        return view('admin.livraisons.tarifs', compact('tarifs'));
    }

    public function tarifUpdate(Request $request)
    {
        $request->validate([
            'tarifs'                    => 'required|array',
            'tarifs.*.vehicle_type'     => 'required|in:moto,tricycle,fourgonnette',
            'tarifs.*.prix_par_km'      => 'required|numeric|min:0',
        ]);

        foreach ($request->tarifs as $data) {
            LivraisonTarif::where('vehicle_type', $data['vehicle_type'])->update([
                'prix_par_km'    => $data['prix_par_km'],
                'updated_by'     => Auth::id(),
            ]);
        }

        return back()->with('success', 'Tarifs mis à jour.');
    }

    // ══════════════════════════════════════════════
    // CLIENT
    // ══════════════════════════════════════════════

    public function clientIndex()
    {
        $livraisons = Livraison::with(['livreur.user'])
            ->where('client_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        $tarifs = LivraisonTarif::getTarifs();

        return view('client.livraisons.index', compact('livraisons', 'tarifs'));
    }

    public function clientStore(Request $request)
    {
        $request->validate([
            'depart_lat'       => 'required|numeric',
            'depart_lng'       => 'required|numeric',
            'depart_ville'     => 'required|string|max:100',
            'depart_quartier'  => 'nullable|string|max:100',
            'depart_adresse'   => 'nullable|string|max:255',
            'depart_contact'   => 'nullable|string|max:30',
            'arrivee_lat'      => 'required|numeric',
            'arrivee_lng'      => 'required|numeric',
            'arrivee_ville'    => 'required|string|max:100',
            'arrivee_quartier' => 'nullable|string|max:100',
            'arrivee_adresse'  => 'nullable|string|max:255',
            'arrivee_contact'  => 'nullable|string|max:30',
            'vehicle_type'     => 'required|in:moto,tricycle,fourgonnette',
            'distance_km'      => 'required|numeric|min:0.1',
            'notes'            => 'nullable|string|max:500',
        ]);

        $calcul = Livraison::calculerMontant($request->vehicle_type, $request->distance_km);

        $livraison = Livraison::create([
            'client_id'            => Auth::id(),
            'depart_lat'           => $request->depart_lat,
            'depart_lng'           => $request->depart_lng,
            'depart_ville'         => $request->depart_ville,
            'depart_quartier'      => $request->depart_quartier,
            'depart_adresse'       => $request->depart_adresse,
            'depart_contact'       => $request->depart_contact,
            'arrivee_lat'          => $request->arrivee_lat,
            'arrivee_lng'          => $request->arrivee_lng,
            'arrivee_ville'        => $request->arrivee_ville,
            'arrivee_quartier'     => $request->arrivee_quartier,
            'arrivee_adresse'      => $request->arrivee_adresse,
            'arrivee_contact'      => $request->arrivee_contact,
            'vehicle_type'         => $request->vehicle_type,
            'distance_km'          => $request->distance_km,
            'prix_par_km_applique' => $calcul['prix_par_km'],
            'montant_total'        => $calcul['total'],
            'notes'                => $request->notes,
            'status'               => 'pending',
        ]);

        $this->notif->notifyLivraisonCreee($livraison);

        return response()->json([
            'success'   => true,
            'message'   => 'Livraison créée ! Référence : ' . $livraison->reference,
            'reference' => $livraison->reference,
        ]);
    }

    public function clientSuivi(Livraison $livraison)
    {
        if ($livraison->client_id !== Auth::id()) abort(403);

        $livraison->load(['livreur.user', 'positions' => function ($q) {
            $q->latest('recorded_at')->limit(1);
        }]);

        return view('client.livraisons.suivi', compact('livraison'));
    }

    // ══════════════════════════════════════════════
    // API — Position + Statut (polling client & admin)
    // ══════════════════════════════════════════════

    /**
     * Retourne la dernière position GPS du livreur + le statut + les timestamps.
     * Utilisé par le polling côté client ET côté admin.
     * Route : GET /api/livraisons/{livraison}/position
     */

public function apiPosition(Livraison $livraison)
{
    // ── Autorisation ──────────────────────────────────────────────
    $user = Auth::user();
    if (
        $livraison->client_id !== $user->id
        && $user->role !== 'admin'
        && optional($user->livreur)->id !== $livraison->livreur_id
    ) {
        return response()->json(['error' => 'Non autorisé'], 403);
    }

    // ── Position la plus récente ──────────────────────────────────
    $position = LivreurPosition::where('livraison_id', $livraison->id)
        ->latest('recorded_at')
        ->first();

    // ── Timestamps — NE PAS utiliser array_filter ─────────────────
    // array_filter() supprime les clés null → Flutter reçoit un objet
    // vide {} au lieu de { assigned: null, accepted: null, ... }
    // et times['assigned'] plante côté Dart.
    // On retourne TOUJOURS toutes les clés, avec null si non défini.
    $livraison->refresh();
    $times = [
        'assigned'  => $livraison->assigned_at?->toISOString(),
        'accepted'  => $livraison->accepted_at?->toISOString(),
        'picked_up' => $livraison->picked_up_at?->toISOString(),
        'delivered' => $livraison->delivered_at?->toISOString(),
        'cancelled' => $livraison->cancelled_at?->toISOString(),
    ];

    return response()->json([
        'status'   => $livraison->status,
        'times'    => $times,
        'position' => $position ? [
            'lat'         => (float) $position->latitude,
            'lng'         => (float) $position->longitude,
            'recorded_at' => $position->recorded_at->toISOString(),
        ] : null,
        'livreur'  => $livraison->livreur ? [
            'nom'          => $livraison->livreur->user->firstname
                              . ' ' .
                              $livraison->livreur->user->lastname,
            'phone'        => $livraison->livreur->phone_number,
            'vehicle_type' => $livraison->livreur->vehicle_type_label,
        ] : null,
    ]);
}

    public function apiCalculPrix(Request $request)
    {
        $request->validate([
            'vehicle_type' => 'required|in:moto,tricycle,fourgonnette',
            'distance_km'  => 'required|numeric|min:0',
        ]);

        $calcul = Livraison::calculerMontant($request->vehicle_type, $request->distance_km);

        return response()->json([
            'prix_par_km' => $calcul['prix_par_km'],
            'total'       => $calcul['total'],
            'tarifs'      => LivraisonTarif::getTarifs(),
        ]);
    }

    // ══════════════════════════════════════════════
    // LIVREUR
    // ══════════════════════════════════════════════

    public function livreurIndex()
    {
        $livreur = Livreur::where('user_id', Auth::id())->firstOrFail();

        $livraisons = Livraison::with('client')
            ->where('livreur_id', $livreur->id)
            ->orderByRaw("FIELD(status, 'picked_up', 'accepted', 'assigned', 'delivered', 'cancelled')")
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livreur.livraisons.index', compact('livraisons', 'livreur'));
    }

    public function livreurAccepter(Livraison $livraison)
    {
        $livreur = Livreur::where('user_id', Auth::id())->firstOrFail();

        if ($livraison->livreur_id !== $livreur->id || $livraison->status !== 'assigned') {
            return back()->with('error', 'Action non permise.');
        }

        $livraison->update(['status' => 'accepted', 'accepted_at' => now()]);
        $livreur->update(['is_available' => false]);
        $livraison->load('livreur.user');
        $this->notif->notifyLivreurEnRoute($livraison);

        return back()->with('success', 'Livraison acceptée ! Rendez-vous au point de départ.');
    }

    public function livreurRecuperer(Livraison $livraison)
    {
        $livreur = Livreur::where('user_id', Auth::id())->firstOrFail();

        if ($livraison->livreur_id !== $livreur->id || $livraison->status !== 'accepted') {
            return back()->with('error', 'Action non permise.');
        }

        $livraison->update(['status' => 'picked_up', 'picked_up_at' => now()]);

        return back()->with('success', 'Colis récupéré ! Activez le GPS et dirigez-vous vers la destination.');
    }

    public function livreurLivrer(Livraison $livraison)
    {
        $livreur = Livreur::where('user_id', Auth::id())->firstOrFail();

        if ($livraison->livreur_id !== $livreur->id || $livraison->status !== 'picked_up') {
            return back()->with('error', 'Action non permise.');
        }

        $livraison->update(['status' => 'delivered', 'delivered_at' => now()]);
        $livreur->update(['is_available' => true]);
        $this->notif->notifyLivraisonEffectuee($livraison);

        return back()->with('success', 'Livraison confirmée ! 🎉 Vous êtes à nouveau disponible.');
    }

    /**
     * Reçoit la position GPS du livreur et la stocke.
     * Utilisé par le watchPosition côté livreur.
     * Route : POST /api/livraisons/{livraison}/position
     */
  public function livreurUpdatePosition(Request $request, Livraison $livraison)
{
    $livreur = Livreur::where('user_id', Auth::id())->firstOrFail();

    if ($livraison->livreur_id !== $livreur->id) {
        return response()->json(['error' => 'Non autorisé'], 403);
    }

    $request->validate([
        'latitude'  => 'required|numeric|between:-90,90',
        'longitude' => 'required|numeric|between:-180,180',
    ]);

    $last = LivreurPosition::where('livraison_id', $livraison->id)
        ->where('livreur_id', $livreur->id)  // ✅ filtrer aussi par livreur
        ->latest('recorded_at')
        ->first();

    if ($last) {
        $diffSec = now()->diffInSeconds($last->recorded_at);

        // ✅ Augmenter le délai minimum (5s trop court pour les requêtes concurrentes)
        if ($diffSec < 10) {
            return response()->json(['success' => true, 'skipped' => true]);
        }

        // ✅ Vérifier aussi la distance (éviter doublons GPS identiques)
        $sameLat = abs($last->latitude  - $request->latitude)  < 0.00005;
        $sameLng = abs($last->longitude - $request->longitude) < 0.00005;

        if ($sameLat && $sameLng) {
            return response()->json(['success' => true, 'skipped' => true]);
        }
    }

    // ✅ Toujours créer un nouvel enregistrement (historique)
    LivreurPosition::create([
        'livraison_id' => $livraison->id,
        'livreur_id'   => $livreur->id,
        'latitude'     => $request->latitude,
        'longitude'    => $request->longitude,
        'recorded_at'  => now(),
    ]);

    $livreur->updatePosition($request->latitude, $request->longitude, $livraison->id);

    return response()->json(['success' => true]);
}

}
