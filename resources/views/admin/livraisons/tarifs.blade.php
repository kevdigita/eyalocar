{{-- resources/views/admin/livraisons/tarifs.blade.php --}}
@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Tarifs de livraison'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Tarifs de livraison'])
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0"><i class="fa fa-tag"></i> Tarifs de livraison</h4>
                            <small class="text-muted">Modifiable uniquement par l'administrateur</small>
                        </div>
                        <a href="{{ route('admin.livraisons.index') }}" class="btn btn-secondary btn-sm">← Retour</a>
                    </div>
                    <div class="card-body">

                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i>
                            Le montant final = <strong>Distance (km) × Prix par km</strong>.
                            Ces tarifs s'appliquent immédiatement à toutes les nouvelles demandes de livraison.
                        </div>

                        <form action="{{ route('admin.livraisons.tarifs.update') }}" method="POST">
                            @csrf

                            @foreach(['moto' => '🏍️ Moto', 'tricycle' => '🛺 Tricycle', 'fourgonnette' => '🚐 Fourgonnette'] as $type => $label)
                            <div class="card mb-3" style="border: 2px solid #e9ecef; border-radius: 12px;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="mb-0">{{ $label }}</h5>
                                        @if(isset($tarifs[$type]) && $tarifs[$type]->updated_at)
                                        <small class="text-muted">
                                            Modifié le {{ $tarifs[$type]->updated_at->format('d/m/Y à H:i') }}
                                            @if($tarifs[$type]->updatedBy)
                                                par <strong>{{ $tarifs[$type]->updatedBy->firstname }}</strong>
                                            @endif
                                        </small>
                                        @endif
                                    </div>

                                    <input type="hidden" name="tarifs[{{ $loop->index }}][vehicle_type]" value="{{ $type }}">

                                    <div class="row align-items-end">
                                        <div class="col-md-8">
                                            <label class="form-label"><strong>Prix par km (XOF)</strong></label>
                                            <div class="input-group">
                                                <input type="number"
                                                       step="10"
                                                       min="0"
                                                       name="tarifs[{{ $loop->index }}][prix_par_km]"
                                                       class="form-control form-control-lg"
                                                       value="{{ isset($tarifs[$type]) ? $tarifs[$type]->prix_par_km : 0 }}"
                                                       required>
                                                <span class="input-group-text">XOF / km</span>
                                            </div>
                                            <small class="text-muted">
                                                Exemple : pour 10 km → <strong id="exemple-{{ $type }}">calcul...</strong>
                                            </small>
                                        </div>
                                        <div class="col-md-4 text-end">
                                            <div style="background:#f0f7f0;border-radius:10px;padding:12px;text-align:center;">
                                                <small class="text-muted d-block">Tarif actuel</small>
                                                <strong style="font-size:22px;color:#114912;">
                                                    {{ isset($tarifs[$type]) ? number_format($tarifs[$type]->prix_par_km, 0, ',', ' ') : '—' }}
                                                </strong>
                                                <small style="color:#114912;">XOF/km</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" class="btn btn-primary" style="border-radius:25px;padding:10px 28px;background:#114912;border-color:#114912;">
                                    <i class="fa fa-save"></i> Enregistrer les tarifs
                                </button>
                                <a href="{{ route('admin.livraisons.index') }}" class="btn btn-outline-secondary" style="border-radius:25px;">
                                    Annuler
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.footers.auth.footer')
    </div>

    <script>
    // Mise à jour en temps réel de l'exemple de calcul
    document.querySelectorAll('input[type="number"]').forEach(function(input) {
        const type = input.closest('.card').querySelector('input[type="hidden"]').value;

        function updateExemple() {
            const prix = parseFloat(input.value) || 0;
            const el   = document.getElementById('exemple-' + type);
            if (el) el.textContent = (prix * 10).toLocaleString('fr-FR') + ' XOF';
        }

        input.addEventListener('input', updateExemple);
        updateExemple();
    });
    </script>
@endsection
