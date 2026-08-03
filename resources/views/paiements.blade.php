@extends('arsha.app',['title' => "Historique des paiements"])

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
    <h2 style="text-align:center; color:#114912;font-weight:bold; font-family:'Ubuntu'">Historique des paiements</h2>
    </div>
    <div class="col-lg-3"></div>

    </div>
</div>
</div>
</section>



<section class="text" style="padding:0px;">


	<div class="container">

    @if(count($payments)<=0)
    <center><h3>Aucun paiement n'a été trouvée!</h3></center>
    @endif

    <div class="row" style="padding:20px;">
		@foreach($payments as $p)
        <div class="col-lg-6 col-md-6">

		<div style="border:1px solid #eee;padding:20px;border-radius:10px;box-shadow: 4px 4px 4px rgba(0, 0, 0, 0.25);margin-bottom:40px;">

        <div class="row">
            <div class="col-lg-2 col-md-2">
                <!--IMAGE-->

                <img src="../arsha/assets/img/paiement.png" style="width:30px;padding-top:10px;">

            </div>
            <div class="col-lg-10 col-md-10">
                <div style="background-color:#114912; text-align:center;color:#F9A622;font-weight:bold;border-radius:0px 70px 0px 70px;">
                {{$p->payment_method}}
                </div> <br>
                <strong>Réservation N° :</strong> 			{{$p->payment_booking}} <br>
                <strong>Statut du  paiement :</strong> {{$p->payment_status}} <br>
                <strong>Réf :</strong> {{$p->payment_reference}}<br>
                <strong>Montant payé :</strong> {{$p->payment_amount}} FCFA<br>
                <strong>Date :</strong> {{$p->created_at}}

            </div>
        </div>




		</div>

		</div>
		@endforeach
	</div>

    </div>

  </section>

@endsection
