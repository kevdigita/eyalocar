@extends('arsha.app',['title' => "Guides touristiques"])
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

@section('content')

<style>
    .banniere::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 80vh;
        margin-top: 40px;
        background: rgba(0, 0, 0, 0.7);
        z-index: 1;
    }

    .banniere * {
        position: relative;
        z-index: 2;
    }

    .tab {
      overflow: hidden;
      margin-top: 30px;
    }

    .tab button {
      background-color: inherit;
      float: left;
      border: none;
      outline: none;
      cursor: pointer;
      padding: 14px 16px;
      transition: 0.3s;
      border-bottom: 1px solid black;
      border-top: none;
      border-right: none;
      border-left: none;
    }

    .tab button:hover {
      background-color: #ddd;
    }

    .tab button.active {
      border-top: 1px solid black;
      border-right: 1px solid black;
      border-left: 1px solid black;
      border-bottom: none;
      border-radius:10px 10px 0 0;
    }

    .tabcontent {
      display: none;
      padding: 6px 12px;
      border-top: none;
    }

    input, select {
    width: 100%;
    padding: 12px;
    padding-left:2px;
    border: none;
    border-bottom: 1px solid #114912;
    margin-top: 6px;
    margin-bottom: 16px;
    resize: vertical;
    }

    label{
    font-weight:bold;
    }

    .select2-container {
        width: 100% !important;
        margin-top: 6px;
        margin-bottom: 16px;
    }
    .select2-container--default .select2-selection--multiple {
        border: none;
        border-bottom: 1px solid #114912;
        border-radius: 0;
        min-height: 44px;
    }
    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-bottom: 1px solid #114912;
    }
  </style>


<section id="hero" class="banniere" style=" background-image:url('../arsha/assets/img/conducteur.png');
        background-repeat: no-repeat;
        background-size: cover;
        background-position:center;" class="d-flex align-items-center">
    <div class="container">
        <div class="row" style="color:white;padding-top:200px;">
            <div class="col-lg-8">
                <h5 style="font-family:'Ubuntu';">Besoin d'un guide touristique professionnel?
                    Nous mettons à votre disposition des guides expérimentés, parlant plusieurs langues,
                    pour vous faire découvrir les plus beaux sites touristiques.
                    Réservez un guide dès maintenant et profitez du voyage !</h5>
            </div>
            <div class="col-lg-4" style="color:white; text-align:right;">
                <h1 style="font-family:'Ubuntu';color:white; text-align:right;">Besoin d'un guide?</h1>
            </div>
        </div>
    </div>
</section>

<section class="text" style="padding:0px;">

    @if(isset($success))
    <div class="container"><p style="color:green;text-align:center;margin-top:20px;">{{$success}}</p></div>
    @endif
    @if(isset($err))
    <div class="container"><p style="color:red;text-align:center;margin-top:20px;">{{$err}}</p></div>
    @endif

    <div class="tab container">
        <div class="row">
            <div class="col-lg-6" style="text-align:center">
                <button class="tablinks" style="width:100%" onclick="openTab(event, 'Rechercher')"><h3 style="font-weight:600;font-family:'Ubuntu';">Demander un guide</h3></button>
            </div>
            <div class="col-lg-6" style="text-align:center">
                <button class="tablinks" style="width:100%" onclick="openTab(event, 'Inscrire')"><h3 style="font-weight:600;font-family:'Ubuntu';">Demander à être guide</h3></button>
            </div>
        </div>
    </div>

	<div class="container tabcontent" id="Rechercher" class="tabcontent">
        <div class="single-feature">
                <form action="/rechercher-guide" method="post" style="margin-top:50px;margin-bottom:100px">
                    @csrf

                    <div class="row">
                        <div class="col-lg-6">
                            <input required type="text" maxlength="100" name="country" placeholder="Pays">
                        </div>
                        <div class="col-lg-6">
                            <input type="text" maxlength="100" name="city" placeholder="Ville">
                        </div>
                        <div class="col-lg-6">
                            <input type="text" maxlength="150" name="tourist_site" placeholder="Site touristique">
                        </div>
                        <div class="col-lg-6">
                            <select name="language">
                                <option hidden selected disabled>Langue souhaitée</option>
                                <option value="fr">Français</option>
                                <option value="en">Anglais</option>
                                <option value="ar">Arabe</option>
                                <option value="es">Espagnol</option>
                                <option value="zh">Chinois</option>
                                <option value="de">Allemand</option>
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <input type="text" maxlength="100" name="guide_nationality" placeholder="Nationalité du guide souhaitée">
                        </div>
                        <div class="col-lg-6">
                            <select name="service_type">
                                <option hidden selected disabled>Type de service</option>
                                <option value="guide_prive">Guide privé</option>
                                <option value="guide_groupe">Guide de groupe</option>
                                <option value="chauffeur_guide">Chauffeur-guide</option>
                                <option value="traduction">Traduction</option>
                                <option value="assistance_aeroport">Assistance à l'aéroport</option>
                                <option value="organisation_circuits">Organisation de circuits</option>
                                <option value="reservation_hotels">Réservation d'hôtels</option>
                                <option value="transport">Transport</option>
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <input type="number" min="0" max="60" name="experience_min" placeholder="Expérience minimum (années)">
                        </div>

                        <div class="col-lg-4">
                        </div>
                        <div class="col-lg-4">
                            <input type="submit" class="button-link" value="Rechercher">
                        </div>
                </div>
                </form>
                </div>
            </div>
        </div>

    <div class="container tabcontent" id="Inscrire" class="tabcontent">
        <div class="single-feature">
                <form action="/ajouter-guide" method="post" enctype="multipart/form-data" style="margin-top:50px;margin-bottom:100px">
                    @csrf

                    <div class="row">
                        <div class="col-lg-3">
                            <input required type="text" maxlength="100" name="guide_lastname" placeholder="Nom">
                        </div>
                        <div class="col-lg-3">
                            <input required type="text" maxlength="100" name="guide_firstname" placeholder="Prénom">
                        </div>
                        <div class="col-lg-3">
                            <select name="guide_gender" required>
                                <option hidden selected disabled>Sexe</option>
                                <option value="male">Homme</option>
                                <option value="female">Femme</option>
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <input required type="number" min="18" max="100" name="guide_age" placeholder="Âge">
                        </div>
                        <div class="col-lg-3">
                            <input required type="text" maxlength="100" name="guide_nationality" placeholder="Nationalité">
                        </div>
                        <div class="col-lg-3">
                            <input required type="text" maxlength="100" name="guide_country" placeholder="Pays de résidence">
                        </div>
                        <div class="col-lg-3">
                            <input required type="email" maxlength="100" name="guide_email" placeholder="E-mail">
                        </div>
                        <div class="col-lg-3">
                            <input required type="tel" maxlength="100" name="guide_whatsapp" placeholder="Numéro WhatsApp">
                        </div>
                        <div class="col-lg-3">
                            <input required type="number" min="0" max="60" name="guide_experience_years" placeholder="Années d'expérience">
                        </div>
                        <div class="col-lg-9">
                            <input type="text" maxlength="255" name="guide_bio" placeholder="Présentation / biographie">
                        </div>

                        <div class="col-lg-4">
                            <label>Langues parlées</label>
                            <select name="guide_languages[]" class="guide-select2" multiple data-placeholder="Choisir les langues...">
                                @foreach(['fr' => 'Français','en' => 'Anglais','ar' => 'Arabe','es' => 'Espagnol','zh' => 'Chinois','de' => 'Allemand'] as $code => $lbl)
                                <option value="{{$code}}">{{$lbl}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-4">
                            <label>Spécialités</label>
                            <select name="guide_specialties[]" class="guide-select2" multiple data-placeholder="Choisir les spécialités...">
                                @foreach(['culture' => 'Culture','safari' => 'Safari','gastronomie' => 'Gastronomie','randonnee' => 'Randonnée','histoire' => 'Histoire','affaires' => 'Affaires'] as $code => $lbl)
                                <option value="{{$code}}">{{$lbl}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-4">
                            <label>Services proposés</label>
                            <select name="guide_services[]" class="guide-select2" multiple data-placeholder="Choisir les services...">
                                @foreach(['guide_prive' => 'Guide privé','guide_groupe' => 'Guide de groupe','chauffeur_guide' => 'Chauffeur-guide','traduction' => 'Traduction','assistance_aeroport' => 'Assistance à l\'aéroport','organisation_circuits' => 'Organisation de circuits','reservation_hotels' => 'Réservation d\'hôtels','transport' => 'Transport'] as $code => $lbl)
                                <option value="{{$code}}">{{$lbl}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-6">
                            <input type="text" name="guide_cities" placeholder="Départements/villes d'intervention (séparés par une virgule)">
                        </div>
                        <div class="col-lg-6">
                            <input type="text" name="guide_tourist_sites" placeholder="Sites touristiques couverts (séparés par une virgule)">
                        </div>
                        <div class="col-lg-4">
                            <input type="number" min="0" step="0.01" name="guide_rate" placeholder="Tarif (par jour)">
                        </div>
                        <div class="col-lg-4">
                            <input type="text" name="guide_availability" placeholder="Disponibilité">
                        </div>
                        <div class="col-lg-4">
                            <label style="font-weight:normal;">
                                <input type="checkbox" style="width:auto;" name="guide_has_certification" value="1"> Je possède un diplôme/certification
                            </label>
                        </div>

                        <div class="col-lg-4">
                            <label>Photo de profil</label>
                            <input required type="file" name="guide_photo">
                        </div>
                        <div class="col-lg-4">
                            <label>Diplôme / certification (optionnel)</label>
                            <input type="file" name="guide_certification_file">
                        </div>
                        <div class="col-lg-4">
                        </div>
                        <div class="col-lg-4">
                            <input type="submit" class="button-link" value="Envoyer">
                        </div>
                </div>
                </form>
                </div>
            </div>
        </div>

</section>
<script>
    function openTab(evt, tabName) {
      var i, tabcontent, tablinks;

      tabcontent = document.getElementsByClassName("tabcontent");
      for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
      }

      tablinks = document.getElementsByClassName("tablinks");
      for (i = 0; i < tablinks.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" active", "");
      }

      document.getElementById(tabName).style.display = "block";
      evt.currentTarget.className += " active";
    }

    document.getElementsByClassName("tablinks")[0].click();

    $(document).ready(function () {
        $('.guide-select2').select2({
            width: '100%',
            language: {
                noResults: function () { return "Aucun résultat trouvé"; }
            }
        });
    });
</script>
@endsection
