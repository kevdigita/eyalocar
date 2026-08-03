@extends('layouts.app', ['title' => 'Connexion'])

@section('content')
<style>
    body {
        background-image:url('../arsha/assets/img/connexion.png');
        background-repeat: no-repeat;
        background-size: cover;
        background-position:center;
        width:100%;
    }

    label {
        font-size:18px;
    }



    .responsive-center1 {
        color: white;
        font-size: 8vw; /* Utilise une unité relative à la largeur de l'écran */
        font-weight: 600;
        text-align: center;
        margin: 0;
    }

    /* Ajustement pour les plus grands écrans */
    @media (min-width: 1200px) {
        .responsive-center {
            font-size: 90px; /* Fixe la taille maximale à 110px sur grand écran */
        }
    }
</style>
    @include('layouts.navbars.guest.navbar')
    <div class="container position-sticky z-index-sticky top-0">
        <div class="row">
            <div class="col-12">
            </div>
        </div>
    </div>
    <main class="main-content  mt-0">
        <section>
            <div class="page-header min-vh-100">
                <div class="container">
                    <h1 class="responsive-center1">Connexion</h1>
                    <br>

                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-7 d-flex flex-column mx-lg-0 mx-auto"></div>

                        <div class="col-xl-4 col-lg-4 col-md-7 d-flex flex-column mx-lg-0 mx-auto">
                            <div class="card card-plain" style="background-color:white">

                                <div class="card-body">
                                    <form role="form" method="POST" action="{{ route('login.perform') }}">
                                        @csrf
                                        @method('post')
                                        <div class="flex flex-col mb-3">
                                            <label>Email</label>
                                            <input style="font-size:16px;border: #DDD solid 1px; background-color:white;" placeholder="nom@domaine.com" maxlength="100" type="email" name="email" class="form-control form-control-lg" value="{{ old('email')}}" aria-label="Email">
                                            @error('email') <p class="text-danger text-xs pt-1"> {{$message}} </p>@enderror
                                        </div>
                                        <div class="flex flex-col mb-3">
                                        <label>Mot de passe</label>
                                        <input style="font-size:16px;border: #DDD solid 1px; background-color:white;" placeholder="******************" maxlength="100" type="password" name="password" class="form-control form-control-lg" aria-label="Password" >
                                        <input  type="text" name="device_token"  hidden id="deviceToken" value="">
                                            @error('password') <p class="text-danger text-xs pt-1"> {{$message}} </p>@enderror
                                        </div>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" name="remember" type="checkbox" id="rememberMe">
                                            <label class="form-check-label" for="rememberMe">Se souvenir de moi</label>
                                        </div>
                                        <div class="text-center">
                                            <button type="submit" class="btn btn-lg btn-primary btn-lg w-100 mt-4 mb-0" style="border: 1px solid black;">Se connecter</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="card-footer text-center pt-0 px-lg-2 px-1">
                                    <p class="mb-1 text-sm mx-auto">

                                        <u><a href="{{ route('reset-password') }}" class="text-primary text-gradient font-weight-bold">
                                            Mot de passe oublié ? </a></u>
                                    </p>
                                </div>
                                <div class="card-footer text-center pt-0 px-lg-2 px-1">
                                    <p class="mb-4 text-sm mx-auto">
                                    Vous n'avez pas de compte ?
                                        <a href="{{ route('register') }}" class="font-weight-bold"><b style="color:#114912;"> S'inscrire </b></a>
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
