{{-- ============================================================ --}}
{{-- resources/views/admin/livreurs/create.blade.php --}}
{{-- ============================================================ --}}
@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Ajouter un livreur'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Ajouter un livreur'])
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fa fa-motorcycle"></i> Ajouter un livreur</h4>
                        <p class="text-muted mb-0">Le livreur doit déjà avoir un compte utilisateur dans le système.</p>
                    </div>
                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                @foreach($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form action="{{ route('admin.livreurs.store') }}" method="POST">
                            @csrf

                            <div class="form-group mb-3">
                                <label for="email"><strong>Email de l'utilisateur *</strong></label>
                                <input type="email" name="email" id="email" class="form-control"
                                       placeholder="exemple@email.com" value="{{ old('email') }}" required>
                                <small class="text-muted">L'utilisateur doit exister dans la base de données.</small>
                            </div>

                            <div class="form-group mb-3">
                                <label for="vehicle_type"><strong>Type de véhicule *</strong></label>
                                <select name="vehicle_type" id="vehicle_type" class="form-control" required>
                                    <option value="">-- Choisir --</option>
                                    <option value="moto"         {{ old('vehicle_type') == 'moto' ? 'selected' : '' }}>🏍️ Moto</option>
                                    <option value="tricycle"     {{ old('vehicle_type') == 'tricycle' ? 'selected' : '' }}>🛺 Tricycle</option>
                                    <option value="fourgonnette" {{ old('vehicle_type') == 'fourgonnette' ? 'selected' : '' }}>🚐 Fourgonnette</option>
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label for="vehicle_plate"><strong>Immatriculation du véhicule</strong></label>
                                <input type="text" name="vehicle_plate" id="vehicle_plate" class="form-control"
                                       placeholder="Ex: BJ 1234 AB" value="{{ old('vehicle_plate') }}">
                            </div>

                            <div class="form-group mb-3">
                                <label for="phone_number"><strong>Téléphone (si différent du profil)</strong></label>
                                <input type="text" name="phone_number" id="phone_number" class="form-control"
                                       placeholder="+229 97 00 00 00" value="{{ old('phone_number') }}">
                            </div>

                            <div class="form-group mb-4">
                                <label for="notes"><strong>Notes</strong></label>
                                <textarea name="notes" id="notes" class="form-control" rows="3"
                                          placeholder="Informations complémentaires...">{{ old('notes') }}</textarea>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Enregistrer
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
