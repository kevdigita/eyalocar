@extends('arsha.app',['title' => "Mes réservations"])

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
    <h2 style="text-align:center; color:#114912;font-weight:bold; font-family:'Ubuntu'">Mes réservations</h2>
    </div>
    <div class="col-lg-3"></div>

    </div>
</div>
</div>
</section>


<section class="text" style="padding:0px;">
	<div class="container">

    @if(count($bookings)<=0)
    <center><h3 style="font-family:'Ubuntu';padding:50px 0px 50px 0px">Aucune réservation n'a été trouvée!</h3></center>
    @endif

    <div class="row" style="padding:20px;">
		@foreach($bookings as $b)
        <div class="col-lg-5 col-md-6">
            <img src="/storage/app/public/Car_{{$b->car_id}}/<?php echo $b->car_exterior_img?>.jpg" style="border-radius:5px;height:300px;width:100%;">
        </div>
        <div class="col-lg-1" style="padding-bottom:50px;"></div>
        <div class="col-lg-6 col-md-6">
            <div style="border:1px solid #eee;padding:20px;
            ;margin-bottom:40px;background: linear-gradient(270deg, rgba(17, 73, 18, 0.3) 27%, rgba(41, 175, 43, 0.3) 68%);
             border-radius: 20px;height:300px">

                <div style="text-align:center"><h4 style="font-family:'Ubuntu';font-weight:600;">{{$b->category_name}}</h4></div>
                <strong>Trajet :</strong> {{$b->booking_circuit}} <br>
                <strong>Date de départ :</strong> {{$b->booking_de}}<br>
                <strong>Date d'arrivée :</strong> {{$b->booking_dd}} <br>
                <strong>Total :</strong> {{$b->booking_amount}} FCFA<br>
                <strong>Payé :</strong> {{$b->total_payments}} FCFA<br>
                <strong>Restant :</strong> {{$b->remaining_amount}} FCFA<br>

                @if($b->remaining_amount>0)
                <div style="text-align:right;">
                <a href="/payer?booking_id={{$b->id}}">
                    <button style="text-align:center; color:black; background-color:#F9A622 ; width:150px;height:30px; border-radius:5px;border:none;">
                    Payer le montant restant</button></a>
                </div>
                @endif

            </div>

        </div>
		@endforeach
	</div>

    </div>

  </section>



@endsection
