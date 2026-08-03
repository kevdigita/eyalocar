{{-- resources/views/client/livraisons/suivi.blade.php --}}
@extends('arsha.app', ['title' => 'Suivi — '.$livraison->reference])

@section('content')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
:root { --g:#114912; --g2:#1e7f20; }
html, body { margin:0;padding:0;height:100%; }
#suivi-layout { display:flex;height:calc(100vh - 70px);padding-top:70px;overflow:hidden; margin-top: 20px; }
#suivi-panel  { width:340px;flex-shrink:0;overflow-y:auto;background:#f8f9fa;border-right:1px solid #e9ecef;display:flex;flex-direction:column; }
#map-suivi    { flex:1;height:100%;position:relative; }
.panel-section { background:white;border-radius:12px;padding:14px 16px;margin:8px 10px;box-shadow:0 1px 6px rgba(0,0,0,.06); }
.panel-header  { background:linear-gradient(135deg,var(--g),var(--g2));color:white;padding:16px;margin-bottom:4px; }
.status-display { border-radius:10px;padding:10px 12px;margin-bottom:4px;font-weight:600;font-size:14px;transition:all .4s; }
.live-badge { display:inline-flex;align-items:center;gap:5px;background:#dc3545;color:white;padding:3px 10px;border-radius:12px;font-size:11px;font-weight:700; }
.live-dot { width:7px;height:7px;background:white;border-radius:50%;animation:blink 1s step-start infinite; }
@keyframes blink { 50%{opacity:0;} }

.sse-status { display:flex;align-items:center;gap:7px;padding:6px 10px;border-radius:8px;font-size:12px;font-weight:600;margin-top:8px;transition:all .3s; }
.sse-connected    { background:#f0faf5;border:1px solid #c3e6cb;color:var(--g); }
.sse-reconnecting { background:#fff3cd;border:1px solid #ffc107;color:#856404; }
.sse-dot { width:9px;height:9px;border-radius:50%;background:#28a745;flex-shrink:0;animation:gpspulse .9s infinite; }
.sse-dot.yellow { background:#ffc107; }
@keyframes gpspulse { 0%,100%{opacity:1;transform:scale(1);} 50%{opacity:.4;transform:scale(1.5);} }

.tl-suivi { padding-left:0; }
.tl-row { display:flex;align-items:flex-start;gap:10px;padding:7px 0;position:relative; }
.tl-row:not(:last-child)::after { content:'';position:absolute;left:7px;top:24px;width:2px;height:calc(100% - 4px);background:#e0e0e0; }
.tl-row.done::after { background:#28a745; }
.tl-icon { width:16px;height:16px;border-radius:50%;border:2px solid #fff;box-shadow:0 0 0 2px #ccc;flex-shrink:0;margin-top:2px;z-index:1;background:#ccc;transition:all .4s; }
.tl-row.done .tl-icon   { background:#28a745;box-shadow:0 0 0 2px #28a745; }
.tl-row.active .tl-icon { background:var(--g);box-shadow:0 0 0 2px var(--g);animation:iconpulse 1.5s infinite; }
@keyframes iconpulse { 0%,100%{box-shadow:0 0 0 2px var(--g);} 50%{box-shadow:0 0 0 6px rgba(17,73,18,.25);} }
.tl-label { font-size:13px;font-weight:600;color:#333; }
.tl-time  { font-size:11px;color:#999; }
.tl-row.done .tl-label   { color:#28a745; }
.tl-row.active .tl-label { color:var(--g); }

.livreur-avatar { width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,var(--g),var(--g2));color:white;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0; }
.map-overlay { position:absolute;top:12px;right:12px;z-index:1000;background:white;border-radius:12px;padding:10px 14px;box-shadow:0 4px 16px rgba(0,0,0,.15);min-width:160px;display:none; }
.map-overlay .ov-title { font-size:11px;color:#999;text-transform:uppercase;letter-spacing:.5px; }
.map-overlay .ov-val   { font-size:18px;font-weight:700;color:var(--g); }
@media (max-width:768px) {
    #suivi-layout { flex-direction:column;height:auto; }
    #suivi-panel  { width:100%;height:auto;overflow:visible;border-right:none; }
    #map-suivi    { height:55vh; }
}
</style>

<div id="suivi-layout">
    <div id="suivi-panel">
        <div class="panel-header">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <a href="{{ route('client.livraisons.index') }}" style="color:rgba(255,255,255,.7);font-size:12px;text-decoration:none;">← Mes livraisons</a>
                    <h6 class="mb-0 mt-1 fw-bold">{{ $livraison->reference }}</h6>
                </div>
                @if(in_array($livraison->status, ['accepted','picked_up']))
                <span class="live-badge"><span class="live-dot"></span> LIVE</span>
                @endif
            </div>
        </div>

        <div class="panel-section">
            <div class="status-display" id="status-display" style="background:{{ match($livraison->status) {'accepted'=>'#cfe2ff','picked_up'=>'#d1e7dd','delivered'=>'#d1e7dd','cancelled'=>'#f8d7da',default=>'#fff3cd'} }};">
                <span id="status-emoji">{{ match($livraison->status) {'pending'=>'⏳','assigned'=>'📋','accepted'=>'🚴','picked_up'=>'📦','delivered'=>'✅','cancelled'=>'❌',default=>''} }}</span>
                <span id="status-label" class="ms-1">{{ $livraison->status_label }}</span>
            </div>
            <div class="sse-status sse-reconnecting" id="sse-status">
                <div class="sse-dot yellow" id="sse-dot"></div>
                <span id="sse-label">Connexion en cours...</span>
            </div>
        </div>

        <div class="panel-section">
            <p class="text-muted mb-2" style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;">Suivi</p>
            <div class="tl-suivi">
                @php
                $steps = [['pending','📝 Commande créée',$livraison->created_at],['assigned','👤 Livreur assigné',$livraison->assigned_at],['accepted','🚴 Livreur en route',$livraison->accepted_at],['picked_up','📦 Colis récupéré',$livraison->picked_up_at],['delivered','🏁 Livraison effectuée',$livraison->delivered_at]];
                $order = ['pending','assigned','accepted','picked_up','delivered'];
                $ci = array_search($livraison->status, $order) ?: 0;
                @endphp
                @foreach($steps as $i => [$key,$lbl,$dt])
                @php $isDone=($i<=$ci&&$dt!==null);$isActive=($i===$ci&&!in_array($livraison->status,['delivered','cancelled'])); @endphp
                <div class="tl-row {{ $isDone?'done':'' }} {{ $isActive?'active':'' }}" id="tl-{{ $key }}">
                    <div class="tl-icon"></div>
                    <div>
                        <div class="tl-label">{{ $lbl }}</div>
                        <div class="tl-time" id="tl-time-{{ $key }}">{{ $dt?$dt->format('H:i'):'En attente...' }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        @if($livraison->livreur)
        <div class="panel-section">
            <p class="text-muted mb-2" style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;">Votre livreur</p>
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="livreur-avatar">🏍️</div>
                <div>
                    <div class="fw-bold" style="font-size:14px;">{{ $livraison->livreur->user->firstname }} {{ $livraison->livreur->user->lastname }}</div>
                    <div style="font-size:12px;color:#666;">{{ $livraison->livreur->vehicle_type_label }}@if($livraison->livreur->vehicle_plate) · {{ $livraison->livreur->vehicle_plate }}@endif</div>
                </div>
            </div>
            <a href="tel:{{ $livraison->livreur->phone_number }}" class="btn w-100 text-white" style="border-radius:22px;background:var(--g);font-size:13px;">
                <i class="fa fa-phone"></i> Appeler le livreur
            </a>
        </div>
        @endif

        <div class="panel-section">
            <p class="text-muted mb-2" style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;">Détails</p>
            <div style="font-size:13px;">
                <div class="d-flex gap-2 mb-2"><span style="width:12px;height:12px;border-radius:50%;background:#28a745;box-shadow:0 0 0 2px #28a745;flex-shrink:0;margin-top:3px;"></span><span>{{ $livraison->depart_quartier }}, {{ $livraison->depart_ville }}</span></div>
                <div class="d-flex gap-2 mb-3"><span style="width:12px;height:12px;border-radius:50%;background:#dc3545;box-shadow:0 0 0 2px #dc3545;flex-shrink:0;margin-top:3px;"></span><span>{{ $livraison->arrivee_quartier }}, {{ $livraison->arrivee_ville }}</span></div>
                <div class="d-flex justify-content-between text-muted mb-1"><span>Distance</span><span>{{ number_format($livraison->distance_km,1) }} km</span></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Total</span><strong style="color:var(--g);">{{ number_format($livraison->montant_total,0,',',' ') }} XOF</strong></div>
            </div>
        </div>
        <div class="text-center p-3"><small class="text-muted" id="last-update"></small></div>
    </div>

    <div style="position:relative;flex:1;">
        <div id="map-suivi"></div>
        <div class="map-overlay" id="map-overlay">
            <div class="ov-title">Distance restante</div><div class="ov-val" id="ov-dist">—</div>
            <div style="margin-top:6px;" class="ov-title">Durée estimée</div><div class="ov-val" id="ov-dur">—</div>
        </div>
        <div id="delivered-overlay" style="display:none;position:absolute;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,.5);z-index:1000;align-items:center;justify-content:center;">
            <div style="background:white;border-radius:20px;padding:32px;text-align:center;max-width:300px;">
                <div style="font-size:60px;">🎉</div>
                <h4 style="color:var(--g);margin-top:12px;">Livraison effectuée !</h4>
                <p class="text-muted">Votre colis a bien été livré.</p>
                <a href="{{ route('client.livraisons.index') }}" class="btn text-white mt-2" style="border-radius:22px;background:var(--g);">Voir mes livraisons</a>
            </div>
        </div>
    </div>
</div>

<script>
const D_LAT  = {{ $livraison->depart_lat }};
const D_LNG  = {{ $livraison->depart_lng }};
const A_LAT  = {{ $livraison->arrivee_lat }};
const A_LNG  = {{ $livraison->arrivee_lng }};
const STATUS = '{{ $livraison->status }}';
const SSE_URL = '{{ route("sse.livraison", $livraison) }}';
const OSRM    = 'https://router.project-osrm.org/route/v1/driving';

// ── Carte ─────────────────────────────────────────────────
const map = L.map('map-suivi').setView([(D_LAT+A_LAT)/2,(D_LNG+A_LNG)/2],13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap',maxZoom:19}).addTo(map);

function pinIcon(color,emoji){return L.divIcon({html:`<div style="background:${color};color:white;width:30px;height:30px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:2px solid white;box-shadow:0 2px 8px rgba(0,0,0,.3);display:flex;align-items:center;justify-content:center;"><span style="transform:rotate(45deg);font-size:13px;">${emoji}</span></div>`,className:'',iconAnchor:[15,30]});}
const livreurIcon=L.divIcon({html:`<div style="font-size:26px;filter:drop-shadow(0 3px 6px rgba(0,0,0,.4));animation:bounce .8s ease infinite alternate;">🛵</div>`,className:'',iconAnchor:[13,13]});

const mkD=L.marker([D_LAT,D_LNG],{icon:pinIcon('#28a745','📦')}).addTo(map).bindPopup('📦 Départ');
const mkA=L.marker([A_LAT,A_LNG],{icon:pinIcon('#dc3545','🏁')}).addTo(map).bindPopup('🏁 Arrivée');
map.fitBounds([[D_LAT,D_LNG],[A_LAT,A_LNG]],{padding:[40,40]});

// Tracé grisé initial
fetch(`${OSRM}/${D_LNG},${D_LAT};${A_LNG},${A_LAT}?overview=full&geometries=geojson&alternatives=false`)
    .then(r=>r.json()).then(d=>{if(d.code!=='Ok'||!d.routes?.length)return;const c=d.routes[0].geometry.coordinates.map(x=>[x[1],x[0]]);L.polyline(c,{color:'#ccc',weight:5,opacity:.6,lineJoin:'round'}).addTo(map);map.fitBounds(L.polyline(c).getBounds(),{padding:[40,40]});}).catch(()=>{});
// APRÈS
let livreurMarker=null,routeLayers=[];

// ── Throttle OSRM ─────────────────────────────────────────
// On ne recalcule l'itinéraire que toutes les 45s max.
// Entre deux recalculs, on déplace juste le marqueur livreur
// sans requête réseau : l'affichage reste fluide sans surcharger OSRM.
const ROUTE_THROTTLE_MS = 45000; // 45s : bon équilibre fluidité / charge serveur
let _routeLastCall   = 0;
let _routePending    = null; // dernière position reçue en attente de tracé

async function tracerRoute(lat, lng) {
    const now = Date.now();

    // Toujours déplacer le marqueur livreur immédiatement (pas de requête réseau)
    if (!livreurMarker) {
        livreurMarker = L.marker([lat, lng], {icon: livreurIcon, zIndexOffset: 1000})
            .addTo(map).bindPopup('🛵 Livreur');
    } else {
        livreurMarker.setLatLng([lat, lng]);
    }

    // Mémoriser la dernière position reçue
    _routePending = { lat, lng };

    // Si le throttle n'est pas écoulé → on ne rappelle pas OSRM
    if (now - _routeLastCall < ROUTE_THROTTLE_MS) return;

    // Throttle écoulé → on lance le recalcul
    await _recalculerRoute(_routePending.lat, _routePending.lng);
}

async function _recalculerRoute(lat, lng) {
    try {
        _routeLastCall = Date.now();
        const r = await fetch(`${OSRM}/${lng},${lat};${A_LNG},${A_LAT}?overview=full&geometries=geojson&alternatives=false`);
        const d = await r.json();
        if (d.code !== 'Ok' || !d.routes?.length) return;

        const c   = d.routes[0].geometry.coordinates.map(x => [x[1], x[0]]);
        const km  = (d.routes[0].distance / 1000).toFixed(1);
        const min = Math.ceil(d.routes[0].duration / 60);

        routeLayers.forEach(l => map.removeLayer(l));
        const s1 = L.polyline(c, {color:'#000',weight:9,opacity:.07}).addTo(map); s1.bringToBack();
        const s2 = L.polyline(c, {color:'#fff',weight:7,opacity:.7}).addTo(map);
        const s3 = L.polyline(c, {color:'#114912',weight:5,opacity:.9,lineJoin:'round',lineCap:'round'}).addTo(map);
        routeLayers = [s1, s2, s3];

        // S'assurer que les marqueurs restent au-dessus des polylines
        mkD.addTo(map); mkA.addTo(map);
        if (livreurMarker) livreurMarker.addTo(map);

        document.getElementById('ov-dist').textContent = km + ' km';
        document.getElementById('ov-dur').textContent  = min >= 60
            ? `${Math.floor(min/60)}h ${min%60}min`
            : `${min} min`;
        document.getElementById('map-overlay').style.display = 'block';

    } catch(e) {}
}

// Recalcul final garanti à la fin du throttle si une position est en attente
// → le tracé finit toujours par être à jour, même si on a ignoré des positions
setInterval(() => {
    if (_routePending && (Date.now() - _routeLastCall) >= ROUTE_THROTTLE_MS) {
        _recalculerRoute(_routePending.lat, _routePending.lng);
    }
}, ROUTE_THROTTLE_MS);

// ── Statuts ───────────────────────────────────────────────
const SC={'pending':{label:'En attente de livreur',emoji:'⏳',bg:'#fff3cd'},'assigned':{label:'Livreur assigné',emoji:'📋',bg:'#cff4fc'},'accepted':{label:'Livreur en route vers vous',emoji:'🚴',bg:'#cfe2ff'},'picked_up':{label:'Colis en cours de livraison',emoji:'📦',bg:'#d1e7dd'},'delivered':{label:'Livraison effectuée !',emoji:'✅',bg:'#d1e7dd'},'cancelled':{label:'Annulée',emoji:'❌',bg:'#f8d7da'}};
const TLO=['pending','assigned','accepted','picked_up','delivered'];
let currentStatus=STATUS;

function applyStatus(status,times){
    const cfg=SC[status]||{label:status,emoji:'',bg:'#f8f9fa'};
    document.getElementById('status-label').textContent=cfg.label;
    document.getElementById('status-emoji').textContent=cfg.emoji;
    document.getElementById('status-display').style.background=cfg.bg;
    const idx=TLO.indexOf(status);
    TLO.forEach((s,i)=>{
        const row=document.getElementById('tl-'+s);if(!row)return;
        row.classList.toggle('done',i<idx||(times&&times[s]));
        row.classList.toggle('active',i===idx&&!['delivered','cancelled'].includes(status));
        if(times&&times[s]){const el=document.getElementById('tl-time-'+s);if(el)el.textContent=new Date(times[s]).toLocaleTimeString('fr-FR',{hour:'2-digit',minute:'2-digit'});}
    });
    if(status==='delivered'){closeSSE();setTimeout(()=>{document.getElementById('delivered-overlay').style.display='flex';},600);}
    if(status==='cancelled')closeSSE();
    currentStatus=status;
}

// ── SSE ───────────────────────────────────────────────────
let es=null,reconnectTimer=null,reconnectDelay=3000;

function setSseStatus(state,text){
    const el=document.getElementById('sse-status'),dot=document.getElementById('sse-dot'),lbl=document.getElementById('sse-label');
    el.className='sse-status '+(state==='connected'?'sse-connected':'sse-reconnecting');
    dot.className='sse-dot'+(state==='connected'?'':' yellow');
    lbl.textContent=text;
}

function connectSSE(){
    if(['delivered','cancelled'].includes(currentStatus)){setSseStatus('connected','Livraison terminée');return;}
    setSseStatus('reconnecting','Connexion en cours...');
    es=new EventSource(SSE_URL);

    es.addEventListener('open',()=>{setSseStatus('connected','Suivi en direct ✓');reconnectDelay=3000;});

    es.addEventListener('update',e=>{
        const d=JSON.parse(e.data);
        if(d.status&&d.status!==currentStatus)applyStatus(d.status,d.times||{});
        if(d.position){
            const{lat,lng}=d.position;
            if(!livreurMarker){livreurMarker=L.marker([lat,lng],{icon:livreurIcon,zIndexOffset:1000}).addTo(map).bindPopup('🛵 Livreur');}
            else{livreurMarker.setLatLng([lat,lng]);}
            tracerRoute(lat,lng);
            document.getElementById('last-update').textContent='Position reçue à '+new Date(d.position.recorded_at).toLocaleTimeString('fr-FR');
        }
    });

    es.addEventListener('heartbeat',()=>{}); // Silencieux

    es.addEventListener('close',e=>{
        const d=JSON.parse(e.data);
        es.close();
        if(d.reason==='timeout')connectSSE(); // Reconnexion immédiate après timeout normal
        else setSseStatus('connected','Livraison terminée');
    });

    es.onerror=()=>{
        if(es.readyState===EventSource.CLOSED){
            setSseStatus('reconnecting',`Reconnexion dans ${Math.round(reconnectDelay/1000)}s...`);
            clearTimeout(reconnectTimer);
            reconnectTimer=setTimeout(()=>{connectSSE();reconnectDelay=Math.min(reconnectDelay*1.5,30000);},reconnectDelay);
        }
    };
}

function closeSSE(){if(es){es.close();es=null;}clearTimeout(reconnectTimer);}

['assigned','accepted','picked_up'].includes(STATUS)?connectSSE():setSseStatus('connected',STATUS==='delivered'?'Livraison terminée':'Livraison inactive');

window.addEventListener('beforeunload',closeSSE);

// Style bounce
const st=document.createElement('style');st.textContent='@keyframes bounce{from{transform:translateY(0);}to{transform:translateY(-5px);}}';document.head.appendChild(st);
</script>

@endsection
