{{-- ============================================================ --}}
{{-- resources/views/admin/livraisons/index.blade.php --}}
{{-- ============================================================ --}}
@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Gestion des livraisons'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Livraisons'])
    <div class="container-fluid py-4">

        {{-- Stats --}}
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center py-3" style="border-left: 4px solid #f5a623;">
                    <h3 class="mb-0">{{ $stats['pending'] }}</h3>
                    <small class="text-muted">En attente</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center py-3" style="border-left: 4px solid #17a2b8;">
                    <h3 class="mb-0">{{ $stats['en_cours'] }}</h3>
                    <small class="text-muted">En cours</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center py-3" style="border-left: 4px solid #28a745;">
                    <h3 class="mb-0">{{ $stats['delivered'] }}</h3>
                    <small class="text-muted">Livrées</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center py-3" style="border-left: 4px solid #dc3545;">
                    <h3 class="mb-0">{{ $stats['cancelled'] }}</h3>
                    <small class="text-muted">Annulées</small>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="card col-md-12">
                <h2 class="card-header d-flex justify-content-between align-items-center">
                    <span>Demandes de livraison</span>
                    @if(Auth::user()->role == 'admin')
                    <a href="{{ route('admin.livraisons.tarifs') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fa fa-cog"></i> Gérer les tarifs
                    </a>
                    @endif
                </h2>

                @if(session('success'))
                    <div class="alert alert-success mx-3 mt-2">{{ session('success') }}</div>
                @endif

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-dark">
                                <tr>
                                    <th class="text-xxs text-uppercase opacity-7">#</th>
                                    <th class="text-xxs text-uppercase opacity-7">Référence</th>
                                    <th class="text-xxs text-uppercase opacity-7">Client</th>
                                    <th class="text-xxs text-uppercase opacity-7">Trajet</th>
                                    <th class="text-xxs text-uppercase opacity-7">Véhicule</th>
                                    <th class="text-xxs text-uppercase opacity-7">Montant</th>
                                    <th class="text-xxs text-uppercase opacity-7">Statut</th>
                                    <th class="text-xxs text-uppercase opacity-7">Livreur</th>
                                    <th class="text-xxs text-uppercase opacity-7">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($livraisons as $i => $liv)
                                <tr>
                                    <td class="align-middle text-center text-sm">{{ $i + 1 }}</td>
                                    <td class="align-middle text-sm">
                                        <code>{{ $liv->reference }}</code><br>
                                        <small class="text-muted">{{ $liv->created_at->format('d/m/Y H:i') }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $liv->client->firstname }} {{ $liv->client->lastname }}</strong><br>
                                        <small>{{ $liv->client->phone_number }}</small>
                                    </td>
                                    <td>
                                        <small><i class="fa fa-circle text-success"></i> {{ $liv->depart_resume }}</small><br>
                                        <small><i class="fa fa-map-marker text-danger"></i> {{ $liv->arrivee_resume }}</small><br>
                                        <small class="text-muted">{{ number_format($liv->distance_km, 1) }} km</small>
                                    </td>
                                    <td class="align-middle text-center text-sm">{{ $liv->vehicle_type_label }}</td>
                                    <td class="align-middle text-sm">
                                        <strong>{{ number_format($liv->montant_total, 0, ',', ' ') }} XOF</strong>
                                    </td>
                                    <td class="align-middle text-center text-sm">
                                        <span class="badge badge-{{ $liv->status_color }}">{{ $liv->status_label }}</span>
                                    </td>
                                    <td class="align-middle text-sm">
                                        @if($liv->livreur)
                                            {{ $liv->livreur->user->firstname }}<br>
                                            <small>{{ $liv->livreur->vehicle_type_label }}</small>
                                        @else
                                            <span class="text-muted">Non assigné</span>
                                        @endif
                                    </td>
                                    <td class="align-middle text-sm">
                                        <a href="{{ route('admin.livraisons.show', $liv) }}" class="btn btn-sm btn-info text-white">
                                            <i class="fa fa-eye"></i> Voir
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">Aucune livraison.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        @include('layouts.footers.auth.footer')
    </div>
@endsection

