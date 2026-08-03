@extends('arsha.app',['title' => "Conducteurs"])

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
        background: rgba(0, 0, 0, 0.7); /* Noir avec une opacité de 50% */
        z-index: 1;
    }

        .banniere * {
        position: relative;
        z-index: 2; /* Le contenu de la section reste au-dessus de l'overlay */
    }
    /* Tab container */
    .tab {
      overflow: hidden;
      margin-top: 30px;
    }

    /* Style the buttons inside the tab */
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

    /* Change background color of buttons on hover */
    .tab button:hover {
      background-color: #ddd;
    }

    /* Create an active/current tab link */
    .tab button.active {
      border-top: 1px solid black;
      border-right: 1px solid black;
      border-left: 1px solid black;
      border-bottom: none;
      border-radius:10px 10px 0 0;          /* No border at the bottom */
    }

    /* Tab content */
    .tabcontent {
      display: none;
      padding: 6px 12px;
      border-top: none;
    }



  </style>


<section id="hero" class="banniere" style=" background-image:url('../arsha/assets/img/conducteur.png');
        background-repeat: no-repeat;
        background-size: cover;
        background-position:center;" class="d-flex align-items-center">
    <div class="container">
        <div class="row" style="color:white;padding-top:200px;">

            <div class="col-lg-6">
                <h5 style="font-family:'Ubuntu';">Besoin d'un conducteur professionnel?
                    Nous mettons  à votre disposition des conducteurs expérimentés et
                    courtois pour rendre votre voyage confortable et sans stress.
                    Que vous ayez besoin d'un conducteur pour une journée ou une semaine, nous avons ce qu'il vous faut.
                    Réservez un conducteur dès maintenant et profitez du trajet !</h5>

            </div>
            <div class="col-lg-2">

            </div>
            <div class="col-lg-4" style="color:white; text-align:right;">
                <h1 style="font-family:'Ubuntu';color:white; text-align:right;">Besoin d'un conducteur?</h1>
                <a href="https://play.google.com/store/apps/details?id=com.eyalocar" target="_blank">
                    <img style="width:40%;margin-bottom:10px" src="{{ asset('img') }}/playstore.png" alt="Get it on Google Play">
                </a>
                <a href="https://apps.apple.com/bj/app/eyalocar/id6463830690?l=fr-FR" target="_blank">
                <img style="width:40%;margin-bottom:10px" src="{{ asset('img') }}/appstore.png" alt="Download on the App Store">
                </a>
            </div>

        </div>
     <div>
     </div>
   </div>
   </section>




<section class="text" style="padding:0px;">
    <div class="tab container">
        <div class="row">
            <div class="col-lg-6" style="text-align:center">
                <button class="tablinks" style="width:100%" onclick="openTab(event, 'Rechercher')"><h3 style="font-weight:600;font-family:'Ubuntu';">Demander un conducteur</h3></button>
            </div>
            <div class="col-lg-6" style="text-align:center">
                <button class="tablinks" style="width:100%" onclick="openTab(event, 'Inscrire')"><h3 style="font-weight:600;font-family:'Ubuntu';">Demander à être conducteur</h3></button>
            </div>
        </div>
    </div>

	<div class="container tabcontent" id="Rechercher" class="tabcontent">
        <div class="single-feature">
            <style>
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

            .containera {
            border-radius: 5px;
            background-color: #f2f2f2;
            padding: 20px;
            }
            </style>
                <form action="/rechercher-conducteur" method="post" enctype="multipart/form-data" style="margin-top:50px;margin-bottom:100px">
                    @csrf

                    <div class="row">

                        <div class="col-lg-6">
                            <select name="tranche_age" required>
                                <option hidden selected disabled>Tranche d'âge</option>
                                <option value="25 ans - 35 ans">25 ans - 35 ans</option>
                                <option value="35 ans à 45 ans">35 ans à 45 ans</option>
                            </select>
                        </div>

                        <div class="col-lg-6">
                            <select name="permis" required>
                                <option hidden selected disabled>Type de permis</option>
                                <option value="Permis B">Permis B</option>
                                <option value="Permis C">Permis C</option>
                                <option value="Permis D">Permis D</option>
                            </select>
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
        </div>
    </div>

    <div class="container tabcontent" id="Inscrire" class="tabcontent">
        <div class="single-feature">
                <form action="/ajouter-conducteur" method="post" enctype="multipart/form-data" style="margin-top:50px;margin-bottom:100px">
                    @csrf

                    <div class="row">

                        <div class="col-lg-3">
                            <input required type="text" maxlength="100"  name="driver_lastname" placeholder="Nom">
                        </div>
                        <div class="col-lg-3">
                            <input required type="text" maxlength="100"  name="driver_firstname" placeholder="Prénom">
                        </div>
                        <div class="col-lg-3">
                            <select name="driver_type" required>
                                <option value="Permis B" selected >Permis B</option>
                                <option value="Permis C">Permis C</option>
                                <option value="Permis D">Permis D</option>
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <input required type="text" maxlength="100"  name="driver_city" placeholder="Ville">
                        </div>
                        <div class="col-lg-3">
                            <input required type="text" maxlength="100"  name="driver_address" placeholder="Adresse">
                        </div>
                        <div class="col-lg-3">
                            <input required type="text" maxlength="100"  name="driver_phone_number" placeholder="Téléphone">
                        </div>
                        <div class="col-lg-3">
                            <input required type="email" id="lname"  maxlength="100" name="driver_email" placeholder="E-mail">
                        </div>
                        <div class="col-lg-3">
                            <input required type="number" id="lname"   min="1900" max="{{ date("Y") }}" name="driver_year" placeholder="Année du  permis">
                        </div>
                        <div class="col-lg-4">
                            <label>Photo du CIP</label>
                            <input required type="file" name="driver_cip">
                        </div>
                        <div class="col-lg-4">
                            <label>Photo de profil</label>
                            <input required type="file" name="driver_photo">
                        </div>
                        <div class="col-lg-4">
                            <label>Photo du permis</label>
                            <input required type="file" name="driver_permis">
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
        </div>
    </div>

</section>
<script>
    function openTab(evt, tabName) {
      var i, tabcontent, tablinks;

      // Hide all tab content
      tabcontent = document.getElementsByClassName("tabcontent");
      for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
      }

      // Remove the active class from all tab buttons
      tablinks = document.getElementsByClassName("tablinks");
      for (i = 0; i < tablinks.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" active", "");
      }

      // Show the current tab and add the active class to the clicked button
      document.getElementById(tabName).style.display = "block";
      evt.currentTarget.className += " active";
    }

    // Open the default tab (Rechercher) when the page loads
    document.getElementsByClassName("tablinks")[0].click();
</script>
@endsection
