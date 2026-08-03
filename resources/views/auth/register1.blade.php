@extends('layouts.app', ['title' => 'Inscription'])

@section('content')
    @include('layouts.navbars.guest.navbar')
    <main class="main-content  mt-0">
        <div class="page-header align-items-start min-vh-50 pt-5 pb-11 m-3 border-radius-lg"
            style="background-image: url('{{asset('img')}}/header-bg.jpg'); background-position: top;">
            <span class="mask bg-gradient-dark opacity-6"></span>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-5 text-center mx-auto">
                        <h1 class="text-white mb-2 mt-5">Bienvenue!</h1>
                        <p class="text-lead text-white">Utilisez ces  impressionnants formulaires pour vous connecter ou créer un nouveau compte gratuitement.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row mt-lg-n10 mt-md-n11 mt-n10 justify-content-center">
                <div class="col-xl-8 col-lg-9 col-md-11 mx-auto">
                    <div class="card z-index-0">
                        <div class="card-header text-center pt-4">
                            <h5>Inscription</h5>
                        </div>
                        <div class="row px-xl-5 px-sm-4 px-3">
                            
                        <hr>
                        <center><img src="{{ asset('otrade') }}/img/logo.png" alt="" title="" style="width:150px;height:50px;"></center>
               
                        </div>
                        <div class="card-body">
                    
                            <form method="POST" action="{{ route('register.perform') }}">
                                @csrf
                                <div class="flex flex-col mb-3">
                                <div class="form-group">
                                    <select type="text" name="choix" class="form-control"  aria-label=""  required>
                                    <!--    <option selected="true" disabled="disabled">Sélectionnez votre rôle sur la plateforme...</option>
                                        <option value="1">Louer les véhicules</option> -->
                                        <option value="2">Louer les véhicules & Mettre mon véhicule en location</option>

                                    </select>   
                                </div>
                                </div>
                                

                                <div class="row">
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Username *</label>
                                        <input class="form-control" type="text" name="username"  value="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Email *</label>
                                        <input class="form-control" type="email" name="email" value="">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Mot de passe (Au moins 8 caractères) *</label>
                                        <input minlength="8" maxlength="25" class="form-control" type="password" name="password" value="" required>
                                    </div>
                                </div>
                            </div>

                                <div class="row">
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Prénoms *</label>
                                        <input class="form-control" type="text" name="firstname"  value="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Nom *</label>
                                        <input class="form-control" type="text" name="lastname" value="">
                                    </div>
                                </div>
                            </div>
                            <hr class="horizontal dark">
                            <p class="text-uppercase text-sm">Autres informations</p>
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Ville *</label>
                                        <input class="form-control" type="text" name="city" value="" required>
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Adresse *</label>
                                        <input class="form-control" type="text" name="address"
                                            value="" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Type d'identité *</label>
                                        <select class="form-control" type="text" name="type_identifier" required>
                                            <option value="NPI" >NPI</option>
                                            <option value="IFU" >IFU</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Numéro d'identité *</label>
                                        <input class="form-control" type="text" name="identifier" value="" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Numéro de téléphone *</label>
                                        <input class="form-control" type="text" name="phone_number" value="" required>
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
                                            value="">
                                    </div>
                                </div>
                            </div>

                                <div class="form-check form-check-info text-start">
                                    <input class="form-check-input" type="checkbox" name="terms" id="flexCheckDefault" required>
                                    <label class="form-check-label" for="flexCheckDefault">
                                        J'adhère à la  <a href="/politique-de-confidentialite" class="text-dark font-weight-bolder">Politique de confidentialité</a>
                                    </label>
                                    @error('terms') <p class='text-danger text-xs'> {{ $message }} </p> @enderror
                                </div>
                                <div class="text-center">
                                    <button type="submit" class="btn bg-gradient-dark w-100 my-4 mb-2">S'inscrire</button>
                                </div>
                                <p class="text-sm mt-3 mb-0">Vous avez déjà un compte? <a href="{{ route('login') }}"
                                        class="text-dark font-weight-bolder">Se connecter</a></p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    @include('layouts.footers.guest.footer')
@endsection
