@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Formulaire guide'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Formulaire guide'])

    <?php
        $selectedLanguages = json_decode($c->guide_languages ?? '[]', true) ?: [];
        $selectedSpecialties = json_decode($c->guide_specialties ?? '[]', true) ?: [];
        $selectedServices = json_decode($c->guide_services ?? '[]', true) ?: [];
        $selectedCities = json_decode($c->guide_cities ?? '[]', true) ?: [];
        $selectedSites = json_decode($c->guide_tourist_sites ?? '[]', true) ?: [];
    ?>

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <form role="form" method="POST" action="{{ route('guides.update') }}" enctype="multipart/form-data">
                        @csrf
                        <input name="id" style="display:none;" value="{{$c->id}}">
                        <div class="card-header pb-0">
                            <div class="d-flex align-items-center">
                                <p class="mb-0">Editer un guide</p>
                                <button type="submit" class="btn btn-primary btn-sm ms-auto">Mettre à jour</button>
                            </div>
                        </div>
                        <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label>Nom du guide</label>
                                <input value="{{$c->guide_lastname}}" maxlength="100" type="text" required name="guide_lastname" class="form-control">
                            </div>

                            <div class="form-group col-md-4">
                                <label>Prénoms du guide</label>
                                <input value="{{$c->guide_firstname}}" maxlength="100" type="text" required name="guide_firstname" class="form-control">
                            </div>

                            <div class="form-group col-md-4">
                                <label>Sexe</label>
                                <select class="form-control" name="guide_gender" required>
                                    <option value="male" @selected($c->guide_gender=='male')>Homme</option>
                                    <option value="female" @selected($c->guide_gender=='female')>Femme</option>
                                </select>
                            </div>

                            <div class="form-group col-md-4">
                                <label>Âge</label>
                                <input value="{{$c->guide_age}}" min="18" max="100" type="number" required name="guide_age" class="form-control">
                            </div>

                            <div class="form-group col-md-4">
                                <label>Nationalité</label>
                                <input value="{{$c->guide_nationality}}" maxlength="100" type="text" required name="guide_nationality" class="form-control">
                            </div>

                            <div class="form-group col-md-4">
                                <label>Pays de résidence</label>
                                <input value="{{$c->guide_country}}" maxlength="100" type="text" required name="guide_country" class="form-control">
                            </div>

                            <div class="form-group col-md-4">
                                <label>Adresse e-mail</label>
                                <input value="{{$c->guide_email}}" maxlength="100" type="email" required name="guide_email" class="form-control">
                            </div>

                            <div class="form-group col-md-4">
                                <label>Numéro WhatsApp</label>
                                <input value="{{$c->guide_whatsapp}}" maxlength="100" type="tel" required name="guide_whatsapp" class="form-control">
                            </div>

                            <div class="form-group col-md-4">
                                <label>Nombre d'années d'expérience</label>
                                <input value="{{$c->guide_experience_years}}" min="0" max="60" type="number" required name="guide_experience_years" class="form-control">
                            </div>

                            <div class="form-group col-md-12">
                                <label>Biographie / présentation</label>
                                <textarea name="guide_bio" class="form-control" rows="4">{{$c->guide_bio}}</textarea>
                            </div>

                            <div class="form-group col-md-12">
                                <label>Langues parlées</label><br>
                                @foreach(['fr' => 'Français','en' => 'Anglais','ar' => 'Arabe','es' => 'Espagnol','zh' => 'Chinois','de' => 'Allemand'] as $code => $label)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="guide_languages[]" value="{{$code}}" id="lang_{{$code}}" @checked(in_array($code,$selectedLanguages))>
                                    <label class="form-check-label" for="lang_{{$code}}">{{$label}}</label>
                                </div>
                                @endforeach
                            </div>

                            <div class="form-group col-md-12">
                                <label>Spécialités</label><br>
                                @foreach(['culture' => 'Culture','safari' => 'Safari','gastronomie' => 'Gastronomie','randonnee' => 'Randonnée','histoire' => 'Histoire','affaires' => 'Affaires'] as $code => $label)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="guide_specialties[]" value="{{$code}}" id="spec_{{$code}}" @checked(in_array($code,$selectedSpecialties))>
                                    <label class="form-check-label" for="spec_{{$code}}">{{$label}}</label>
                                </div>
                                @endforeach
                            </div>

                            <div class="form-group col-md-12">
                                <label>Services proposés</label><br>
                                @foreach(['guide_prive' => 'Guide privé','guide_groupe' => 'Guide de groupe','chauffeur_guide' => 'Chauffeur-guide','traduction' => 'Traduction','assistance_aeroport' => 'Assistance à l\'aéroport','organisation_circuits' => 'Organisation de circuits','reservation_hotels' => 'Réservation d\'hôtels','transport' => 'Transport'] as $code => $label)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="guide_services[]" value="{{$code}}" id="serv_{{$code}}" @checked(in_array($code,$selectedServices))>
                                    <label class="form-check-label" for="serv_{{$code}}">{{$label}}</label>
                                </div>
                                @endforeach
                            </div>

                            <div class="form-group col-md-6">
                                <label>Départements / villes d'intervention</label>
                                <input type="text" value="{{implode(', ', $selectedCities)}}" name="guide_cities" class="form-control" placeholder="Séparés par une virgule">
                            </div>

                            <div class="form-group col-md-6">
                                <label>Sites touristiques couverts</label>
                                <input type="text" value="{{implode(', ', $selectedSites)}}" name="guide_tourist_sites" class="form-control" placeholder="Séparés par une virgule">
                            </div>

                            <div class="form-group col-md-4">
                                <label>Tarif (par jour)</label>
                                <input value="{{$c->guide_rate}}" min="0" type="number" step="0.01" name="guide_rate" class="form-control">
                            </div>

                            <div class="form-group col-md-4">
                                <label>Disponibilité</label>
                                <input value="{{$c->guide_availability}}" type="text" name="guide_availability" class="form-control" placeholder="Ex: Disponible">
                            </div>

                            <div class="form-group col-md-4">
                                <label class="d-block">Diplômes ou certifications</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="guide_has_certification" value="1" id="has_cert" @checked($c->guide_has_certification)>
                                    <label class="form-check-label" for="has_cert">Le guide possède un diplôme/certification</label>
                                </div>
                            </div>

                        </div>

                        <hr>
                        <p style="color:red;"><b>NB:</b>Uploadez des images de 5Mo au plus!</p>

                        <div class="row">
                            <div class="form-group col-md-6">
                                <label>Photo de profil</label>
                                <input type="file" name="guide_photo" class="form-control btn btn-outline-success">
                            </div>
                            <div class="form-group col-md-6">
                                <label>Diplôme / certification (optionnel)</label>
                                <input type="file" name="guide_certification_file" class="form-control btn btn-outline-success">
                            </div>
                        </div>

                        </div>
                    </form>
                </div>
            </div>

        </div>
        @include('layouts.footers.auth.footer')
    </div>
@endsection
