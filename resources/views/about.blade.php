@extends('arsha.app',['title' => "A Propos"])

@section('content')

<style>
    .about-section{
        background-image:url('../arsha/assets/img/about-hero.png');
        background-repeat: no-repeat;
        background-size: cover; 
        background-position:center;

        width:100%;
        height:500px; 
        z-index: 99;
  
    }

    .title-about{
        margin-top:200px;
        color:white;
        font-weight:700;
        font-size: 60px;
    }

</style>
<section class="about-section">
<div class="">
<div class="container">
    <p class="title-about">Notre <br>Identité</p>
</div>
</div>
</section>


<section class="text"> 
<!--<img src="{{ asset('arsha') }}/assets/img/homme.jpg" alt="" class="img-responsive img-tete">-->

    
	<div class="container">
        <div  class="row">
        <div class="pe col-lg-7" style="">
            <p class="page"><b>O'TRADE COMPANY</b> est une société spécialisée 
            dans la location de voiture (de moins de 5ans uniquement ) ; dans la mise à disposition de 
            conducteurs professionnels assurant votre aise totale ; puis dans la location de Camions . 
            Pour que vous puissiez circuler en toute quiétude et 
            tranquillité d'esprit tout en profitant des équipements de confort.<br><br>

                Aux propriétaires de véhicules : notre plateforme vous permet 
                d'ajouter gratuitement votre véhicule à notre flotte en toute 
                sécurité et quiétude depuis votre emplacement ce qui vous permettra
                de gagner des marchés de location.<br><br>


                Nous disposons de même des services gratuits comme tels que nos alertes aux réabonnement. 
                Renseignez juste le formulaire et recevez à l'arrivée à terme de vos abonnements 
                (visites techniques et assurances) des rappels aux réabonnements 
                selon une fréquence de 30, 15 et 3 derniers jours.<br>
            </p>
        </div>
	

	    <div id="im-text" class="col-lg-5">
		<img src="{{ asset('arsha') }}/assets/img/femme.jpg" class="ifemme">
        </div>
        </div>
    </div>
	
  </section>
 
@endsection
