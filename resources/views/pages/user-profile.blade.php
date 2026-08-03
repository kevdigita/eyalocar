@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Votre profil'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Votre profil'])
    <div class="card shadow-lg mx-4 card-profile-bottom">
        <div class="card-body p-3">
            <div class="row gx-4">
                <div class="col-auto">
                    <div class="avatar avatar-xl position-relative">
                        @if(Auth::user()->photo)
                        <img src="/storage/app/public/User_{{Auth::user()->id}}/{{Auth::user()->photo}}.jpg" alt="profile_image" class="w-100 border-radius-lg shadow-sm">
                        @else
                        <img src="/img/images.png" alt="profile_image" class="w-100 border-radius-lg shadow-sm">
                        @endif
                    </div>
                </div>
                <div class="col-auto my-auto">
                    <div class="h-100">
                        <h5 class="mb-1">
                            {{ auth()->user()->firstname ?? 'Prénoms' }} {{ auth()->user()->lastname ?? 'Nom' }}
                        </h5>
                        <p class="mb-0 font-weight-bold text-sm">
                            Eyalocar
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 my-sm-auto ms-sm-auto me-sm-0 mx-auto mt-3">
                    <div class="nav-wrapper position-relative end-0">
                        <ul class="nav nav-pills nav-fill p-1" role="tablist">
                           
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <form role="form" method="POST" action={{ route('profile.update') }} enctype="multipart/form-data">
                        @csrf
                        <div class="card-header pb-0">
                            <div class="d-flex align-items-center">
                                <p class="mb-0">Editer le profil</p>
                                <button type="submit" class="btn btn-primary btn-sm ms-auto">Enregistrer</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="text-uppercase text-sm">Information utilisateur</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Nom d'utilisateur</label>
                                        <input class="form-control" type="text" name="username" value="{{ old('username', auth()->user()->username) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Adresse email</label>
                                        <input class="form-control" type="email" name="email" value="{{ old('email', auth()->user()->email) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Prénoms</label>
                                        <input class="form-control" type="text" name="firstname"  value="{{ old('firstname', auth()->user()->firstname) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Nom</label>
                                        <input class="form-control" type="text" name="lastname" value="{{ old('lastname', auth()->user()->lastname) }}">
                                    </div>
                                </div>
                            </div>
                            <hr class="horizontal dark">
                            <p class="text-uppercase text-sm">Autres informations</p>
                            <div class="row">

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Ville</label>
                                        <input class="form-control" type="text" name="city" value="{{ old('city', auth()->user()->city) }}">
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Photo de profil</label>
                                        <input class="form-control" type="file" name="photo">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Adresse</label>
                                        <input class="form-control" type="text" name="address"
                                            value="{{ old('address', auth()->user()->address) }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Type d'identité</label>
                                        <select class="form-control" type="text" name="type_identifier">
                                            <option value="NPI"   <?php if(auth()->user()->type_identifier == "NPI") { echo "selected";} ?> >NPI</option>
                                            <option value="IFU"   <?php if(auth()->user()->type_identifier == "IFU") { echo "selected";} ?> >IFU</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Numéro d'identité</label>
                                        <input class="form-control" type="text" name="identifier" value="{{ old('identifier', auth()->user()->identifier) }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Numéro de téléphone</label>
                                        <input class="form-control" type="text" name="phone_number" value="{{ old('phone_number', auth()->user()->phone_number) }}">
                                    </div>
                                </div>
                               
                            </div>
                            <hr class="horizontal dark">
                            <p class="text-uppercase text-sm">A propos de moi</p>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Biographie</label>
                                        <input class="form-control" type="text" name="about"
                                            value="{{ old('about', auth()->user()->about) }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-profile">
                    <img src="/img/about-img.jpg" alt="Image placeholder" class="card-img-top">
                    <div class="row justify-content-center">
                        <div class="col-4 col-lg-4 order-lg-2">
                            <div class="mt-n4 mt-lg-n6 mb-4 mb-lg-0">
                                <a href="javascript:;">
                                @if(Auth::user()->photo)
                                <img src="/storage/app/public/User_{{Auth::user()->id}}/{{Auth::user()->photo}}.jpg"  class="rounded-circle img-fluid border border-2 border-white">
                                @else
                                <img src="/img/images.png"  class="rounded-circle img-fluid border border-2 border-white">
                                @endif
                                    
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-header text-center border-0 pt-0 pt-lg-2 pb-4 pb-lg-3">
                        <div class="d-flex justify-content-between">
                            
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row">
                            <div class="col">
                                <div class="d-flex justify-content-center">
                                   
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-4">
                            <h5>
                            {{Auth::user()->firstname}} {{Auth::user()->lastname}}<span class="font-weight-light">, {{Auth::user()->phone_number}}</span>
                            </h5>
                            <div class="h6 font-weight-300">
                                <i class="ni location_pin mr-2"></i>{{Auth::user()->city}}, {{Auth::user()->address}}
                            </div>
                            <div class="h6 mt-4">
                                <i class="ni business_briefcase-24 mr-2"></i> {{Auth::user()->type_identifier}} : {{Auth::user()->identifier}}
                            </div>
                            <div>
                                <i class="ni education_hat mr-2"></i>{{Auth::user()->about}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.footers.auth.footer')
    </div>
@endsection
