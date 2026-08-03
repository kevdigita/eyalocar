@extends('otrade.app',['title' => "A Propos"])

@section('content')
     <!-- start banner Area -->
			<section class="banner-area relative" id="home">	
				<div class="overlay overlay-bg"></div>
				<div class="container">
					<div class="row d-flex align-items-center justify-content-center">
						<div class="about-content col-lg-12">
							<h2 class="text-white">
								A Propos				
							</h2>	
							<p class="text-white link-nav"><a href="/">Home </a>  <span class="lnr lnr-arrow-right"></span>  <a href="#"> A Propos</a></p>
						</div>											
					</div>
				</div>
			</section>
			<!-- End banner Area -->	
			<br>
			<!-- Start home-about Area -->
			<section class="home-about-area" id="about">
				<div class="container-fluid">				
					<div class="row justify-content-center align-items-center">
						
						<div class="col-lg-6 no-padding home-about-right">
							<p>
								<span>Qui sommes-nous</span>
							</p>
							
							<P>O'TRADE COMPANY est une agence spécialisée dans la location de véhicules et de poids lourds.</P>
							
                            <p>Aux propriétaires de véhicules : la plateforme vous permet   d'ajouter gratuitement votre 
                            véhicule à notre flotte en toute sécurité et quiétude depuis votre emplacement ce qui vous 
                            permettra de gagner des marchés de location.</p><br>

                            <p>Nous disposons ègalement des services gratuits comme les alertes rappels  Renseignez juste 
                            le formulaire et recevez à l'expiration de vos abonnements (visites techniques et assurances) 
                            des rappels  selon une fréquence de 15 ,5et 3 derniers jours.</p>
                            
						</div>
						<div class="col-lg-6 no-padding home-about-right">
							<p>
								<span>Que faisons nous</span>
							</p>
							
							<p>
								<ul>
								<li> -- Locations de voitures</li>
								<li> -- Suivi de chantier</li>									
								</ul>

							
							</p>
						</div>
					</div>
				</div>	
			</section>
@endsection
