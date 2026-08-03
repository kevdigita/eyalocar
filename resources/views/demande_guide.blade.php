@extends('arsha.app',['title' => "Nos guides"])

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
                <h5 style="font-family:'Ubuntu';">Voici les guides proposés pour votre demande.</h5>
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
    <h2 style="text-align:center; color:#114912;font-weight:bold;font-family:'Ubuntu'">Guides proposés</h2>
    </div>
    <div class="col-lg-3"></div>
    </div>
</div>
</div>
</section>


<section class="text" style="padding:0px;">

	<div class="container">

    @if(count($rrguides)<=0)
    <center><h3 style="font-family:'Ubuntu';padding:50px 0px 50px 0px">Pas de guide disponible pour cette demande!</h3></center>
    @endif

    <div class="row" style="padding:20px;">
		@foreach($rrguides as $c)

        <div class="col-lg-5 col-md-6" style="padding-bottom:50px;">
            <img src="/storage/app/public/Guide_{{$c->id}}/{{$c->guide_photo}}.jpg" class="d-block w-100" style="border-radius:20px;height:300px;">
		</div>
        <div class="col-lg-1" style="padding-bottom:50px;"></div>
        <div class="col-lg-6 col-md-6">

            <div style="border:1px solid #eee;padding:20px;
            ;margin-bottom:40px;background: linear-gradient(270deg, rgba(17, 73, 18, 0.3) 27%, rgba(41, 175, 43, 0.3) 68%);
             border-radius: 20px;height:300px">

                <div style="text-align:center"><h4 style="font-family:'Ubuntu';font-weight:600;">{{$c->guide_firstname}} {{$c->guide_lastname}}</h4></div>
                <strong>Langues : {{ implode(', ', json_decode($c->guide_languages ?? '[]', true) ?: []) }}</strong><br>
                <strong>Pays : {{$c->guide_country}} </strong> 			<br>

                <div style="text-align:right;">
                <a href="/formulaire-reservation-guide?rrguide_id={{$c->rrguide_id}}">
                    <button style="text-align:center; color:black; background-color:#F9A622 ; width:150px;height:30px; border-radius:5px;border:none;">
                    Réserver</button></a>
                </div>
            </div>

            </div>
		@endforeach
	</div>

    </div>

  </section>

@endsection
