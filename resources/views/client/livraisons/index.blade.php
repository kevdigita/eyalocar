{{-- resources/views/client/livraisons/index.blade.php --}}
@extends('arsha.app', ['title' => 'Mes Livraisons'])

@section('content')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
/* ════════════════ BASE ════════════════ */
:root { --green:#114912; --green-light:#e8f5e9; }

/* ════════════════ LISTE ════════════════ */
.liv-card { border-radius:12px;margin-bottom:16px;box-shadow:0 2px 8px rgba(0,0,0,.07);transition:transform .2s;border:none; }
.liv-card:hover { transform:translateY(-2px);box-shadow:0 6px 20px rgba(0,0,0,.1); }
.status-badge { padding:4px 12px;border-radius:20px;font-size:12px;font-weight:600; }
.status-pending   { background:#fff3cd;color:#856404; }
.status-assigned  { background:#cff4fc;color:#055160; }
.status-accepted  { background:#cfe2ff;color:#084298; }
.status-picked_up { background:#e2e3e5;color:#41464b; }
.status-delivered { background:#d1e7dd;color:#0f5132; }
.status-cancelled { background:#f8d7da;color:#842029; }
.point-marker { width:13px;height:13px;border-radius:50%;display:inline-block;vertical-align:middle;margin-right:5px; }

/* ════════════════ MODAL DÉTAIL ════════════════ */
#modal-detail { display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.65);z-index:9990;overflow-y:auto; }
#modal-detail-inner { background:white;max-width:860px;margin:30px auto 60px;border-radius:16px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.3); }
#map-detail { height:320px; }
.det-table td { padding:5px 8px;font-size:13px;vertical-align:top; }
.det-table td:first-child { color:#888;width:100px;white-space:nowrap; }
.det-table td:last-child { font-weight:500;color:#222; }
.det-tl { display:flex;flex-direction:column;border-left:2px solid #e0e0e0;margin-left:6px; }
.det-tl-item { display:flex;align-items:flex-start;gap:10px;padding:5px 0 5px 14px;position:relative; }
.det-tl-dot { position:absolute;left:-6px;top:7px;width:10px;height:10px;border-radius:50%;background:#ccc;border:2px solid #fff;box-shadow:0 0 0 2px #ccc; }
.det-tl-item.done .det-tl-dot { background:#28a745;box-shadow:0 0 0 2px #28a745; }
.det-tl-item.done .det-tl-lbl { color:#28a745; }
.det-tl-lbl { font-size:12px;color:#999; }
.det-route-banner { background:linear-gradient(135deg,#114912,#1e7f20);color:white;padding:8px 14px;display:flex;gap:16px;align-items:center;justify-content:center;flex-wrap:wrap; }
.det-rstat { text-align:center; }
.det-rstat .rv { font-size:16px;font-weight:700;display:block; }
.det-rstat .rl { font-size:10px;opacity:.8; }
.det-sep { width:1px;height:30px;background:rgba(255,255,255,.3); }
#det-route-loading { text-align:center;padding:8px;color:#114912;font-size:13px;font-weight:600;display:none; }

/* ════════════════ MODAL CRÉATION ════════════════ */
#modal-livraison { display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.65);z-index:9999;overflow-y:auto; }
#map-modal { height:360px;border-radius:8px;margin-bottom:10px; }
#route-info-banner { display:none;background:linear-gradient(135deg,#114912,#1a6b1c);color:white;border-radius:10px;padding:12px 16px;margin-bottom:12px;font-size:14px; }
#route-info-banner .rs { text-align:center; }
#route-info-banner .rs .rv { font-size:20px;font-weight:700;display:block; }
#route-info-banner .rs .rl { font-size:11px;opacity:.85; }
#route-loading { display:none;text-align:center;padding:8px;color:#114912;font-size:13px;font-weight:600; }
.vehicle-option { border:2px solid #dee2e6;border-radius:12px;padding:12px 10px;cursor:pointer;text-align:center;flex:1;transition:all .2s; }
.vehicle-option:hover { border-color:#114912;background:#f0f7f0; }
.vehicle-option.selected { border-color:#114912;background:#e8f5e9; }
.vehicle-option .emoji { font-size:26px; }
.vehicle-option .vl { font-size:12px;font-weight:700;margin-top:4px; }
.vehicle-option .vt { font-size:10px;color:#666;margin-top:3px; }

/* ════════════════ SPINNERS ════════════════ */
.spin { display:inline-block;width:16px;height:16px;border:3px solid #dee2e6;border-top-color:#114912;border-radius:50%;animation:sp .7s linear infinite;vertical-align:middle;margin-right:8px; }
@keyframes sp { to { transform:rotate(360deg); } }
</style>

{{-- ═══════════════════════════════════════════
     LISTE
═══════════════════════════════════════════ --}}
<section class="section" style="padding-top:120px;min-height:100vh;background:#f8f9fa;">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 style="font-weight:700;font-family:'Ubuntu';">📦 Mes Livraisons</h3>
            <button class="btn text-white" onclick="openCreate()"
                    style="border-radius:25px;padding:10px 24px;background:#114912;border-color:#114912;">
                <i class="fa fa-plus"></i> Créer une livraison
            </button>
        </div>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        {{-- Filtres --}}
        <div class="d-flex gap-2 mb-4 flex-wrap">
            @foreach(['all'=>'Toutes','pending'=>'En attente','assigned'=>'Assignées','accepted'=>'Acceptées','picked_up'=>'En route','delivered'=>'Livrées','cancelled'=>'Annulées'] as $k=>$v)
            <button class="btn btn-sm btn-outline-secondary filter-btn" data-filter="{{ $k }}"
                    onclick="filterLivraisons(this)" style="border-radius:20px;">{{ $v }}</button>
            @endforeach
        </div>

        {{-- Cartes livraisons --}}
        <div id="livraisons-list">
            @forelse($livraisons as $liv)
            <div class="card liv-card" data-status="{{ $liv->status }}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="status-badge status-{{ $liv->status }}">{{ $liv->status_label }}</span>
                            <code style="font-size:12px;">{{ $liv->reference }}</code>
                        </div>
                        <small class="text-muted">{{ $liv->created_at->format('d/m/Y H:i') }}</small>
                    </div>

                    <div class="row align-items-center">
                        <div class="col-md-5">
                            <p class="mb-1 small">
                                <span class="point-marker" style="background:#28a745;"></span>
                                <strong>{{ $liv->depart_quartier }}</strong>, {{ $liv->depart_ville }}
                            </p>
                            <p class="mb-1 small">
                                <span class="point-marker" style="background:#dc3545;"></span>
                                <strong>{{ $liv->arrivee_quartier }}</strong>, {{ $liv->arrivee_ville }}
                            </p>
                            @if($liv->notes)
                            <p class="text-muted mb-0" style="font-size:12px;"><i class="fa fa-comment"></i> {{ $liv->notes }}</p>
                            @endif
                        </div>

                        <div class="col-md-3">
                            <p class="mb-1 small"><strong>{{ $liv->vehicle_type_label }}</strong></p>
                            <p class="mb-1 small text-muted">{{ number_format($liv->distance_km,1) }} km</p>
                            @if($liv->livreur)
                            <p class="mb-0 small"><i class="fa fa-user"></i> {{ $liv->livreur->user->firstname }} {{ $liv->livreur->user->lastname }}</p>
                            @endif
                        </div>

                        <div class="col-md-4 text-end">


                            {{-- Bouton VOIR --}}
                            <button class="btn btn-sm btn-outline-secondary me-1" style="border-radius:20px;"
                                onclick="openDetail({{ json_encode([
                                    'id'               => $liv->id,
                                    'reference'        => $liv->reference,
                                    'status'           => $liv->status,
                                    'status_label'     => $liv->status_label,
                                    'client'           => $liv->client->firstname.' '.$liv->client->lastname,
                                    'phone'            => $liv->client->phone_number,
                                    'created_at'       => $liv->created_at->format('d/m/Y H:i'),
                                    'depart_lat'       => (float)$liv->depart_lat,
                                    'depart_lng'       => (float)$liv->depart_lng,
                                    'depart_quartier'  => $liv->depart_quartier,
                                    'depart_ville'     => $liv->depart_ville,
                                    'depart_contact'   => $liv->depart_contact,
                                    'arrivee_lat'      => (float)$liv->arrivee_lat,
                                    'arrivee_lng'      => (float)$liv->arrivee_lng,
                                    'arrivee_quartier' => $liv->arrivee_quartier,
                                    'arrivee_ville'    => $liv->arrivee_ville,
                                    'arrivee_contact'  => $liv->arrivee_contact,
                                    'vehicle_type'     => $liv->vehicle_type_label,
                                    'vehicle_type_raw' => $liv->vehicle_type,
                                    'distance_km'      => number_format($liv->distance_km,2),
                                    'montant_total'    => number_format($liv->montant_total,0,',',' ').' XOF',
                                    'notes'            => $liv->notes,
                                    'livreur'          => $liv->livreur ? $liv->livreur->user->firstname.' '.$liv->livreur->user->lastname : null,
                                    'livreur_phone'    => $liv->livreur->phone_number ?? null,
                                    'assigned_at'      => $liv->assigned_at?->format('d/m H:i'),
                                    'accepted_at'      => $liv->accepted_at?->format('d/m H:i'),
                                    'picked_up_at'     => $liv->picked_up_at?->format('d/m H:i'),
                                    'delivered_at'     => $liv->delivered_at?->format('d/m H:i'),
                                ]) }})">
                                <i class="fa fa-eye"></i> Voir
                            </button>

                            @if(in_array($liv->status, ['accepted','picked_up']))
                            <a href="{{ route('client.livraisons.suivi', $liv) }}"
                               class="btn btn-sm text-white" style="border-radius:20px;background:#114912;">
                                <i class="fa fa-map-marker"></i> Suivre
                            </a>
                            @elseif($liv->status === 'delivered')
                            <span class="badge bg-success">✅ Livré le {{ $liv->delivered_at?->format('d/m H:i') }}</span>
                            @elseif($liv->status === 'cancelled')
                            <span class="badge bg-danger">❌ Annulé</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-5">
                <p class="text-muted mt-3">Vous n'avez aucune livraison pour l'instant.</p>
                <button class="btn text-white" onclick="openCreate()"
                        style="border-radius:25px;background:#114912;">
                    Créer ma première livraison
                </button>
            </div>
            @endforelse
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════
     MODAL DÉTAIL LIVRAISON
═══════════════════════════════════════════ --}}
<div id="modal-detail">
    <div id="modal-detail-inner">
        {{-- Header --}}
        <div style="background:#114912;color:white;padding:16px 22px;display:flex;justify-content:space-between;align-items:center;">
            <div>
                <h5 style="margin:0;font-size:16px;" id="det-reference">—</h5>
                <span id="det-status-badge" class="status-badge" style="margin-top:4px;display:inline-block;"></span>
            </div>
            <button onclick="closeDetail()" style="background:none;border:none;color:white;font-size:28px;cursor:pointer;line-height:1;">×</button>
        </div>

        <div class="row g-0">
            {{-- Colonne gauche : infos --}}
            <div class="col-md-5" style="padding:18px;border-right:1px solid #f0f0f0;overflow-y:auto;max-height:520px;">

                {{-- Client --}}
                <div style="background:#f8f9fa;border-radius:10px;padding:12px;margin-bottom:12px;">
                    <p class="mb-1 small text-muted">👤 CLIENT</p>
                    <p class="mb-0 fw-bold" id="det-client">—</p>
                    <p class="mb-0 small" id="det-phone">—</p>
                    <p class="mb-0 small text-muted" id="det-created">—</p>
                </div>

                {{-- Trajet --}}
                <div class="d-flex gap-2 mb-3">
                    <div style="display:flex;flex-direction:column;align-items:center;padding-top:6px;">
                        <div style="width:12px;height:12px;border-radius:50%;background:#28a745;border:2px solid #fff;box-shadow:0 0 0 2px #28a745;"></div>
                        <div style="width:2px;flex:1;background:#ddd;min-height:26px;margin:4px 0;"></div>
                        <div style="width:12px;height:12px;border-radius:50%;background:#dc3545;border:2px solid #fff;box-shadow:0 0 0 2px #dc3545;"></div>
                    </div>
                    <div style="flex:1;">
                        <div style="padding:6px 10px;background:#f8fff8;border-radius:8px;margin-bottom:6px;border-left:3px solid #28a745;">
                            <strong class="small" id="det-depart">—</strong><br>
                            <small class="text-muted" id="det-depart-contact"></small>
                        </div>
                        <div style="padding:6px 10px;background:#fff8f8;border-radius:8px;border-left:3px solid #dc3545;">
                            <strong class="small" id="det-arrivee">—</strong><br>
                            <small class="text-muted" id="det-arrivee-contact"></small>
                        </div>
                    </div>
                </div>

                {{-- Détails --}}
                <table class="table table-borderless det-table mb-2">
                    <tr><td>Véhicule</td><td id="det-vehicle">—</td></tr>
                    <tr><td>Distance</td><td id="det-distance">—</td></tr>
                    <tr><td>Durée</td><td id="det-duree" class="fw-bold text-primary">—</td></tr>
                    <tr id="det-notes-row" style="display:none;"><td>Notes</td><td id="det-notes">—</td></tr>
                </table>

                {{-- Livreur --}}
                <div id="det-livreur-block" style="display:none;background:#e8f5e9;border-radius:8px;padding:10px;margin-bottom:10px;">
                    <p class="mb-1 small text-muted">🏍️ LIVREUR</p>
                    <p class="mb-0 fw-bold small" id="det-livreur">—</p>
                    <p class="mb-0 small" id="det-livreur-phone">—</p>
                </div>

                {{-- Timeline --}}
                <div class="det-tl">
                    <div class="det-tl-item" id="dt-assigned"><span class="det-tl-dot"></span><span class="det-tl-lbl"><strong>Assigné</strong> <em id="dt-assigned-t"></em></span></div>
                    <div class="det-tl-item" id="dt-accepted"><span class="det-tl-dot"></span><span class="det-tl-lbl"><strong>Accepté</strong> <em id="dt-accepted-t"></em></span></div>
                    <div class="det-tl-item" id="dt-picked"><span class="det-tl-dot"></span><span class="det-tl-lbl"><strong>Colis récupéré</strong> <em id="dt-picked-t"></em></span></div>
                    <div class="det-tl-item" id="dt-delivered"><span class="det-tl-dot"></span><span class="det-tl-lbl"><strong>Livré</strong> <em id="dt-delivered-t"></em></span></div>
                </div>
            </div>

            {{-- Colonne droite : carte --}}
            <div class="col-md-7" style="display:flex;flex-direction:column;">
                <div class="det-route-banner" id="det-route-banner" style="display:none;">
                    <div class="det-rstat"><span class="rv" id="det-rb-dist">—</span><span class="rl">📏 Distance réelle</span></div>
                    <div class="det-sep"></div>
                    <div class="det-rstat"><span class="rv" id="det-rb-dur">—</span><span class="rl">⏱️ Durée estimée</span></div>
                    <div class="det-sep"></div>
                    <div class="det-rstat"><span class="rv" id="det-rb-prix">—</span><span class="rl">💰 Total</span></div>
                </div>
                <div id="route-loading" style="padding:10px;"><span class="spin"></span> Calcul du chemin le plus court...</div>
                <div id="map-detail" style="flex:1;"></div>
                <div style="padding:8px 12px;background:#f8f9fa;font-size:11px;color:#999;border-top:1px solid #eee;">
                    🗺️ Itinéraire OSRM — chemin le plus court
                </div>
            </div>
        </div>
    </div>
</div>


{{-- ═══════════════════════════════════════════
     MODAL CRÉATION
═══════════════════════════════════════════ --}}
<div id="modal-livraison">
    <div style="background:white;max-width:780px;margin:30px auto 60px;border-radius:16px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.3);">
        <div style="background:#114912;color:white;padding:18px 22px;display:flex;justify-content:space-between;align-items:center;">
            <h5 style="margin:0;font-family:'Ubuntu';font-size:17px;">📦 Nouvelle livraison</h5>
            <button onclick="closeCreate()" style="background:none;border:none;color:white;font-size:26px;cursor:pointer;line-height:1;">×</button>
        </div>
        <div style="padding:22px;">
            <div id="modal-alert" class="alert" style="display:none;"></div>

            <div style="background:#f0f7f0;border:1px solid #c3e6cb;border-radius:8px;padding:10px 14px;margin-bottom:12px;font-size:13px;">
                <strong>Comment ça marche :</strong>
                <span class="point-marker ms-2" style="background:#28a745;"></span><strong>1er clic</strong> = Départ &nbsp;|&nbsp;
                <span class="point-marker" style="background:#dc3545;"></span><strong>2ème clic</strong> = Arrivée &nbsp;|&nbsp;
                🗺️ Le chemin le plus court sera tracé automatiquement
            </div>

            <div id="map-modal"></div>

            <div id="route-loading"><span class="spin"></span> Calcul du chemin le plus court...</div>

       {{-- Remplacer le div route-info-banner --}}
<div id="route-info-banner">
    <div class="d-flex justify-content-around">
        <div class="rs"><span class="rv" id="route-distance">—</span><span class="rl">📏 Distance réelle</span></div>
        <div class="rs" style="border-left:1px solid rgba(255,255,255,.3);padding:0 20px;">
            <span class="rv" id="route-duration">—</span><span class="rl">⏱️ Durée estimée</span>
        </div>
        {{-- ❌ Supprimer le bloc prix ici --}}
    </div>
</div>

            {{-- Recherche lieux --}}
            <div class="row mb-3">
                <div class="col-6">
                    <label class="form-label"><strong>🟢 Départ</strong></label>
                    <div style="position:relative;">
                        <input type="text" id="depart-search" class="form-control" placeholder="Rechercher...">
                        <div id="suggestions-depart-box"></div>
                    </div>
                    <small id="depart-info" class="text-muted d-block mt-1">Non défini</small>
                    <input type="hidden" id="depart_lat"><input type="hidden" id="depart_lng">
                    <input type="hidden" id="depart_ville"><input type="hidden" id="depart_quartier">
                </div>
                <div class="col-6">
                    <label class="form-label"><strong>🔴 Arrivée</strong></label>
                    <div style="position:relative;">
                        <input type="text" id="arrivee-search" class="form-control" placeholder="Rechercher...">
                        <div id="suggestions-arrivee-box"></div>
                    </div>
                    <small id="arrivee-info" class="text-muted d-block mt-1">Non défini</small>
                    <input type="hidden" id="arrivee_lat"><input type="hidden" id="arrivee_lng">
                    <input type="hidden" id="arrivee_ville"><input type="hidden" id="arrivee_quartier">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-6">
                    <label class="form-label">📞 Contact départ</label>
                    <input type="text" id="depart_contact" class="form-control" placeholder="+229 97 00 00 00">
                </div>
                <div class="col-6">
                    <label class="form-label">📞 Contact arrivée</label>
                    <input type="text" id="arrivee_contact" class="form-control" placeholder="+229 97 00 00 00">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label"><strong>Type de véhicule</strong></label>
                <div class="d-flex gap-2">
                    @foreach(['moto'=>['🏍️','Moto'],'tricycle'=>['🛺','Tricycle'],'fourgonnette'=>['🚐','Fourgonnette']] as $vt=>$vl)
                    <div class="vehicle-option" data-type="{{ $vt }}" onclick="selectVehicle('{{ $vt }}')">
                        <div class="emoji">{{ $vl[0] }}</div>
                        <div class="vl">{{ $vl[1] }}</div>
                    </div>
                    @endforeach
                </div>
                <input type="hidden" id="vehicle_type">
            </div>

            <div id="prix-summary" class="alert alert-info" style="display:none;border-radius:10px;">
                <div class="row text-center">
                    <div class="col-4"><small class="text-muted d-block">📏 Distance</small><strong id="distance-affiche">—</strong></div>
                    <div class="col-4"><small class="text-muted d-block">⏱️ Durée</small><strong id="duree-affiche">—</strong></div>
                    <div class="col-4"><small class="text-muted d-block">💰 Frais fixes</small><strong id="frais-fixes-affiche">—</strong></div>
                </div>

            </div>

            <div class="mb-4">
                <label class="form-label">📝 Notes pour le livreur</label>
                <textarea id="notes" class="form-control" rows="2" placeholder="Fragile, sonner au portail..."></textarea>
            </div>

            <input type="hidden" id="distance_km">
            <input type="hidden" id="duree_minutes">

            <div class="d-flex gap-2 justify-content-end">
                <button onclick="closeCreate()" class="btn btn-outline-secondary" style="border-radius:25px;">Annuler</button>
                <button onclick="submitLivraison()" id="btn-submit" class="btn text-white"
                        style="border-radius:25px;background:#114912;padding:10px 28px;">
                    <i class="fa fa-paper-plane"></i> Confirmer la livraison
                </button>
            </div>
        </div>
    </div>
</div>


{{-- ═══════════════════════════════════════════
     JAVASCRIPT
═══════════════════════════════════════════ --}}
<script>
// ════════════════════════════════════════
// VARIABLES GLOBALES
// ════════════════════════════════════════
let mapCreate    = null;
let mapDetail    = null;
let departMarker = null, arriveeMarker = null;
let routeLayersCreate = [];
let routeLayersDetail = [];
let clickStep    = 0;
let vehicleType  = '';
let routeData    = { distance: 0, duration: 0 };
let tarifs = {};

const OSRM = 'https://router.project-osrm.org/route/v1';

// ════════════════════════════════════════
// HELPER : icône pin
// ════════════════════════════════════════
function pinIcon(color, emoji) {
    return L.divIcon({
        html: `<div style="background:${color};color:white;width:32px;height:32px;
            border-radius:50% 50% 50% 0;transform:rotate(-45deg);
            border:3px solid white;box-shadow:0 3px 10px rgba(0,0,0,.35);
            display:flex;align-items:center;justify-content:center;">
            <span style="transform:rotate(45deg);font-size:14px;">${emoji}</span></div>`,
        className:'', iconAnchor:[16,32]
    });
}

// ════════════════════════════════════════
// HELPER : tracer chemin le plus court
// ════════════════════════════════════════
async function tracerChemin(map, layers, dLat, dLng, aLat, aLng, vtRaw, callbacks) {
    // Nettoyer ancien tracé
    layers.forEach(l => map.removeLayer(l));
    layers.length = 0;

    const profile = ['velo','bicycle'].includes(vtRaw) ? 'cycling'
                  : vtRaw === 'pieton' ? 'foot' : 'driving';

    // alternatives=false → chemin le plus court uniquement
    const url = `${OSRM}/${profile}/${dLng},${dLat};${aLng},${aLat}`
              + `?overview=full&geometries=geojson&alternatives=false&continue_straight=false&steps=false`;

    try {
        const r    = await fetch(url);
        if (!r.ok) throw new Error('HTTP '+r.status);
        const data = await r.json();
        if (data.code !== 'Ok' || !data.routes?.length) throw new Error('Pas de route');

        const route  = data.routes[0]; // [0] = chemin le plus court
        const distKm = (route.distance / 1000).toFixed(2);
        const durMin = Math.ceil(route.duration / 60);
        const coords = route.geometry.coordinates.map(c => [c[1], c[0]]);

        // 3 couches : ombre + contour blanc + chemin vert
        const shadow = L.polyline(coords,{color:'#000',weight:9,opacity:.07,lineJoin:'round'}).addTo(map);
        shadow.bringToBack();
        const outline = L.polyline(coords,{color:'#fff',weight:7,opacity:.7,lineJoin:'round'}).addTo(map);
        const path    = L.polyline(coords,{color:'#114912',weight:5,opacity:.9,lineJoin:'round',lineCap:'round'}).addTo(map);

        layers.push(shadow, outline, path);
        map.fitBounds(path.getBounds(), {padding:[40,40]});

        if (callbacks?.onSuccess) callbacks.onSuccess(distKm, durMin, coords);
    } catch (err) {
        console.warn('OSRM:', err.message);
        // Fallback ligne droite
        const line = L.polyline([[dLat,dLng],[aLat,aLng]],{
            color:'#6c757d',weight:4,dashArray:'10,6',opacity:.7
        }).addTo(map);
        layers.push(line);
        map.fitBounds([[dLat,dLng],[aLat,aLng]],{padding:[40,40]});
        if (callbacks?.onError) callbacks.onError(err);
    }
}

function formaterDuree(min) {
    if (min < 60) return min + ' min';
    return `${Math.floor(min/60)}h ${min%60}min`;
}

function haversine(lat1,lng1,lat2,lng2) {
    const R=6371,dLat=(lat2-lat1)*Math.PI/180,dLng=(lng2-lng1)*Math.PI/180;
    const a=Math.sin(dLat/2)**2+Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLng/2)**2;
    return R*2*Math.atan2(Math.sqrt(a),Math.sqrt(1-a));
}


// ════════════════════════════════════════
// MODAL DÉTAIL
// ════════════════════════════════════════
function openDetail(liv) {
    const md = document.getElementById('modal-detail');
    md.style.display = 'block';
    document.body.style.overflow = 'hidden';

    // Remplir les infos
    document.getElementById('det-reference').textContent  = liv.reference;
    const sb = document.getElementById('det-status-badge');
    sb.textContent  = liv.status_label;
    sb.className    = 'status-badge status-'+liv.status;

    document.getElementById('det-client').textContent  = liv.client;
    document.getElementById('det-phone').textContent   = liv.phone;
    document.getElementById('det-created').textContent = '📅 ' + liv.created_at;

    document.getElementById('det-depart').textContent  = liv.depart_quartier + ', ' + liv.depart_ville;
    document.getElementById('det-depart-contact').textContent  = liv.depart_contact ? '📞 '+liv.depart_contact : '';
    document.getElementById('det-arrivee').textContent = liv.arrivee_quartier + ', ' + liv.arrivee_ville;
    document.getElementById('det-arrivee-contact').textContent = liv.arrivee_contact ? '📞 '+liv.arrivee_contact : '';

    document.getElementById('det-vehicle').textContent  = liv.vehicle_type;
    document.getElementById('det-distance').textContent = liv.distance_km + ' km';
    document.getElementById('det-total').textContent    = liv.montant_total;
    document.getElementById('det-rb-prix').textContent  = liv.montant_total;

    if (liv.notes) {
        document.getElementById('det-notes').textContent = liv.notes;
        document.getElementById('det-notes-row').style.display = '';
    } else {
        document.getElementById('det-notes-row').style.display = 'none';
    }

    // Livreur
    if (liv.livreur) {
        document.getElementById('det-livreur').textContent       = liv.livreur;
        document.getElementById('det-livreur-phone').textContent = liv.livreur_phone || '';
        document.getElementById('det-livreur-block').style.display = 'block';
    } else {
        document.getElementById('det-livreur-block').style.display = 'none';
    }

    // Timeline
    [
        ['assigned',  'dt-assigned',  'dt-assigned-t'],
        ['accepted',  'dt-accepted',  'dt-accepted-t'],
        ['picked_up', 'dt-picked',    'dt-picked-t'],
        ['delivered', 'dt-delivered', 'dt-delivered-t'],
    ].forEach(([key, rowId, timeId]) => {
        const row  = document.getElementById(rowId);
        const time = document.getElementById(timeId);
        const val  = liv[key+'_at'];
        if (val) { row.classList.add('done'); time.textContent = '— ' + val; }
        else     { row.classList.remove('done'); time.textContent = ''; }
    });

    // Réinitialiser la carte
    document.getElementById('det-route-banner').style.display = 'none';
    document.getElementById('det-duree').textContent = '—';
    document.getElementById('route-loading').style.display = 'block';

    setTimeout(() => {
        if (mapDetail) {
            mapDetail.remove();
            mapDetail = null;
        }
        routeLayersDetail = [];

        mapDetail = L.map('map-detail').setView(
            [(liv.depart_lat + liv.arrivee_lat)/2, (liv.depart_lng + liv.arrivee_lng)/2], 13
        );
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
            attribution:'© OpenStreetMap',maxZoom:19
        }).addTo(mapDetail);

        const mkD = L.marker([liv.depart_lat, liv.depart_lng], {icon: pinIcon('#28a745','📦')})
            .addTo(mapDetail)
            .bindPopup(`<b>📦 Départ</b><br>${liv.depart_quartier}, ${liv.depart_ville}`);
        const mkA = L.marker([liv.arrivee_lat, liv.arrivee_lng], {icon: pinIcon('#dc3545','🏁')})
            .addTo(mapDetail)
            .bindPopup(`<b>🏁 Arrivée</b><br>${liv.arrivee_quartier}, ${liv.arrivee_ville}`);

        mapDetail.fitBounds([[liv.depart_lat,liv.depart_lng],[liv.arrivee_lat,liv.arrivee_lng]],{padding:[30,30]});

        tracerChemin(
            mapDetail, routeLayersDetail,
            liv.depart_lat, liv.depart_lng,
            liv.arrivee_lat, liv.arrivee_lng,
            liv.vehicle_type_raw,
            {
                onSuccess: (distKm, durMin) => {
                    mkD.addTo(mapDetail); mkA.addTo(mapDetail);
                    const dur = formaterDuree(durMin);
                    document.getElementById('det-rb-dist').textContent    = distKm + ' km';
                    document.getElementById('det-rb-dur').textContent     = dur;
                    document.getElementById('det-route-banner').style.display = 'flex';
                    document.getElementById('det-duree').textContent      = '⏱ ' + dur;
                    document.getElementById('route-loading').style.display = 'none';
                },
                onError: () => {
                    document.getElementById('det-duree').textContent = '⚠️ Tracé approximatif';
                    document.getElementById('route-loading').style.display = 'none';
                }
            }
        );
    }, 150);
}

function closeDetail() {
    document.getElementById('modal-detail').style.display = 'none';
    document.body.style.overflow = '';
    if (mapDetail) { mapDetail.remove(); mapDetail = null; }
    routeLayersDetail = [];
}


// ════════════════════════════════════════
// MODAL CRÉATION
// ════════════════════════════════════════
function openCreate() {
    document.getElementById('modal-livraison').style.display = 'block';
    document.body.style.overflow = 'hidden';
    setTimeout(initMapCreate, 120);
    chargerTarifs();
}

function closeCreate() {
    document.getElementById('modal-livraison').style.display = 'none';
    document.body.style.overflow = '';
}

function initMapCreate() {
    if (mapCreate) { mapCreate.invalidateSize(); return; }
    mapCreate = L.map('map-modal').setView([6.3654, 2.4183], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
        attribution:'© OpenStreetMap'
    }).addTo(mapCreate);
    mapCreate.on('click', e => onMapClick(e.latlng.lat, e.latlng.lng));
}

function onMapClick(lat, lng) {
    if (clickStep === 0 || clickStep === 2) {
        placerMarqueurDepart(lat, lng);
        reverseGeocode(lat, lng, 'depart');
        clickStep = 1;
    } else if (clickStep === 1) {
        placerMarqueurArrivee(lat, lng);
        reverseGeocode(lat, lng, 'arrivee');
        clickStep = 2;
        lancerTracage();
    }
}

function placerMarqueurDepart(lat, lng) {
    if (departMarker) mapCreate.removeLayer(departMarker);
    routeLayersCreate.forEach(l => mapCreate.removeLayer(l));
    routeLayersCreate = [];
    cacherBanniere();
    departMarker = L.marker([lat,lng],{icon:pinIcon('#28a745','📦')})
        .addTo(mapCreate).bindPopup('<b>📦 Départ</b>').openPopup();
    document.getElementById('depart_lat').value = lat;
    document.getElementById('depart_lng').value = lng;
}

function placerMarqueurArrivee(lat, lng) {
    if (arriveeMarker) mapCreate.removeLayer(arriveeMarker);
    arriveeMarker = L.marker([lat,lng],{icon:pinIcon('#dc3545','🏁')})
        .addTo(mapCreate).bindPopup('<b>🏁 Arrivée</b>').openPopup();
    document.getElementById('arrivee_lat').value = lat;
    document.getElementById('arrivee_lng').value = lng;
}

async function lancerTracage() {
    const dLat = parseFloat(document.getElementById('depart_lat').value);
    const dLng = parseFloat(document.getElementById('depart_lng').value);
    const aLat = parseFloat(document.getElementById('arrivee_lat').value);
    const aLng = parseFloat(document.getElementById('arrivee_lng').value);
    if (!dLat || !aLat) return;

    document.getElementById('route-loading').style.display = 'block';
    cacherBanniere();

    await tracerChemin(
        mapCreate, routeLayersCreate, dLat, dLng, aLat, aLng,
        vehicleType || 'moto',
        {
            onSuccess: (distKm, durMin) => {
                routeData.distance = parseFloat(distKm);
                routeData.duration = durMin;
                document.getElementById('distance_km').value   = parseFloat(distKm).toFixed(2);
                document.getElementById('duree_minutes').value = durMin;
                if (departMarker) departMarker.addTo(mapCreate);
                if (arriveeMarker) arriveeMarker.addTo(mapCreate);
                afficherBanniere(parseFloat(distKm), durMin);
                document.getElementById('distance-affiche').textContent = parseFloat(distKm).toFixed(1) + ' km';
                document.getElementById('duree-affiche').textContent    = formaterDuree(durMin);
                calculerPrix();
                document.getElementById('route-loading').style.display = 'none';
            },
            onError: () => {
                const dist  = haversine(dLat,dLng,aLat,aLng);
                const duree = Math.ceil(dist/30*60);
                routeData.distance = dist;
                routeData.duration = duree;
                document.getElementById('distance_km').value   = dist.toFixed(2);
                document.getElementById('duree_minutes').value = duree;
                afficherBanniere(dist, duree);
                document.getElementById('distance-affiche').textContent = dist.toFixed(1) + ' km (estimé)';
                document.getElementById('duree-affiche').textContent    = formaterDuree(duree) + ' (estimé)';
                calculerPrix();
                document.getElementById('route-loading').style.display = 'none';
            }
        }
    );
}

function afficherBanniere(distKm, durMin) {
    document.getElementById('route-distance').textContent = distKm.toFixed(1) + ' km';
    document.getElementById('route-duration').textContent = formaterDuree(durMin);

    document.getElementById('route-info-banner').style.display = 'block';
}

function cacherBanniere() {
    document.getElementById('route-info-banner').style.display = 'none';
    document.getElementById('prix-summary').style.display = 'none';
}

function reverseGeocode(lat, lng, point) {
    fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&accept-language=fr`)
        .then(r=>r.json()).then(data=>{
            const addr     = data.address||{};
            const ville    = addr.city||addr.town||addr.village||addr.county||addr.state||'';
            const quartier = addr.suburb||addr.neighbourhood||addr.quarter||addr.road||'';
            document.getElementById(point+'_ville').value    = ville;
            document.getElementById(point+'_quartier').value = quartier;
            document.getElementById(point+'-info').textContent =
                quartier ? `${quartier}, ${ville}` : ville||data.display_name?.substring(0,60)||'';
        }).catch(()=>{});
}

function setupSearch(inputId, point) {
    const input = document.getElementById(inputId);
    const box   = document.getElementById('suggestions-'+point+'-box');
    let timeout;
    input.addEventListener('input', function(){
        clearTimeout(timeout);
        if (input.value.length < 3) { box.innerHTML=''; return; }
        timeout = setTimeout(()=>{
            fetch(`https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(input.value)}&format=json&limit=6&accept-language=fr&countrycodes=bj,tg,gh,ng,ci,sn`)
                .then(r=>r.json()).then(results=>afficherSuggestions(results,point,input,box));
        }, 450);
    });
    document.addEventListener('click', e=>{ if(!input.contains(e.target)) box.innerHTML=''; });
}

function afficherSuggestions(results, point, input, box) {
    box.innerHTML='';
    if(!results.length) return;
    box.style.cssText='position:absolute;width:100%;z-index:10001;background:white;border:1px solid #ddd;border-radius:0 0 8px 8px;box-shadow:0 6px 16px rgba(0,0,0,.15);max-height:200px;overflow-y:auto;';
    results.forEach(r=>{
        const item=document.createElement('div');
        item.style.cssText='padding:8px 12px;cursor:pointer;border-bottom:1px solid #f5f5f5;font-size:12px;';
        item.innerHTML=`<i class="fa fa-map-marker" style="color:#114912;margin-right:6px;"></i>${r.display_name.substring(0,85)}...`;
        item.onmouseenter=()=>item.style.background='#f0f7f0';
        item.onmouseleave=()=>item.style.background='';
        item.onclick=()=>{
            const lat=parseFloat(r.lat), lng=parseFloat(r.lon);
            input.value=r.display_name.substring(0,60);
            box.innerHTML='';
            if(point==='depart'){
                placerMarqueurDepart(lat,lng); reverseGeocode(lat,lng,'depart'); clickStep=1;
                const aLat=parseFloat(document.getElementById('arrivee_lat').value);
                if(aLat) lancerTracage();
            } else {
                placerMarqueurArrivee(lat,lng); reverseGeocode(lat,lng,'arrivee'); clickStep=2;
                const dLat=parseFloat(document.getElementById('depart_lat').value);
                if(dLat) lancerTracage();
            }
            mapCreate.setView([lat,lng],14);
        };
        box.appendChild(item);
    });
}

function selectVehicle(type) {
    vehicleType=type;
    document.getElementById('vehicle_type').value=type;
    document.querySelectorAll('.vehicle-option').forEach(el=>{
        el.classList.toggle('selected', el.dataset.type===type);
    });
    calculerPrix();
    if(routeData.distance>0) afficherBanniere(routeData.distance,routeData.duration);
}

function chargerTarifs() {

}

function calculerPrix() {
}

function submitLivraison() {
    const alert=document.getElementById('modal-alert');
    const btn  =document.getElementById('btn-submit');
    const data={
        depart_lat:       document.getElementById('depart_lat').value,
        depart_lng:       document.getElementById('depart_lng').value,
        depart_ville:     document.getElementById('depart_ville').value,
        depart_quartier:  document.getElementById('depart_quartier').value,
        depart_contact:   document.getElementById('depart_contact').value,
        arrivee_lat:      document.getElementById('arrivee_lat').value,
        arrivee_lng:      document.getElementById('arrivee_lng').value,
        arrivee_ville:    document.getElementById('arrivee_ville').value,
        arrivee_quartier: document.getElementById('arrivee_quartier').value,
        arrivee_contact:  document.getElementById('arrivee_contact').value,
        vehicle_type:     document.getElementById('vehicle_type').value,
        distance_km:      document.getElementById('distance_km').value,
        notes:            document.getElementById('notes').value,
        _token:           '{{ csrf_token() }}',
    };
    if(!data.depart_lat||!data.arrivee_lat) { showAlert('danger','⚠️ Placez les points sur la carte.'); return; }
    if(!data.vehicle_type)                  { showAlert('danger','⚠️ Choisissez un type de véhicule.'); return; }
    if(!data.distance_km||parseFloat(data.distance_km)<0.1) { showAlert('warning','⏳ Calcul en cours...'); return; }
    if(!data.depart_ville) { showAlert('warning','⏳ Géocodage en cours...'); return; }

    btn.disabled=true;
    btn.innerHTML='<span class="spinner-border spinner-border-sm me-2"></span> Envoi...';
    alert.style.display='none';

    fetch('{{ route("client.livraisons.store") }}',{
        method:'POST',
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
        body:JSON.stringify(data)
    }).then(r=>r.json()).then(result=>{
        if(result.success){
            showAlert('success','✅ '+result.message);
            setTimeout(()=>window.location.reload(),2000);
        } else {
            showAlert('danger',result.message||'Erreur.');
            btn.disabled=false;
            btn.innerHTML='<i class="fa fa-paper-plane"></i> Confirmer la livraison';
        }
    }).catch(()=>{
        showAlert('danger','❌ Erreur réseau.');
        btn.disabled=false;
        btn.innerHTML='<i class="fa fa-paper-plane"></i> Confirmer la livraison';
    });
}

function showAlert(type,msg) {
    const el=document.getElementById('modal-alert');
    el.className='alert alert-'+type;
    el.textContent=msg;
    el.style.display='block';
    el.scrollIntoView({behavior:'smooth',block:'nearest'});
}

function filterLivraisons(btn) {
    document.querySelectorAll('.filter-btn').forEach(b=>b.classList.remove('active','btn-primary','btn-outline-secondary'));
    btn.classList.add('active','btn-primary');
    btn.classList.remove('btn-outline-secondary');
    const f=btn.dataset.filter;
    document.querySelectorAll('.liv-card').forEach(c=>{
        c.style.display=(f==='all'||c.dataset.status===f)?'':'none';
    });
}

document.addEventListener('DOMContentLoaded', function(){
    setupSearch('depart-search','depart');
    setupSearch('arrivee-search','arrivee');
    document.querySelector('[data-filter="all"]').click();
});
</script>

@endsection
