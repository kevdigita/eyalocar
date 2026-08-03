
@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Modifier un livreur'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Modifier un livreur'])
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fa fa-edit"></i> Modifier le livreur</h4>
                        <p class="text-muted mb-0">
                            {{ $livreur->user->firstname }} {{ $livreur->user->lastname }}
                            — {{ $livreur->user->email }}
                        </p>
                    </div>
                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                            </div>
                        @endif

                        <form action="{{ route('admin.livreurs.update', $livreur) }}" method="POST">
                            @csrf @method('PUT')

                            <div class="form-group mb-3">
                                <label><strong>Type de véhicule *</strong></label>
                                <select name="vehicle_type" class="form-control" required>
                                    <option value="moto"         {{ $livreur->vehicle_type == 'moto' ? 'selected' : '' }}>🏍️ Moto</option>
                                    <option value="tricycle"     {{ $livreur->vehicle_type == 'tricycle' ? 'selected' : '' }}>🛺 Tricycle</option>
                                    <option value="fourgonnette" {{ $livreur->vehicle_type == 'fourgonnette' ? 'selected' : '' }}>🚐 Fourgonnette</option>
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label><strong>Immatriculation</strong></label>
                                <input type="text" name="vehicle_plate" class="form-control"
                                       value="{{ old('vehicle_plate', $livreur->vehicle_plate) }}">
                            </div>

                            <div class="form-group mb-3">
                                <label><strong>Téléphone</strong></label>
                                <input type="text" name="phone_number" class="form-control"
                                       value="{{ old('phone_number', $livreur->phone_number) }}">
                            </div>

                            <div class="form-group mb-3">
                                <label><strong>Statut *</strong></label>
                                <select name="status" class="form-control" required>
                                    <option value="active"    {{ $livreur->status == 'active' ? 'selected' : '' }}>Actif</option>
                                    <option value="inactive"  {{ $livreur->status == 'inactive' ? 'selected' : '' }}>Inactif</option>
                                    <option value="suspended" {{ $livreur->status == 'suspended' ? 'selected' : '' }}>Suspendu</option>
                                </select>
                            </div>

                            <div class="form-group mb-4">
                                <label><strong>Notes</strong></label>
                                <textarea name="notes" class="form-control" rows="3">{{ old('notes', $livreur->notes) }}</textarea>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Mettre à jour
                                </button>
                                <a href="{{ route('admin.livreurs.index') }}" class="btn btn-secondary">Annuler</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.footers.auth.footer')
    </div>
@endsection
