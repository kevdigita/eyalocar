@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Dashboard'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Dashboard'])
    <div class="container-fluid py-4">

        {{-- ================================================ --}}
        {{-- ALERTE PROFIL INCOMPLET --}}
        {{-- ================================================ --}}
        @if(isset($err))
        <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
            <i class="fa fa-exclamation-triangle me-2"></i> {{ $err }}
            <a href="{{ route('profile') }}" class="btn btn-sm btn-warning ms-3" style="border-radius:20px;">
                Mettre à jour mon profil
            </a>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        {{-- ================================================ --}}
        {{-- ROW 1 — STATS PRINCIPALES --}}
        {{-- ================================================ --}}
        <div class="row mb-4">

            <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-uppercase font-weight-bold">Catégories</p>
                                    <h5 class="font-weight-bolder">{{ $categories }}</h5>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-warning shadow-warning text-center rounded-circle">
                                    <i class="ni ni-money-coins text-lg opacity-10"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-uppercase font-weight-bold">Véhicules</p>
                                    <h5 class="font-weight-bolder">{{ $cars }}</h5>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-warning shadow-warning text-center rounded-circle">
                                    <i class="fa fa-car text-lg opacity-10"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-uppercase font-weight-bold">Clients</p>
                                    <h5 class="font-weight-bolder">{{ $users }}</h5>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-warning shadow-warning text-center rounded-circle">
                                    <i class="ni ni-paper-diploma text-lg opacity-10"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-uppercase font-weight-bold">Réservations</p>
                                    <h5 class="font-weight-bolder">{{ $bookings }}</h5>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-warning shadow-warning text-center rounded-circle">
                                    <i class="ni ni-cart text-lg opacity-10"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ================================================ --}}
        {{-- ROW 2 — PAIEMENTS + LIVRAISONS --}}
        {{-- ================================================ --}}
        <div class="row mb-4">

            {{-- Paiements --}}
            <div class="col-xl-3 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-uppercase font-weight-bold">Paiements</p>
                                    <h5 class="font-weight-bolder">
                                        {{ number_format($payments, 0, ',', ' ') }} <small style="font-size:12px;">XOF</small>
                                    </h5>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-success shadow-success text-center rounded-circle">
                                    <i class="fas fa-money-check-alt text-lg opacity-10"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Livraisons en attente --}}
            <div class="col-xl-3 col-sm-6 mb-4">
                <div class="card" style="border-left: 4px solid #f5a623;">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-uppercase font-weight-bold text-warning">
                                        Livraisons en attente
                                    </p>
                                    <h5 class="font-weight-bolder">{{ $liv_pending }}</h5>
                                    <p class="mb-0" style="font-size:11px;">
                                        <span class="text-info font-weight-bold">{{ $liv_en_cours }}</span> en cours
                                    </p>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape text-center rounded-circle"
                                     style="background:linear-gradient(310deg,#f5a623,#f7b733);box-shadow:0 4px 20px rgba(245,166,35,.4);">
                                    <i class="fa fa-box text-lg opacity-10 text-white"></i>
                                </div>
                            </div>
                        </div>
                        @if(Auth::user()->role === 'admin' || Auth::user()->role === 'logistique')
                        <div class="mt-2">
                            <a href="{{ route('admin.livraisons.index') }}" class="text-sm text-warning">
                                Gérer les livraisons →
                            </a>
                        </div>
                        @else
                        <div class="mt-2">
                            <a href="{{ route('client.livraisons.index') }}" class="text-sm text-warning">
                                Voir mes livraisons →
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Livraisons effectuées --}}
            <div class="col-xl-3 col-sm-6 mb-4">
                <div class="card" style="border-left: 4px solid #28a745;">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-uppercase font-weight-bold text-success">
                                        Livraisons effectuées
                                    </p>
                                    <h5 class="font-weight-bolder">{{ $liv_delivered }}</h5>
                                    <p class="mb-0" style="font-size:11px;">
                                        <span class="text-success font-weight-bold">
                                            {{ number_format($liv_total_ca, 0, ',', ' ') }}
                                        </span> XOF générés
                                    </p>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape text-center rounded-circle"
                                     style="background:linear-gradient(310deg,#28a745,#20c997);box-shadow:0 4px 20px rgba(40,167,69,.4);">
                                    <i class="fa fa-check-circle text-lg opacity-10 text-white"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Livreurs (admin/logistique) OU Profil livreur (si user est livreur) --}}
            @if(Auth::user()->role === 'admin' || Auth::user()->role === 'logistique')
            <div class="col-xl-3 col-sm-6 mb-4">
                <div class="card" style="border-left: 4px solid #114912;">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-uppercase font-weight-bold" style="color:#114912;">
                                        Livreurs actifs
                                    </p>
                                    <h5 class="font-weight-bolder">{{ $livreurs_actifs }}</h5>
                                    <p class="mb-0" style="font-size:11px;">
                                        <span class="text-success font-weight-bold">{{ $livreurs_disponibles }}</span>
                                        disponibles maintenant
                                    </p>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape text-center rounded-circle"
                                     style="background:linear-gradient(310deg,#114912,#1a6b1c);box-shadow:0 4px 20px rgba(17,73,18,.4);">
                                    <i class="fa fa-motorcycle text-lg opacity-10 text-white"></i>
                                </div>
                            </div>
                        </div>
                        <div class="mt-2">
                            <a href="{{ route('admin.livreurs.index') }}" class="text-sm" style="color:#114912;">
                                Gérer les livreurs →
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @elseif(isset($livreur_profil) && $livreur_profil)
            {{-- L'utilisateur est aussi un livreur --}}
            <div class="col-xl-3 col-sm-6 mb-4">
                <div class="card" style="border-left: 4px solid #114912;">
                    <div class="card-body p-3">
                        <div class="row">
                            <div class="col-8">
                                <div class="numbers">
                                    <p class="text-sm mb-0 text-uppercase font-weight-bold" style="color:#114912;">
                                        Espace livreur
                                    </p>
                                    <h5 class="font-weight-bolder">
                                        @if($livreur_profil->is_available)
                                            <span class="text-success" style="font-size:14px;">✅ Disponible</span>
                                        @else
                                            <span class="text-warning" style="font-size:14px;">🚚 En livraison</span>
                                        @endif
                                    </h5>
                                    <p class="mb-0" style="font-size:11px;">
                                        {{ $livreur_profil->vehicle_type_label }}
                                    </p>
                                </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape text-center rounded-circle"
                                     style="background:linear-gradient(310deg,#114912,#1a6b1c);box-shadow:0 4px 20px rgba(17,73,18,.4);">
                                    <i class="fa fa-shipping-fast text-lg opacity-10 text-white"></i>
                                </div>
                            </div>
                        </div>
                        <div class="mt-2">
                            <a href="{{ route('livreur.livraisons.index') }}" class="text-sm" style="color:#114912;">
                                Mes livraisons →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endif

        </div>

        {{-- ================================================ --}}
        {{-- SECTION LIVREUR — Livraisons assignées à accepter --}}
        {{-- Affiché uniquement si l'utilisateur est livreur   --}}
        {{-- ================================================ --}}
        @if(isset($livreur_profil) && $livreur_profil)
        @php
            $livAssignees = \App\Models\Livraison::where('livreur_id', $livreur_profil->id)
                ->where('status', 'assigned')
                ->with('client')
                ->latest()
                ->take(5)
                ->get();
        @endphp
        @if($livAssignees->count() > 0)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card" style="border-top: 3px solid #114912;">
                    <div class="card-header d-flex justify-content-between align-items-center" style="background:#f0f7f0;">
                        <div>
                            <h6 class="mb-0" style="color:#114912;">
                                <i class="fa fa-bell"></i>
                                Livraisons à accepter
                                <span class="badge text-white ms-2" style="background:#114912;">{{ $livAssignees->count() }}</span>
                            </h6>
                        </div>
                        <a href="{{ route('livreur.livraisons.index') }}" class="btn btn-sm" style="border-radius:20px;background:#114912;color:white;border-color:#114912;">
                            Voir tout
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0">
                                <thead style="background:#f8f9fa;">
                                    <tr>
                                        <th class="text-xxs text-uppercase opacity-7 ps-3">Référence</th>
                                        <th class="text-xxs text-uppercase opacity-7">Trajet</th>
                                        <th class="text-xxs text-uppercase opacity-7">Véhicule</th>
                                        <th class="text-xxs text-uppercase opacity-7">Montant</th>
                                        <th class="text-xxs text-uppercase opacity-7">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($livAssignees as $liv)
                                    <tr>
                                        <td class="ps-3">
                                            <code style="font-size:11px;">{{ $liv->reference }}</code><br>
                                            <small class="text-muted">{{ $liv->created_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            <small>
                                                <span style="color:#28a745;">●</span> {{ $liv->depart_resume }}<br>
                                                <span style="color:#dc3545;">●</span> {{ $liv->arrivee_resume }}
                                            </small>
                                        </td>
                                        <td class="text-sm">{{ $liv->vehicle_type_label }}</td>
                                        <td>
                                            <strong style="color:#114912;">
                                                {{ number_format($liv->montant_total, 0, ',', ' ') }} XOF
                                            </strong>
                                        </td>
                                        <td>
                                            <a href="{{ route('livreur.livraisons.index') }}"
                                               class="btn btn-sm btn-success" style="border-radius:20px;">
                                                <i class="fa fa-check"></i> Accepter
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
        @endif

        {{-- ================================================ --}}
        {{-- SECTION ADMIN — Livraisons récentes en attente    --}}
        {{-- ================================================ --}}
        @if(Auth::user()->role === 'admin' || Auth::user()->role === 'logistique')
        @php
            $livRecentes = \App\Models\Livraison::where('status', 'pending')
                ->with('client')
                ->latest()
                ->take(5)
                ->get();
        @endphp
        @if($livRecentes->count() > 0)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card" style="border-top: 3px solid #f5a623;">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fa fa-clock text-warning"></i>
                            Livraisons en attente d'assignation
                            <span class="badge bg-warning text-dark ms-2">{{ $liv_pending }}</span>
                        </h6>
                        <a href="{{ route('admin.livraisons.index') }}" class="btn btn-sm btn-warning" style="border-radius:20px;">
                            Tout gérer
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0">
                                <thead style="background:#f8f9fa;">
                                    <tr>
                                        <th class="text-xxs text-uppercase opacity-7 ps-3">Référence</th>
                                        <th class="text-xxs text-uppercase opacity-7">Client</th>
                                        <th class="text-xxs text-uppercase opacity-7">Trajet</th>
                                        <th class="text-xxs text-uppercase opacity-7">Véhicule</th>
                                        <th class="text-xxs text-uppercase opacity-7">Montant</th>
                                        <th class="text-xxs text-uppercase opacity-7">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($livRecentes as $liv)
                                    <tr>
                                        <td class="ps-3">
                                            <code style="font-size:11px;">{{ $liv->reference }}</code><br>
                                            <small class="text-muted">{{ $liv->created_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            <strong>{{ $liv->client->firstname }} {{ $liv->client->lastname }}</strong><br>
                                            <small class="text-muted">{{ $liv->client->phone_number }}</small>
                                        </td>
                                        <td>
                                            <small>
                                                <span style="color:#28a745;">●</span> {{ $liv->depart_resume }}<br>
                                                <span style="color:#dc3545;">●</span> {{ $liv->arrivee_resume }}
                                            </small>
                                        </td>
                                        <td class="text-sm">{{ $liv->vehicle_type_label }}</td>
                                        <td>
                                            <strong style="color:#114912;">
                                                {{ number_format($liv->montant_total, 0, ',', ' ') }} XOF
                                            </strong>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.livraisons.show', $liv) }}"
                                               class="btn btn-sm btn-primary" style="border-radius:20px;background:#114912;border-color:#114912;">
                                                <i class="fa fa-user-check"></i> Assigner
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
        @endif

        @include('layouts.footers.auth.footer')
    </div>
@endsection

@push('js')
    <script src="./assets/js/plugins/chartjs.min.js"></script>
    <script>
        var ctx1 = document.getElementById("chart-line");
        if (ctx1) {
            ctx1 = ctx1.getContext("2d");
            var gradientStroke1 = ctx1.createLinearGradient(0, 230, 0, 50);
            gradientStroke1.addColorStop(1, 'rgba(251, 99, 64, 0.2)');
            gradientStroke1.addColorStop(0.2, 'rgba(251, 99, 64, 0.0)');
            gradientStroke1.addColorStop(0, 'rgba(251, 99, 64, 0)');
            new Chart(ctx1, {
                type: "line",
                data: {
                    labels: ["Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                    datasets: [{
                        label: "Mobile apps",
                        tension: 0.4,
                        borderWidth: 3,
                        pointRadius: 0,
                        borderColor: "#fb6340",
                        backgroundColor: gradientStroke1,
                        fill: true,
                        data: [50, 40, 300, 220, 500, 250, 400, 230, 500],
                        maxBarThickness: 6
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    interaction: { intersect: false, mode: 'index' },
                    scales: {
                        y: {
                            grid: { drawBorder: false, display: true, drawOnChartArea: true, drawTicks: false, borderDash: [5, 5] },
                            ticks: { display: true, padding: 10, color: '#fbfbfb', font: { size: 11, family: "Open Sans", style: 'normal', lineHeight: 2 } }
                        },
                        x: {
                            grid: { drawBorder: false, display: false, drawOnChartArea: false, drawTicks: false, borderDash: [5, 5] },
                            ticks: { display: true, color: '#ccc', padding: 20, font: { size: 11, family: "Open Sans", style: 'normal', lineHeight: 2 } }
                        },
                    },
                },
            });
        }
    </script>
@endpush
