@extends('arsha.app',['title' => "Demandes de guides"])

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

</style>
<section id="hero" class="banniere" style=" background-image:url('../arsha/assets/img/demande1.png');
        background-repeat: no-repeat;
        background-size: cover;
        background-position:center;" class="d-flex align-items-center">
    <div class="container">
        <div class="row" style="color:white;padding-top:200px;">
            <div class="col-lg-8">
                <h5 style="font-family:'Ubuntu';">Retrouvez ici l'historique de vos demandes de guides touristiques.</h5>
            </div>
            <div class="col-lg-4" style="color:white; text-align:right;">
                <h1 style="font-family:'Ubuntu';color:white; text-align:right;">Vos guides</h1>
            </div>
        </div>
    </div>
   </section>
<section class="alerte-section">
<div class="">
<div class="container">
<div class="row" style="padding-top:60px">
    <div class="col-lg-3"></div>
    <div class="col-lg-6">
    <h2 style="text-align:center; color:#114912;font-weight:bold; font-family:'Ubuntu'">Vos demandes de guides</h2>
    </div>
    <div class="col-lg-3"></div>
    </div>
</div>
</div>
</section>


<section class="text" style="padding:0px;">

	<div class="container">

    <div class="row" style="padding:20px;">
		@foreach($requestguides as $c)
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

			<strong>Destination :</strong> {{$c->country}}@if($c->city), {{$c->city}}@endif <br>
			<strong>Langue :</strong> {{$c->language}}<br>
			<strong>Date :</strong> {{$c->created_at}} <br><br>

			<div style="text-align:center;">
            <a href="/demande-guide?request_id={{$c->id}}">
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
