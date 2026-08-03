{{-- resources/views/admin/livraisons/show.blade.php --}}
@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Détail livraison'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Suivi en temps réel'])

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
    :root { --g:#114912; --g2:#1e7f20; }
    .info-table td { padding:5px 8px;font-size:13px;vertical-align:top; }
    .info-table td:first-child { color:#888;white-space:nowrap;width:105px; }
    .info-table td:last-child  { font-weight:500;color:#222; }
    .tl { display:flex;flex-direction:column;border-left:2px solid #e0e0e0;margin-left:7px; }
    .tl-item { display:flex;align-items:flex-start;gap:10px;padding:5px 0 5px 14px;position:relative; }
    .tl-dot  { position:absolute;left:-6px;top:7px;width:10px;height:10px;border-radius:50%;background:#ccc;border:2px solid #fff;box-shadow:0 0 0 2px #ccc;transition:all .4s; }
    .tl-item.done .tl-dot   { background:#28a745;box-shadow:0 0 0 2px #28a745; }
    .tl-item.active .tl-dot { background:var(--g);box-shadow:0 0 0 2px var(--g);animation:tdpulse 1.5s infinite; }
    @keyframes tdpulse { 0%,100%{box-shadow:0 0 0 2px var(--g);} 50%{box-shadow:0 0 0 6px rgba(17,73,18,.25);} }
    .tl-text strong { display:block;font-size:13px;color:#444; }
    .tl-item.done .tl-text strong   { color:#28a745; }
    .tl-item.active .tl-text strong { color:var(--g); }
    .tl-text span { font-size:11px;color:#999; }
    #map-admin { height:520px; }
    .route-banner { background:linear-gradient(135deg,var(--g),var(--g2));color:white;padding:10px 16px;display:none;gap:20px;align-items:center;justify-content:center;flex-wrap:wrap; }
    .route-banner .rs .rv { font-size:18px;font-weight:700;display:block; }
    .route-banner .rs .rl { font-size:10px;opacity:.8; }
    .route-banner .sep { width:1px;height:32px;background:rgba(255,255,255,.3); }
    .live-badge { display:inline-flex;align-items:center;gap:5px;background:#dc3545;color:white;padding:3px 10px;border-radius:12px;font-size:11px;font-weight:700; }
    .live-dot { width:7px;height:7px;background:white;border-radius:50%;animation:blink 1s step-start infinite; }
    @keyframes blink { 50%{opacity:0;} }
    .sse-bar { display:flex;align-items:center;gap:7px;padding:5px 10px;border-radius:8px;font-size:12px;font-weight:600;margin-top:8px; }
    .sse-ok   { background:#f0faf5;border:1px solid #c3e6cb;color:var(--g); }
    .sse-wait { background:#fff3cd;border:1px solid #ffc107;color:#856404; }
    .sse-dot { width:9px;height:9px;border-radius:50%;background:#28a745;animation:gpspulse .9s infinite; }
    .sse-dot.y { background:#ffc107; }
    @keyframes gpspulse { 0%,100%{opacity:1;transform:scale(1);} 50%{opacity:.4;transform:scale(1.5);} }
    #map-loading { position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);background:rgba(255,255,255,.95);border-radius:10px;padding:14px 22px;z-index:1000;box-shadow:0 4px 16px rgba(0,0,0,.15);font-size:13px;font-weight:600;color:var(--g);display:none; }
    .spin { display:inline-block;width:14px;height:14px;border:2px solid #dee2e6;border-top-color:var(--g);border-radius:50%;animation:sp .7s linear infinite;vertical-align:middle;margin-right:8px; }
    @keyframes sp { to { transform:rotate(360deg); } }
    </style>

    <div class="container-fluid py-4">
        <div class="row mb-3">
            <div class="col d-flex align-items-center gap-3">
                <a href="{{ route('admin.livraisons.index') }}" class="btn btn-secondary btn-sm">← Retour</a>
                @if(in_array($livraison->status, ['accepted','picked_up']))
                <span class="live-badge"><span class="live-dot"></span> Suivi en direct</span>
                @endif
            </div>
        </div>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if($errors->any())
        <div class="alert alert-danger">@foreach($errors->all() as $e){{ $e }}<br>@endforeach</div>
        @endif

        <div class="row">
            <div class="col-md-5">
                <div class="card mb-3" style="border-radius:14px;border:none;">
                    <div class="card-header d-flex justify-content-between align-items-center py-2 border-0" style="background:linear-gradient(135deg,var(--g),var(--g2));border-radius:14px 14px 0 0;">
                        <h6 class="mb-0 fw-bold text-white">{{ $livraison->reference }}</h6>
                        <span class="badge badge-{{ $livraison->status_color }}" id="admin-status-badge">{{ $livraison->status_label }}</span>
                    </div>
                    <div class="card-body pb-1">
                        <table class="table table-borderless info-table mb-0">
                            <tr><td>Client</td><td>{{ $livraison->client->firstname }} {{ $livraison->client->lastname }}</td></tr>
                            <tr><td>Téléphone</td><td>{{ $livraison->client->phone_number }}</td></tr>
                            <tr><td>Créée le</td><td>{{ $livraison->created_at->format('d/m/Y H:i') }}</td></tr>
                        </table>
                        <hr class="my-2">
                        <div class="d-flex gap-2 mb-2">
                            <div style="display:flex;flex-direction:column;align-items:center;padding-top:5px;flex-shrink:0;">
                                <div style="width:12px;height:12px;border-radius:50%;background:#28a745;border:2px solid #fff;box-shadow:0 0 0 2px #28a745;"></div>
                                <div style="width:2px;flex:1;background:#ddd;min-height:22px;margin:3px 0;"></div>
                                <div style="width:12px;height:12px;border-radius:50%;background:#dc3545;border:2px solid #fff;box-shadow:0 0 0 2px #dc3545;"></div>
                            </div>
                            <div style="flex:1;">
                                <div style="padding:5px 9px;background:#f8fff8;border-radius:7px;margin-bottom:5px;border-left:3px solid #28a745;">
                                    <strong style="font-size:13px;">{{ $livraison->depart_quartier }}, {{ $livraison->depart_ville }}</strong>
                                    @if($livraison->depart_contact)<br><a href="tel:{{ $livraison->depart_contact }}" style="font-size:12px;">📞 {{ $livraison->depart_contact }}</a>@endif
                                </div>
                                <div style="padding:5px 9px;background:#fff8f8;border-radius:7px;border-left:3px solid #dc3545;">
                                    <strong style="font-size:13px;">{{ $livraison->arrivee_quartier }}, {{ $livraison->arrivee_ville }}</strong>
                                    @if($livraison->arrivee_contact)<br><a href="tel:{{ $livraison->arrivee_contact }}" style="font-size:12px;">📞 {{ $livraison->arrivee_contact }}</a>@endif
                                </div>
                            </div>
                        </div>
                        <hr class="my-2">
                        <table class="table table-borderless info-table mb-0">
                            <tr><td>Véhicule</td><td>{{ $livraison->vehicle_type_label }}</td></tr>
                            <tr><td>Distance</td><td>{{ number_format($livraison->distance_km,2) }} km <small class="text-muted" id="osrm-dist"></small></td></tr>
                            <tr><td>Durée</td><td><span id="osrm-dur" style="color:var(--g);font-weight:600;">—</span></td></tr>
                            <tr><td>Prix/km</td><td>{{ number_format($livraison->prix_par_km_applique,0) }} XOF</td></tr>
                            <tr><td>Total</td><td><strong style="font-size:1.15em;color:var(--g);">{{ number_format($livraison->montant_total,0,',',' ') }} XOF</strong></td></tr>
                            @if($livraison->notes)<tr><td>Notes</td><td>{{ $livraison->notes }}</td></tr>@endif
                        </table>
                    </div>
                </div>

                <div class="card mb-3" style="border-radius:14px;border:none;">
                    <div class="card-header py-2 border-0 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Suivi</h6>
                        <small class="text-muted" id="last-poll"></small>
                    </div>
                    <div class="card-body py-2">
                        <div class="tl">
                            @foreach([['assigned','Livreur assigné',$livraison->assigned_at],['accepted','Livreur en route',$livraison->accepted_at],['picked_up','Colis récupéré',$livraison->picked_up_at],['delivered','Livré',$livraison->delivered_at]] as [$s,$lbl,$dt])
                            @php $done=$dt!==null;$active=$livraison->status===$s&&!$done; @endphp
                            <div class="tl-item {{ $done?'done':'' }} {{ $active?'active':'' }}" id="tl-{{ $s }}">
                                <span class="tl-dot"></span>
                                <div class="tl-text">
                                    <strong>{{ $lbl }}</strong>
                                    @if($dt)<span>{{ $dt->format('d/m H:i') }}</span>@else<span id="tl-t-{{ $s }}">En attente...</span>@endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="sse-bar sse-wait" id="sse-bar">
                            <div class="sse-dot y" id="sse-dot-a"></div>
                            <span id="sse-lbl-a">Connexion...</span>
                            <small id="gps-ago-a" class="ms-auto text-muted"></small>
                        </div>
                    </div>
                </div>

                @if($livraison->livreur)
                <div class="card mb-3" style="border-radius:14px;border:none;">
                    <div class="card-header py-2 border-0"><h6 class="mb-0">Livreur</h6></div>
                    <div class="card-body py-2">
                        <p class="mb-1 small"><strong>{{ $livraison->livreur->user->firstname }} {{ $livraison->livreur->user->lastname }}</strong></p>
                        <p class="mb-1 small"><a href="tel:{{ $livraison->livreur->phone_number }}">📞 {{ $livraison->livreur->phone_number ?? '—' }}</a></p>
                        <p class="mb-0 small text-muted">{{ $livraison->livreur->vehicle_type_label }}</p>
                    </div>
                </div>
                @endif

            @if(in_array($livraison->status, ['pending','assigned']))
<div class="card mb-3" style="border-radius:14px;border:none;">
    <div class="card-header py-2 border-0"><h6 class="mb-0">Assigner un livreur</h6></div>
    <div class="card-body">
        <form action="{{ route('admin.livraisons.assigner', $livraison) }}" method="POST">
            @csrf
            <select name="livreur_id" class="form-control mb-2" required>
                <option value="">-- Choisir --</option>
                @foreach($livreurs as $lv)
                <option value="{{ $lv->id }}" {{ $livraison->livreur_id==$lv->id?'selected':'' }}
                    style="{{ $lv->vehicle_type!==$livraison->vehicle_type?'color:orange':'' }}">
                    {{ $lv->user->firstname }} {{ $lv->user->lastname }} — {{ $lv->vehicle_type_label }}
                    {{ $lv->vehicle_plate?'('.$lv->vehicle_plate.')':'' }} {{ $lv->is_available?'✅':'⚠️ Occupé' }}
                </option>
                @endforeach
            </select>

            <div class="mb-2">
                <label class="form-label small fw-bold">💰 Montant total (XOF)</label>
                <div class="input-group input-group-sm">
                    <input type="number"
                           name="montant_total"
                           class="form-control"
                           value="{{ $livraison->montant_total ?? '' }}"
                           min="0"
                           step="50"
                           required>
                    <span class="input-group-text">XOF</span>
                </div>
                <small class="text-muted">{{ number_format($livraison->distance_km, 1) }} km</small>
            </div>

            <small class="text-muted d-block mb-2">⚠️ Véhicule différent = orange</small>
            <button type="submit" class="btn btn-sm text-white" style="background:var(--g);border-radius:20px;">
                <i class="fa fa-user-check"></i> Assigner
            </button>
        </form>
    </div>
</div>
@endif

                @if(!in_array($livraison->status, ['delivered','cancelled']))
                <div class="card" style="border-radius:14px;border:none;">
                    <div class="card-header py-2 border-0"><h6 class="mb-0 text-danger">Annuler</h6></div>
                    <div class="card-body">
                        <form action="{{ route('admin.livraisons.annuler', $livraison) }}" method="POST" onsubmit="return confirm('Confirmer ?')">
                            @csrf
                            <input type="text" name="cancel_reason" class="form-control form-control-sm mb-2" placeholder="Raison (optionnel)">
                            <button type="submit" class="btn btn-danger btn-sm" style="border-radius:20px;"><i class="fa fa-times"></i> Annuler</button>
                        </form>
                    </div>
                </div>
                @endif
            </div>

            <div class="col-md-7">
                <div class="card" style="border-radius:14px;border:none;overflow:hidden;">
                    <div class="route-banner" id="route-banner">
                        <div class="rs"><span class="rv" id="rb-dist">—</span><span class="rl">📏 Distance réelle</span></div>
                        <div class="sep"></div>
                        <div class="rs"><span class="rv" id="rb-dur">—</span><span class="rl">⏱️ Durée estimée</span></div>
                        <div class="sep"></div>
                        <div class="rs"><span class="rv">{{ number_format($livraison->montant_total,0,',',' ') }} XOF</span><span class="rl">💰 Montant</span></div>
                    </div>
                    <div style="position:relative;">
                        <div id="map-admin"></div>
                        <div id="map-loading"><span class="spin"></span> Calcul itinéraire...</div>
                    </div>
                    <div class="card-footer py-2">
                        <small class="text-muted">🗺️ OSRM · SSE · <span id="sse-counter">0</span> mise(s) à jour</small>
                        <small class="text-muted float-end" id="last-poll"></small>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.footers.auth.footer')
    </div>

<script>
const D_LAT={{ $livraison->depart_lat }},D_LNG={{ $livraison->depart_lng }};
const A_LAT={{ $livraison->arrivee_lat }},A_LNG={{ $livraison->arrivee_lng }};
const STATUS_INIT='{{ $livraison->status }}';
const SSE_URL='{{ route("sse.livraison", $livraison) }}';
const OSRM='https://router.project-osrm.org/route/v1/driving';

const map=L.map('map-admin').setView([(D_LAT+A_LAT)/2,(D_LNG+A_LNG)/2],13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap',maxZoom:19}).addTo(map);

function pinIcon(c,e){return L.divIcon({html:`<div style="background:${c};color:white;width:32px;height:32px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:3px solid white;box-shadow:0 3px 10px rgba(0,0,0,.35);display:flex;align-items:center;justify-content:center;"><span style="transform:rotate(45deg);font-size:14px;">${e}</span></div>`,className:'',iconAnchor:[16,32]});}
const livreurIcon=L.divIcon({html:`<div style="font-size:26px;filter:drop-shadow(0 3px 6px rgba(0,0,0,.4));animation:bounce .8s ease infinite alternate;">🛵</div>`,className:'',iconAnchor:[13,13]});

const mkD=L.marker([D_LAT,D_LNG],{icon:pinIcon('#28a745','📦')}).addTo(map).bindPopup('📦 {{ $livraison->depart_quartier }}');
const mkA=L.marker([A_LAT,A_LNG],{icon:pinIcon('#dc3545','🏁')}).addTo(map).bindPopup('🏁 {{ $livraison->arrivee_quartier }}');
map.fitBounds([[D_LAT,D_LNG],[A_LAT,A_LNG]],{padding:[40,40]});

let livreurMarker=null,routeLayers=[],lastPosTime=null,updateCount=0;

document.getElementById('map-loading').style.display='block';
fetch(`${OSRM}/${D_LNG},${D_LAT};${A_LNG},${A_LAT}?overview=full&geometries=geojson&alternatives=false`)
    .then(r=>r.json()).then(d=>{
        if(d.code!=='Ok'||!d.routes?.length)throw new Error();
        const c=d.routes[0].geometry.coordinates.map(x=>[x[1],x[0]]);
        const km=(d.routes[0].distance/1000).toFixed(2),min=Math.ceil(d.routes[0].duration/60);
        L.polyline(c,{color:'#ccc',weight:5,opacity:.6,lineJoin:'round'}).addTo(map);
        map.fitBounds(L.polyline(c).getBounds(),{padding:[40,40]});
        document.getElementById('osrm-dist').textContent=`(OSRM: ${km}km)`;
        document.getElementById('osrm-dur').textContent=min>=60?`${Math.floor(min/60)}h ${min%60}min`:`${min} min`;
        document.getElementById('rb-dist').textContent=km+' km';
        document.getElementById('rb-dur').textContent=min>=60?`${Math.floor(min/60)}h ${min%60}min`:`${min} min`;
        document.getElementById('route-banner').style.display='flex';
    }).catch(()=>{L.polyline([[D_LAT,D_LNG],[A_LAT,A_LNG]],{color:'#ccc',weight:3,dashArray:'8,6'}).addTo(map);})
    .finally(()=>{document.getElementById('map-loading').style.display='none';});

async function tracerRoute(lat,lng){
    try{
        const r=await fetch(`${OSRM}/${lng},${lat};${A_LNG},${A_LAT}?overview=full&geometries=geojson&alternatives=false`);
        const d=await r.json();if(d.code!=='Ok'||!d.routes?.length)return;
        const c=d.routes[0].geometry.coordinates.map(x=>[x[1],x[0]]);
        const km=(d.routes[0].distance/1000).toFixed(1),min=Math.ceil(d.routes[0].duration/60);
        routeLayers.forEach(l=>map.removeLayer(l));
        const s1=L.polyline(c,{color:'#000',weight:9,opacity:.07}).addTo(map);s1.bringToBack();
        const s2=L.polyline(c,{color:'#fff',weight:7,opacity:.7}).addTo(map);
        const s3=L.polyline(c,{color:'#114912',weight:5,opacity:.9,lineJoin:'round',lineCap:'round'}).addTo(map);
        routeLayers=[s1,s2,s3];mkD.addTo(map);mkA.addTo(map);if(livreurMarker)livreurMarker.addTo(map);
        const dur=min>=60?`${Math.floor(min/60)}h ${min%60}min`:`${min} min`;
        document.getElementById('rb-dist').textContent=km+' km';
        document.getElementById('rb-dur').textContent=dur;
    }catch(e){}
}

const TLO=['assigned','accepted','picked_up','delivered'];
function updateTL(status,times){
    const idx=TLO.indexOf(status);
    TLO.forEach((s,i)=>{
        const row=document.getElementById('tl-'+s);if(!row)return;
        row.classList.toggle('done',i<idx||(times&&times[s]));
        row.classList.toggle('active',i===idx&&!['delivered','cancelled'].includes(status));
        if(times&&times[s]){const el=document.getElementById('tl-t-'+s);if(el)el.textContent=new Date(times[s]).toLocaleTimeString('fr-FR',{hour:'2-digit',minute:'2-digit'});}
    });
    const b=document.getElementById('admin-status-badge');
    if(b)b.textContent={'assigned':'Assigné','accepted':'En route','picked_up':'En livraison','delivered':'Livré','cancelled':'Annulé'}[status]||status;
}

function updateAgo(){if(!lastPosTime)return;const s=Math.floor((Date.now()-lastPosTime)/1000);document.getElementById('gps-ago-a').textContent=s<30?'à l\'instant':s<60?`${s}s`:`${Math.floor(s/60)}min`;}

let es=null,reconnectTimer=null,reconnectDelay=3000;
function setSse(state,text){
    const el=document.getElementById('sse-bar'),dot=document.getElementById('sse-dot-a'),lbl=document.getElementById('sse-lbl-a');
    el.className='sse-bar '+(state==='ok'?'sse-ok':'sse-wait');
    dot.className='sse-dot'+(state==='ok'?'':' y');
    lbl.textContent=text;
}

function connectSSE(){
    if(['delivered','cancelled'].includes(STATUS_INIT)){setSse('ok','Terminée');return;}
    setSse('wait','Connexion...');
    es=new EventSource(SSE_URL);
    es.addEventListener('open',()=>{setSse('ok','SSE actif ✓');reconnectDelay=3000;});
    es.addEventListener('update',e=>{
        const d=JSON.parse(e.data);
        if(d.status)updateTL(d.status,d.times||{});
        if(d.position){
            const{lat,lng,recorded_at}=d.position;
            lastPosTime=new Date(recorded_at).getTime();
            if(!livreurMarker){livreurMarker=L.marker([lat,lng],{icon:livreurIcon,zIndexOffset:1000}).addTo(map);}
            else{livreurMarker.setLatLng([lat,lng]);}
            tracerRoute(lat,lng);
            updateCount++;
            document.getElementById('sse-counter').textContent=updateCount;
            document.getElementById('last-poll').textContent='MAJ: '+new Date(recorded_at).toLocaleTimeString('fr-FR');
            updateAgo();
        }
    });
    es.addEventListener('heartbeat',()=>{});
    es.addEventListener('close',e=>{
        const d=JSON.parse(e.data);es.close();
        if(d.reason==='timeout')connectSSE();else setSse('ok','Terminée');
    });
    es.onerror=()=>{
        if(es.readyState===EventSource.CLOSED){
            setSse('wait',`Reconnexion ${Math.round(reconnectDelay/1000)}s...`);
            clearTimeout(reconnectTimer);
            reconnectTimer=setTimeout(()=>{connectSSE();reconnectDelay=Math.min(reconnectDelay*1.5,30000);},reconnectDelay);
        }
    };
}

['assigned','accepted','picked_up'].includes(STATUS_INIT)?connectSSE():setSse('ok',STATUS_INIT==='delivered'?'Terminée':'Inactive');
setInterval(updateAgo,5000);
window.addEventListener('beforeunload',()=>{if(es)es.close();});

const st=document.createElement('style');st.textContent='@keyframes bounce{from{transform:translateY(0);}to{transform:translateY(-5px);}}';
document.head.appendChild(st);
</script>
@endsection
