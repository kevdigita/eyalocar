{{-- resources/views/livreur/livraisons/index.blade.php --}}
@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Mes livraisons'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Mes livraisons'])

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
    :root { --g:#114912; --g2:#1e7f20; }
    .liv-card { border-radius:14px;margin-bottom:18px;box-shadow:0 2px 10px rgba(0,0,0,.08);border:none;transition:transform .2s; }
    .liv-card:hover { transform:translateY(-2px); }
    .action-btn { border-radius:22px;padding:8px 18px;font-weight:600;font-size:13px; }
    .status-pill { padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700; }
    .s-assigned  { background:#fff3cd;color:#856404; }
    .s-accepted  { background:#cfe2ff;color:#084298; }
    .s-picked_up { background:#d1e7dd;color:#0f5132; }
    .s-delivered { background:#d1e7dd;color:#0f5132; }
    .s-cancelled { background:#f8d7da;color:#842029; }

    /* Carte inline */
    .map-inline { height:280px;border-radius:0 0 10px 10px;display:none; }

    /* Suivi GPS */
    .gps-banner { background:linear-gradient(135deg,var(--g),var(--g2));color:white;border-radius:10px;padding:10px 14px;margin-bottom:10px;font-size:13px;display:none; }
    .gps-dot { width:10px;height:10px;background:#4cff78;border-radius:50%;display:inline-block;margin-right:6px;animation:gpspulse 1s infinite; }
    @keyframes gpspulse { 0%,100%{opacity:1;transform:scale(1);} 50%{opacity:.5;transform:scale(1.4);} }

    /* Spinner */
    .spin { display:inline-block;width:14px;height:14px;border:2px solid rgba(255,255,255,.4);border-top-color:white;border-radius:50%;animation:sp .7s linear infinite;vertical-align:middle;margin-right:6px; }
    @keyframes sp { to { transform:rotate(360deg); } }
    </style>

    <div class="container-fluid py-4">

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        {{-- Header livreur --}}
        <div class="card mb-4" style="border-radius:14px;border:none;background:linear-gradient(135deg,var(--g),var(--g2));color:white;">
            <div class="card-body d-flex justify-content-between align-items-center py-3">
                <div>
                    <h5 class="mb-0 text-white fw-bold">Bonjour, {{ Auth::user()->firstname }} 👋</h5>
                    <small style="opacity:.85;">{{ $livreur->vehicle_type_label }}
                        @if($livreur->vehicle_plate) · {{ $livreur->vehicle_plate }}@endif
                    </small>
                </div>
                <div class="text-end">
                    <span style="background:rgba(255,255,255,.2);padding:5px 14px;border-radius:20px;font-size:13px;font-weight:600;">
                        {{ $livreur->is_available ? '✅ Disponible' : '🚚 En livraison' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Filtres --}}
        <div class="d-flex gap-2 mb-4 flex-wrap">
            @foreach(['all'=>'Toutes','assigned'=>'À accepter','accepted'=>'Acceptées','picked_up'=>'En route','delivered'=>'Livrées'] as $k=>$l)
            <button class="btn btn-sm btn-outline-secondary filter-btn" data-filter="{{ $k }}"
                    onclick="filterCards(this)" style="border-radius:20px;">{{ $l }}</button>
            @endforeach
        </div>

        {{-- Liste --}}
        @forelse($livraisons as $liv)
        <div class="card liv-card" data-status="{{ $liv->status }}">
            <div class="card-body pb-2">

                {{-- Header carte --}}
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <code style="font-size:13px;font-weight:700;">{{ $liv->reference }}</code>
                        <small class="text-muted ms-2">{{ $liv->created_at->format('d/m H:i') }}</small>
                    </div>
                    <span class="status-pill s-{{ $liv->status }}">{{ $liv->status_label }}</span>
                </div>

                <div class="row g-2">
                    {{-- Points trajet --}}
                    <div class="col-md-6">
                        <div class="d-flex gap-2">
                            <div style="display:flex;flex-direction:column;align-items:center;padding-top:5px;flex-shrink:0;">
                                <div style="width:12px;height:12px;border-radius:50%;background:#28a745;border:2px solid #fff;box-shadow:0 0 0 2px #28a745;"></div>
                                <div style="width:2px;flex:1;background:#ddd;min-height:20px;margin:3px 0;"></div>
                                <div style="width:12px;height:12px;border-radius:50%;background:#dc3545;border:2px solid #fff;box-shadow:0 0 0 2px #dc3545;"></div>
                            </div>
                            <div style="flex:1;">
                                <div style="background:#f8fff8;border-radius:7px;padding:5px 9px;margin-bottom:5px;border-left:3px solid #28a745;font-size:13px;">
                                    <strong>{{ $liv->depart_quartier }}</strong>, {{ $liv->depart_ville }}
                                    @if($liv->depart_contact)
                                    <br><a href="tel:{{ $liv->depart_contact }}" class="text-success" style="font-size:12px;">📞 {{ $liv->depart_contact }}</a>
                                    @endif
                                </div>
                                <div style="background:#fff8f8;border-radius:7px;padding:5px 9px;border-left:3px solid #dc3545;font-size:13px;">
                                    <strong>{{ $liv->arrivee_quartier }}</strong>, {{ $liv->arrivee_ville }}
                                    @if($liv->arrivee_contact)
                                    <br><a href="tel:{{ $liv->arrivee_contact }}" class="text-danger" style="font-size:12px;">📞 {{ $liv->arrivee_contact }}</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @if($liv->notes)
                        <p class="text-muted mt-2 mb-0" style="font-size:12px;"><i class="fa fa-comment"></i> {{ $liv->notes }}</p>
                        @endif
                    </div>

                    {{-- Infos + montant --}}
                    <div class="col-md-2 text-center">
                        <div style="font-size:13px;color:#666;">{{ $liv->vehicle_type_label }}</div>
                        <div style="font-size:13px;color:#999;">{{ number_format($liv->distance_km,1) }} km</div>
                        <div style="font-size:1.2em;font-weight:800;color:var(--g);">
                            {{ number_format($liv->montant_total,0,',',' ') }}<br><small style="font-size:11px;">XOF</small>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="col-md-4 d-flex flex-column gap-2">

                        @if($liv->status === 'assigned')
                        {{-- ── Accepter ── --}}
                        <form action="{{ route('livreur.livraisons.accepter', $liv) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success action-btn w-100"
                                    onclick="return confirm('Accepter cette livraison ?');">
                                <i class="fa fa-check"></i> Accepter la livraison
                            </button>
                        </form>
                        <button class="btn btn-outline-secondary action-btn"
                                onclick="toggleMap({{ $liv->id }}, {{ $liv->depart_lat }}, {{ $liv->depart_lng }}, {{ $liv->arrivee_lat }}, {{ $liv->arrivee_lng }}, '{{ $liv->vehicle_type }}')">
                            <i class="fa fa-map"></i> Voir le trajet
                        </button>

                        @elseif($liv->status === 'accepted')
                        {{-- ── Colis récupéré ── --}}
                        <form action="{{ route('livreur.livraisons.recuperer', $liv) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-warning action-btn w-100"
                                    onclick="return confirm('Confirmer la récupération du colis ?');">
                                <i class="fa fa-box"></i> Colis récupéré
                            </button>
                        </form>
                        <button class="btn btn-outline-primary action-btn"
                                onclick="toggleMap({{ $liv->id }}, {{ $liv->depart_lat }}, {{ $liv->depart_lng }}, {{ $liv->arrivee_lat }}, {{ $liv->arrivee_lng }}, '{{ $liv->vehicle_type }}')">
                            <i class="fa fa-map"></i> Voir l'itinéraire
                        </button>

                        @elseif($liv->status === 'picked_up')
                        {{-- ── En livraison : GPS + Livrer ── --}}

                        {{-- Bannière GPS --}}
                        <div class="gps-banner" id="gps-banner-{{ $liv->id }}">
                            <div class="d-flex justify-content-between align-items-center">
                                <span><span class="gps-dot"></span>Suivi GPS actif</span>
                                <span id="gps-time-{{ $liv->id }}" style="font-size:11px;opacity:.85;"></span>
                            </div>
                            <div id="gps-coords-{{ $liv->id }}" style="font-size:10px;opacity:.7;margin-top:4px;"></div>
                        </div>

                        <div class="d-flex gap-2">
                            <button id="btn-start-{{ $liv->id }}" class="btn action-btn flex-grow-1"
                                    style="background:var(--g);color:white;border:none;"
                                    onclick="startGPS({{ $liv->id }})">
                                <i class="fa fa-satellite-dish"></i> Démarrer GPS
                            </button>
                            <button id="btn-stop-{{ $liv->id }}" class="btn btn-secondary action-btn" style="display:none;"
                                    onclick="stopGPS({{ $liv->id }})">
                                <i class="fa fa-stop"></i>
                            </button>
                        </div>

                        <button class="btn btn-outline-primary action-btn"
                                onclick="toggleMap({{ $liv->id }}, {{ $liv->depart_lat }}, {{ $liv->depart_lng }}, {{ $liv->arrivee_lat }}, {{ $liv->arrivee_lng }}, '{{ $liv->vehicle_type }}')">
                            <i class="fa fa-map"></i> Carte
                        </button>

                        <form action="{{ route('livreur.livraisons.livrer', $liv) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success action-btn w-100"
                                    onclick="return confirm('Confirmer la livraison ? Action irréversible.');">
                                ✅ Livraison effectuée !
                            </button>
                        </form>

                        @elseif($liv->status === 'delivered')
                        <span class="status-pill s-delivered" style="font-size:13px;padding:8px 14px;">
                            ✅ Livré {{ $liv->delivered_at?->format('d/m à H:i') }}
                        </span>
                        @endif

                    </div>
                </div>
            </div>

            {{-- Mini carte inline (chemin le plus court) --}}
            <div id="map-wrap-{{ $liv->id }}" style="display:none;">
                <div id="map-inline-{{ $liv->id }}" class="map-inline" style="display:block;"></div>
            </div>
        </div>
        @empty
        <div class="card" style="border-radius:14px;border:none;">
            <div class="card-body text-center py-5 text-muted">
                <div style="font-size:52px;">🏍️</div>
                <p class="mt-3">Aucune livraison assignée pour l'instant.</p>
            </div>
        </div>
        @endforelse

        @include('layouts.footers.auth.footer')
    </div>

<script>
// ════════════════════════════════════════
// FILTRE
// ════════════════════════════════════════
function filterCards(btn) {
    document.querySelectorAll('.filter-btn').forEach(b => {
        b.classList.remove('active','btn-primary');
        b.classList.add('btn-outline-secondary');
    });
    btn.classList.add('active','btn-primary');
    btn.classList.remove('btn-outline-secondary');
    const f = btn.dataset.filter;
    document.querySelectorAll('.liv-card').forEach(c => {
        c.style.display = (f === 'all' || c.dataset.status === f) ? '' : 'none';
    });
}

// ════════════════════════════════════════
// MINI CARTE INLINE — CHEMIN LE PLUS COURT
// ════════════════════════════════════════
const inlineMaps = {};

function toggleMap(id, dLat, dLng, aLat, aLng, vt) {
    const wrap = document.getElementById('map-wrap-'+id);
    if (wrap.style.display === 'none' || wrap.style.display === '') {
        wrap.style.display = 'block';
        if (!inlineMaps[id]) initInlineMap(id, dLat, dLng, aLat, aLng, vt);
        else inlineMaps[id].invalidateSize();
    } else {
        wrap.style.display = 'none';
    }
}

function initInlineMap(id, dLat, dLng, aLat, aLng, vt) {
    const m = L.map('map-inline-'+id).setView([(dLat+aLat)/2,(dLng+aLng)/2], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
        attribution:'© OpenStreetMap', maxZoom:19
    }).addTo(m);

    const mkD = L.marker([dLat,dLng],{icon:pinIcon('#28a745','📦')}).addTo(m).bindPopup('📦 Départ');
    const mkA = L.marker([aLat,aLng],{icon:pinIcon('#dc3545','🏁')}).addTo(m).bindPopup('🏁 Arrivée');
    m.fitBounds([[dLat,dLng],[aLat,aLng]],{padding:[30,30]});

    const profile = vt==='velo'?'cycling':vt==='pieton'?'foot':'driving';
    fetch(`https://router.project-osrm.org/route/v1/${profile}/${dLng},${dLat};${aLng},${aLat}?overview=full&geometries=geojson&alternatives=false&continue_straight=false`)
        .then(r=>r.json())
        .then(data=>{
            if(data.code!=='Ok'||!data.routes?.length) throw new Error();
            const coords = data.routes[0].geometry.coordinates.map(c=>[c[1],c[0]]);
            L.polyline(coords,{color:'#000',weight:8,opacity:.08}).addTo(m).bringToBack();
            L.polyline(coords,{color:'#fff',weight:6,opacity:.7}).addTo(m);
            L.polyline(coords,{color:'#114912',weight:4,opacity:.9,lineJoin:'round',lineCap:'round'}).addTo(m);
            mkD.addTo(m); mkA.addTo(m);
            m.fitBounds(L.polyline(coords).getBounds(),{padding:[30,30]});
        })
        .catch(()=>{
            L.polyline([[dLat,dLng],[aLat,aLng]],{color:'#6c757d',weight:3,dashArray:'8,6'}).addTo(m);
        });

    inlineMaps[id] = m;
}

function pinIcon(color, emoji) {
    return L.divIcon({
        html:`<div style="background:${color};color:white;width:30px;height:30px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:2px solid white;box-shadow:0 2px 8px rgba(0,0,0,.3);display:flex;align-items:center;justify-content:center;"><span style="transform:rotate(45deg);font-size:13px;">${emoji}</span></div>`,
        className:'', iconAnchor:[15,30]
    });
}

// ════════════════════════════════════════
// GPS TRACKING
// ════════════════════════════════════════
const gpsIntervals = {};
const watchIds     = {};

function startGPS(livraisonId) {
    if (!navigator.geolocation) {
        alert('Géolocalisation non supportée par ce navigateur.');
        return;
    }

    document.getElementById('btn-start-'+livraisonId).style.display = 'none';
    document.getElementById('btn-stop-'+livraisonId).style.display  = '';
    document.getElementById('gps-banner-'+livraisonId).style.display = 'block';

    // Envoyer position immédiatement
    envoyerPosition(livraisonId);

    // APRÈS — à coller à la place
// Intervalle d'envoi serveur : 40s est raisonnable pour ne pas surcharger,
// la position locale reste fluide via watchPosition.
const GPS_SEND_INTERVAL = 40000;
if (!window._gpsLastSent) window._gpsLastSent = {};

watchIds[livraisonId] = navigator.geolocation.watchPosition(
    pos => {
        const {latitude: lat, longitude: lng, accuracy} = pos.coords;
        const now = Date.now();

        // Affichage local immédiat (sans appel serveur à chaque mouvement)
        document.getElementById('gps-coords-'+livraisonId).textContent =
            `${lat.toFixed(5)}, ${lng.toFixed(5)} (±${Math.round(accuracy)}m)`;

        // Envoi au serveur seulement si l'intervalle de 30s est écoulé
        if (!window._gpsLastSent[livraisonId] ||
            (now - window._gpsLastSent[livraisonId]) >= GPS_SEND_INTERVAL) {
            envoyerPosition(livraisonId, lat, lng);
            window._gpsLastSent[livraisonId] = now;
            document.getElementById('gps-time-'+livraisonId).textContent =
                '✅ Envoyé à ' + new Date().toLocaleTimeString('fr-FR');
        }
    },
    err => {
        document.getElementById('gps-time-'+livraisonId).textContent = '⚠️ ' + err.message;
    },
    // maximumAge à 20s : on accepte une position vieille de 20s max côté navigateur
    { enableHighAccuracy: true, timeout: 20000, maximumAge: 20000 }
);

// Fallback polling toutes les 30s si watchPosition ne se déclenche jamais
gpsIntervals[livraisonId] = setInterval(() => envoyerPosition(livraisonId), 30000);
}

// APRÈS

// Cache partagé de la dernière position connue, par livraison
// On ne refait un getCurrentPosition que si le cache est vide
// ou vieux de plus de 60s (le watchPosition alimente ce cache en continu).
if (!window._gpsCache) window._gpsCache = {};

function envoyerPosition(livraisonId, lat, lng) {

    function send(latitude, longitude) {
        fetch(`/api/livraisons/${livraisonId}/position`, {
            method:  'POST',
            headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN':'{{ csrf_token() }}' },
            body:    JSON.stringify({ latitude, longitude })
        }).catch(()=>{});
    }

    if (lat !== undefined && lng !== undefined) {
        // Position fraîche fournie par watchPosition → on met à jour le cache
        window._gpsCache[livraisonId] = { lat, lng, ts: Date.now() };
        send(lat, lng);
        return;
    }

    // Pas de position fournie (appel depuis le fallback setInterval)
    const cached = window._gpsCache[livraisonId];
    const MAX_CACHE_AGE = 60000; // 60s : si le cache est récent, on l'utilise directement

    if (cached && (Date.now() - cached.ts) < MAX_CACHE_AGE) {
        // Cache frais → envoi sans toucher au GPS hardware
        send(cached.lat, cached.lng);
        return;
    }

    // Cache absent ou trop vieux → on demande une position fraîche au GPS
    // (cas rare : watchPosition inactif ou navigateur en veille)
    navigator.geolocation.getCurrentPosition(
        p => {
            const { latitude, longitude } = p.coords;
            window._gpsCache[livraisonId] = { lat: latitude, lng: longitude, ts: Date.now() };
            send(latitude, longitude);
        },
        () => {}, // échec silencieux, on réessaiera au prochain intervalle
        { enableHighAccuracy: false, timeout: 10000, maximumAge: 30000 }
        //  ↑ enableHighAccuracy:false = moins de conso batterie pour ce fallback
        //  ↑ maximumAge:30000 = le navigateur peut donner une position vieille de 30s
    );
}

function stopGPS(livraisonId) {
    if (watchIds[livraisonId])     navigator.geolocation.clearWatch(watchIds[livraisonId]);
    if (gpsIntervals[livraisonId]) clearInterval(gpsIntervals[livraisonId]);
    delete watchIds[livraisonId];
    delete gpsIntervals[livraisonId];

    document.getElementById('btn-start-'+livraisonId).style.display = '';
    document.getElementById('btn-stop-'+livraisonId).style.display  = 'none';
    document.getElementById('gps-banner-'+livraisonId).style.display = 'none';
}

// ════════════════════════════════════════
// INIT
// ════════════════════════════════════════
document.addEventListener('DOMContentLoaded', function () {
    document.querySelector('[data-filter="all"]').click();
});
</script>

@endsection
