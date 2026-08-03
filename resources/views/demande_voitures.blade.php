@extends('arsha.app',['title' => "Demandes de voitures"])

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

</style>
<section id="hero" class="banniere" style=" background-image:url('../arsha/assets/img/demande1.png');
        background-repeat: no-repeat;
        background-size: cover;
        background-position:center;" class="d-flex align-items-center">
    <div class="container">
        <div class="row" style="color:white;padding-top:200px;">

            <div class="col-lg-6">
                <h5 style="font-family:'Ubuntu';">Prêt à prendre la route ?
                    Choisissez parmi notre flotte de véhicules bien entretenus et récents.
                    Avec EYALOCAR, profitez d'une expérience de location fluide et sans tracas.
                    Réservez votre véhicule dès maintenant et partez en toute confiance !</h5>

            </div>
            <div class="col-lg-2">

            </div>
            <div class="col-lg-4" style="color:white; text-align:right;">
                <h1 style="font-family:'Ubuntu';color:white; text-align:right;">Roulez comme vous voulez</h1>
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
<section class="alerte-section">
<div class="">
<div class="container">
<div class="row" style="padding-top:60px">
    <div class="col-lg-3"></div>

    <div class="col-lg-6">
    <h2 style="text-align:center; color:#114912;font-weight:bold; font-family:'Ubuntu'">Vos demandes de voitures</h2>
    </div>
    <div class="col-lg-3"></div>

    </div>
</div>
</div>
</section>


<section class="text" style="padding:0px;">


	<div class="container">

    <div class="row" style="padding:20px;">
		@foreach($requestcars as $c)
        <div class="col-lg-4 col-md-6">

		<div style="border:1px solid #eee;padding:20px;border-radius:10px;
        ;margin-bottom:40px;
  background: linear-gradient(270deg, rgba(17, 73, 18, 0.3) 27%, rgba(41, 175, 43, 0.3) 68%);
  border-radius: 20px;">
		@if($c->status == "Pending")
		<h6 style="color:black; font-weight:600;text-align:center;font-family:'Ubuntu'">DEMANDE EN COURS DE TRAITEMENT</h6>
		@elseif($c->status == "Not available")
		<h6 style="color:red;font-weight:600;text-align:center;font-family:'Ubuntu'">DEMANDE TRAITEE</h6>
		@elseif($c->status == "Treated")
		<h6 style="color:#114912;font-weight:600;text-align:center;font-family:'Ubuntu'">DEMANDE TRAITEE</h6>
		@endif


			<strong>Année minimum :</strong> 			{{$c->year_minimum}} <br>
			<strong>Année maximum :</strong> {{$c->year_maximum}} <br>
			<strong>Budget :</strong> {{$c->budget}} FCFA<br>
			<strong>Date :</strong> {{$c->created_at}} <br><br>

			<div style="text-align:right;">
            <a href="/demande-voiture?request_id={{$c->id}}">
                <button style="text-align:center; color:black; background-color:#F9A622 ; width:150px;height:30px; border-radius:5px;border:none;">
				<i class="fa fa-eye" aria-hidden="true"></i> Voir plus</button></a>
		    </div>
		</div>

		</div>
		@endforeach
	</div>

    </div>

  </section>

@endsection
