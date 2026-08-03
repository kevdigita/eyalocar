@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Liste des livreurs'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Liste des livreurs'])
    <div class="container-fluid py-4">
        <div class="row">
            <div class="card col-md-12">
                <h2 class="card-header d-flex align-items-center justify-content-between">
                    <span>Livreurs</span>
                    @if(Auth::user()->role == 'admin' || Auth::user()->role == 'logistique')
                    <a href="{{ route('admin.livreurs.create') }}">
                        <button class="btn btn-primary btn-sm">
                            <i class="fa fa-plus"></i> Ajouter un livreur
                        </button>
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
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">#</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Livreur</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Véhicule</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Statut</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Disponibilité</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Livraisons</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($livreurs as $index => $livreur)
                                <tr>
                                    <td class="align-middle text-center text-sm">{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $livreur->user->firstname }} {{ $livreur->user->lastname }}</strong><br>
                                        <small>{{ $livreur->user->email }}</small><br>
                                        <small><i class="fa fa-phone"></i> {{ $livreur->phone_number ?? $livreur->user->phone_number }}</small>
                                    </td>
                                    <td class="align-middle text-center text-sm">
                                        {{ $livreur->vehicle_type_label }}<br>
                                        @if($livreur->vehicle_plate)
                                            <small class="text-muted">{{ $livreur->vehicle_plate }}</small>
                                        @endif
                                    </td>
                                    <td class="align-middle text-center text-sm">
                                        <span class="badge badge-{{ $livreur->status_color }}">
                                            {{ $livreur->status_label }}
                                        </span>
                                    </td>
                                    <td class="align-middle text-center text-sm">
                                        @if($livreur->is_available && $livreur->status === 'active')
                                            <span class="badge badge-success">Disponible</span>
                                        @else
                                            <span class="badge badge-warning">Occupé / Inactif</span>
                                        @endif
                                    </td>
                                    <td class="align-middle text-center text-sm">
                                        {{ $livreur->livraisons()->count() }}
                                        <small class="text-muted d-block">
                                            {{ $livreur->livraisons()->where('status', 'delivered')->count() }} livrées
                                        </small>
                                    </td>
                                    <td class="align-middle text-sm">
                                        @if(Auth::user()->role == 'admin' || Auth::user()->role == 'logistique')
                                        <a href="{{ route('admin.livreurs.edit', $livreur) }}" class="text-sm" style="margin-right:10px;">
                                            <i class="fa fa-edit"></i> Modifier
                                        </a>
                                        @endif
                                        @if(Auth::user()->role == 'admin')
                                        <form action="{{ route('admin.livreurs.destroy', $livreur) }}" method="POST" style="display:inline;"
                                              onsubmit="return confirm('Supprimer ce livreur ?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-link text-danger text-sm p-0">
                                                <i class="fa fa-trash"></i> Supprimer
                                            </button>
                                        </form>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        Aucun livreur enregistré.
                                        <a href="{{ route('admin.livreurs.create') }}">Ajouter le premier</a>
                                    </td>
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
