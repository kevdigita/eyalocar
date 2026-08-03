<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4 "
    id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
            aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0" href="/"
            target="_blank">
            <span class="ms-1 font-weight-bold">EYALOCAR</span>
        </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main">
        <ul class="navbar-nav">
            @if( Auth::user()->role!="staff")
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() == 'home' ? 'active' : '' }}" href="{{ route('home') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-tv-2 text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Tableau de bord</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() == 'profile' ? 'active' : '' }}" href="{{ route('profile') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Mon profil</span>
                </a>
            </li>
@endif
            @if(Auth::user()->role!="staff")
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() == 'form-settings' ? 'active' : '' }}" href="{{ route('form-settings') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-settings text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Paramètres</span>
                </a>
            </li>
            @endif
            {{-- ===== LIVREURS (admin + logistique) ===== --}}
@if(Auth::user()->role == 'admin' || Auth::user()->role == 'logistique')
<li class="nav-item">
    <a class="nav-link {{ Route::currentRouteName() == 'admin.livreurs.index' ? 'active' : '' }}"
       href="{{ route('admin.livreurs.index') }}">
        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fa fa-motorcycle text-primary text-sm opacity-10"></i>
        </div>
        <span class="nav-link-text ms-1">Livreurs</span>
    </a>
</li>
@endif
{{-- ===== LIVRAISONS - Admin ===== --}}
@if(Auth::user()->role == 'admin' || Auth::user()->role == 'logistique')
<li class="nav-item">
    <a class="nav-link {{ Route::currentRouteName() == 'admin.livraisons.index' ? 'active' : '' }}"
       href="{{ route('admin.livraisons.index') }}">
        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fa fa-box text-primary text-sm opacity-10"></i>
        </div>
        <span class="nav-link-text ms-1">Livraisons</span>
    </a>
</li>
@endif

{{-- ===== TARIFS LIVRAISON - Admin uniquement ===== --}}
@if(Auth::user()->role == 'admin')
<li class="nav-item">
    <a class="nav-link {{ Route::currentRouteName() == 'admin.livraisons.tarifs' ? 'active' : '' }}"
       href="{{ route('admin.livraisons.tarifs') }}">
        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fa fa-tag text-primary text-sm opacity-10"></i>
        </div>
        <span class="nav-link-text ms-1">Tarifs livraison</span>
    </a>
</li>
@endif

{{-- ===== MES LIVRAISONS - Livreur ===== --}}
@php $isLivreur = \App\Models\Livreur::where('user_id', Auth::id())->exists(); @endphp
@if($isLivreur)
<li class="nav-item">
    <a class="nav-link {{ Route::currentRouteName() == 'livreur.livraisons.index' ? 'active' : '' }}"
       href="{{ route('livreur.livraisons.index') }}">
        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fa fa-shipping-fast text-warning text-sm opacity-10"></i>
        </div>
        <span class="nav-link-text ms-1">Mes livraisons</span>
        @php
            $pendingCount = \App\Models\Livraison::whereHas('livreur', fn($q)=>$q->where('user_id',Auth::id()))
                ->where('status','assigned')->count();
        @endphp
        @if($pendingCount > 0)
        <span class="badge badge-danger ms-auto" style="font-size:10px;">{{ $pendingCount }}</span>
        @endif
    </a>
</li>
@endif
            @if(Auth::user()->role!="staff")
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() == 'list-requestcars' ? 'active' : '' }}" href="{{ route('list-requestcars') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fa fa-user-cog text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Demandes de véhicules</span>
                </a>
            </li>
            @endif
            @if(Auth::user()->role!="staff")
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() == 'list-requestdrivers' ? 'active' : '' }}" href="{{ route('list-requestdrivers') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fa fa-user-cog text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Demandes de conducteurs</span>
                </a>
            </li>
            @endif
            @if(Auth::user()->role!="staff")
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() == 'list-requestguides' ? 'active' : '' }}" href="{{ route('list-requestguides') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fa fa-user-cog text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Demandes de guides</span>
                </a>
            </li>
            @endif
            @if(Auth::user()->role!="logistique" and Auth::user()->role!="staff")
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() == 'users.list' ? 'active' : '' }}" href="{{ route('users.list') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fa fa-user-cog text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Clients</span>
                </a>
            </li>
            @endif
            @if(Auth::user()->role!="commercial"  and Auth::user()->role!="staff")
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() == 'drivers.list' ? 'active' : '' }}" href="{{ route('drivers.list') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fa fa-drivers-license text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Conducteurs</span>
                </a>
            </li>
            @endif
            @if(Auth::user()->role!="commercial"  and Auth::user()->role!="staff")
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() == 'guides.list' ? 'active' : '' }}" href="{{ route('guides.list') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fa fa-map-marked-alt text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Guides</span>
                </a>
            </li>
            @endif
            @if(Auth::user()->role!="staff")
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() == 'tarifs.list' ? 'active' : '' }}" href="{{ route('tarifs.list') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fa fa-list-alt text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Tarifs</span>
                </a>
            </li>
            @endif
            @if(Auth::user()->role!="commercial" and Auth::user()->role!="staff")
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() == 'cars.list_by_category' ? 'active' : '' }}" href="{{ route('cars.list_by_category') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fa fa-list-alt text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Catégories</span>
                </a>
            </li>
            @endif
            @if(Auth::user()->role!="commercial"and Auth::user()->role!="staff")
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() == 'cars.list' ? 'active' : '' }}" href="{{ route('cars.list') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fa fa-car text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Véhicules</span>
                </a>
            </li>
            @endif
            @if(Auth::user()->role!="logistique" and Auth::user()->role!="staff")
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() == 'bookings.list' ? 'active' : '' }}" href="{{ route('bookings.list') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-book text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Réservations</span>
                </a>
            </li>
            @endif
            @if(Auth::user()->role!="logistique"  and Auth::user()->role!="staff")
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() == 'payments.list' ? 'active' : '' }}" href="{{ route('payments.list') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-money-check-alt text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Paiements</span>
                </a>
            </li>
            @endif
            @if(Auth::user()->role!="logistique")
            <li class="nav-item">
                <a class="nav-link {{ Route::currentRouteName() == 'feedbacks.list' ? 'active' : '' }}" href="{{ route('feedbacks.list') }}">
                    <div
                        class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-envelope text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Feedbacks</span>
                </a>
            </li>
            @endif

        </ul>
    </div>

</aside>
