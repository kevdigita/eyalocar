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
        font-size:16px;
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
                    <br><br>
                    <h1 class="responsive-center1">Enregistrez-vous</h1>
                    <br>
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-9 d-flex flex-column mx-lg-0 mx-auto">
                            <div class="card card-plain" style="background-color:white">

                                <div class="card-body">
                                <form method="POST" action="{{ route('register.perform') }}">
                                @csrf
                                <div class="flex flex-col mb-3">
                                <div class="form-group" style="display:none;">
                                    <select type="text" name="choix" class="form-control"  aria-label=""  required>
                                    <!--    <option selected="true" disabled="disabled">Sélectionnez votre rôle sur la plateforme...</option>
                                        <option value="1">Louer les véhicules</option> -->
                                        <option value="2">Louer les véhicules & Mettre mon véhicule en location</option>

                                    </select>
                                </div>
                                </div>


                                <div class="row">

                                {{-- <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Nom d'utilisateur *</label>
                                        <input placeholder="nom@domaine.com" style="font-size:16px;border: #DDD solid 1px; background-color:white;" class="form-control" type="text" name="username"  value="">
                                    </div>
                                </div> --}}
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Email *</label>
                                        <input placeholder="nom@domaine.com" style="font-size:16px;border: #DDD solid 1px; background-color:white;" class="form-control" type="email" name="email" value="">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Mot de passe *</label>
                                        <input placeholder="**********" style="font-size:16px;border: #DDD solid 1px; background-color:white;" minlength="8" maxlength="25" class="form-control" type="password" name="password" value="" required>
                                    </div>
                                </div>


                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Prénoms *</label>
                                        <input placeholder="Benji" style="font-size:16px;border: #DDD solid 1px; background-color:white;" class="form-control" type="text" name="firstname"  value="">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Nom *</label>
                                        <input placeholder="DIABATE" style="font-size:16px;border: #DDD solid 1px; background-color:white;" class="form-control" type="text" name="lastname" value="">
                                    </div>
                                </div>


                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Ville *</label>
                                        <input placeholder="Cotonou" style="font-size:16px;border: #DDD solid 1px; background-color:white;" class="form-control" type="text" name="city" value="" required>
                                    </div>
                                </div>


                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Adresse *</label>
                                        <input placeholder="Boulevard de la Marina" style="font-size:16px;border: #DDD solid 1px; background-color:white;" class="form-control" type="text" name="address"
                                            value="" required>
                                    </div>
                                </div>
                                {{-- <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Type d'identité *</label>
                                        <select style="font-size:16px;border: #DDD solid 1px; background-color:white;" class="form-control" type="text" name="type_identifier" required>
                                            <option value="NPI" >NPI</option>
                                            <option value="IFU" >IFU</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Numéro d'identité *</label>
                                        <input placeholder="123456789" style="font-size:16px;border: #DDD solid 1px; background-color:white;" class="form-control" type="text" name="identifier" value="" required>
                                    </div>
                                </div>--}}
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Numéro de téléphone *</label>
                                        <input placeholder="+229 97000000" style="font-size:16px;border: #DDD solid 1px; background-color:white;" class="form-control" type="text" name="phone_number" value="" required>
                                    </div>
                                </div>


                                {{-- <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="example-text-input" class="form-control-label">Biographie</label>
                                        <input placeholder="Touriste ..." style="font-size:16px;border: #DDD solid 1px; background-color:white;" class="form-control" type="text" name="about"
                                            value="">
                                    </div>
                                </div> --}}
                            </div>

                                <div class="form-check form-check-info text-start">
                                    <input class="form-check-input" type="checkbox" name="terms" id="flexCheckDefault" required>
                                    <label class="form-check-label" for="flexCheckDefault">
                                        J'adhère à la  <a href="/politique-de-confidentialite" class="text-dark font-weight-bolder">Politique de confidentialité</a>
                                    </label>
                                    @error('terms') <p class='text-danger text-xs'> {{ $message }} </p> @enderror
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-lg btn-primary btn-lg w-100 mt-4 mb-0" style="border: 1px solid black;">Register</button>
                                </div>
                                <p class="text-sm mt-3 text-center mb-0">Vous avez déjà un compte? <a href="{{ route('login') }}"
                                        class="text-dark font-weight-bolder"><b style="color:#114912;">Se connecter</b></a></p>
                            </form>
                                </div>


                            </div>
                        </div>

                        <div class="col-2 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 end-0 text-center justify-content-center flex-column">
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
