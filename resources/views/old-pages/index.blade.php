@extends('otrade.app',['title' => "Home"])

@section('content')
     <!-- start banner Area 
			<section class="banner-area relative" id="home">
				<div class="overlay overlay-bg"></div>	
				<div class="container">
					<div class="row fullscreen d-flex align-items-center justify-content-center">
						<div class="banner-content col-lg-12 col-md-6 ">
							<h6 class="text-white ">! A la bonne place au bon prix !</h6>
							<h2 class="text-white text-uppercase">
							O'TRADE COMPANY
							</h2>
							<p class="pt-20 pb-20 text-white">
                               Bienvenue sur notre plateforme de réservation et de mise  à disposition de véhicule  de tout genre.							</p>
							<a href="/cars" class="primary-btn text-uppercase">Demander un devis</a>
							<br><br>
							<a href="/add-cars" class="primary-btn text-uppercase">Ajoutez votre véhicule à la flotte</a>

						</div>
																
					</div>
				</div>					
			</section>
			 End banner Area -->
			 
			 <section class="banner-area relative" id="home">	
				<div class="overlay overlay-bg"></div>
				<div class="container">
					<div class="row d-flex align-items-center justify-content-center">
						<div class="about-content col-lg-12">
						    <br>
						    <h5 class="text-white ">A la bonne place! Au bon prix!</h5>
						    <br>

							<h2 class="text-white">
								O'TRADE COMPANY			
							</h2>	<br>
							<p class="pt-20 pb-20 text-white">
                               <!--Bienvenue sur notre plateforme de réservation et de mise  à disposition de véhicule  de tout genre. <br>	<br>							
							   Nous mettons à votre disposition <b>Alerte Assurance / Visite technique</b>. Des outils d'aide au 
								rappel pour vous aider à vous rappeler de votre renouvellement et de l'arrivée à 
								terme/expiration de vos assurances et visites techniques.-->
							</p>
							
							<style>
							    @media screen and (max-width: 480px) {
							        #buty{
							            width:90%;
							        }
							    }
							    
							    @media screen and (min-width: 700px) {
							        #home{
                                        min-height:100vh;
                                    }
							    }
							</style>
							
							
                               
                            <div class="row">
                            <div class="col-lg-3" style="margin-top:15px;">
							<a href="/cars" class="primary-btn text-uppercase" id="buty">Réserver un véhicule</a>
							</div>
                            <div class="col-lg-3" style="margin-top:15px;">
							<a href="/add-cars" class="primary-btn text-uppercase" id="buty">Ajoutez votre véhicule</a>
							</div>
                            <div class="col-lg-3" style="margin-top:15px;">
							<a href="/otrade-alerte-assurance" class="primary-btn text-uppercase" id="buty">Alerte Assurance</a>
							</div>
							
							<div class="col-lg-3" style="margin-top:15px;">
							<a href="/otrade-alerte-visite" class="primary-btn text-uppercase" id="buty">Alerte Visite technique</a>
							</div>
							
							</div>
						</div>											
					</div>
				</div>
			</section>

			<!-- Start feature Area 
			<section class="feature-area section-gap" id="service">
				<div class="container">
					<div class="row d-flex justify-content-center">
						<div class="col-md-8 pb-40 header-text">
							<h1>Quels services nous offrons à nos clients</h1>
							<p>
							Nous sommes extrêmement amoureux du système écologique qui laisse à nos clients des souvenirs fascinants de leurs rencontres avec nous.
							</p>
						</div>
					</div>
					<div class="row">
						<div class="col-lg-6 col-md-6">
							<div class="single-feature">
								<h4><span class="lnr lnr-user"></span>Location de voiture</h4>
								<p>
								La location de voitures est notre travail principal ici à l'agence de location de voitures OTRADE COMPANY et nous avons perfectionné nos compétences au fil des ans, ce qui rend nos clients pleinement satisfaits car nous avons résolu leur mystère de voyage.								
							   </p>
							</div>
						</div>
						<div class="col-lg-6 col-md-6">
							<div class="single-feature">
								<h4><span class="lnr lnr-license"></span>Suivi de chantier</h4>
								<p>
								Comme pour la gestion d'un projet, le suivi de chantier réunit toutes les activités qui visent à assurer le bon déroulement des travaux tout au long de leur réalisation.
								</p>								
							</div>
						</div>
						
					</div>
				</div>	
			</section>
			 End feature Area -->		

			<!-- Start home-about Area -->
			<section class="home-about-area" id="about">
				<div class="container">				
					<div class="row justify-content-center align-items-center">
						<div class="col-lg-6 no-padding home-about-left">
							<img class="img-fluid" src="{{asset('otrade')}}/img/about-img.jpg" alt="">
						</div>
						<div class="col-lg-6 no-padding home-about-right">
							<br><h3>A propos : <br><br></h3>
							
							<P>O'TRADE COMPANY est une agence spécialisée dans la location de véhicules et de poids lourds.</P>
							
                            <p>Aux propriétaires de véhicules : la plateforme vous permet   d'ajouter gratuitement votre 
                            véhicule à notre flotte en toute sécurité et quiétude depuis votre emplacement ce qui vous 
                            permettra de gagner des marchés de location.</p><br>

                            <p>Nous disposons ègalement des services gratuits comme les alertes rappels  Renseignez juste 
                            le formulaire et recevez à l'expiration de vos abonnements (visites techniques et assurances) 
                            des rappels  selon une fréquence de 15 ,5et 3 derniers jours.</p>
							
							
                            
                            
						<!--	Nous mettons des véhicules de hautes gamme à votre disposition afin que vous 
							puissiez effectuer vos différents déplacements et ce, avec tout le confort nécessaire.
							</p>
							<a class="text-uppercase primary-btn" href="/cars">Réserver un véhicule</a>
							<br><br>
							<a class="text-uppercase primary-btn" href="/add-cars">Ajoutez votre véhicule à la flotte</a>-->
						</div>
					</div>
					<br>
					<div class="row">
					<center>
					<h1>Nos partenaires</h1><br>

                    @for($i = 1; $i <= 15; $i += 1):
					<img src="/img/{{$i}}.jpeg" style="width:100px;">
					@endfor
					</center>

					</div>
				</div>	
			</section>
			<!-- End home-about Area -->	

			<!-- Start reviews Area -->
			<section class="reviews-area section-gap" id="review">
				<div class="container">
					<div class="row d-flex justify-content-center">
						<div class="col-md-8 pb-40 header-text text-center">
							<h1>Quelques réactions</h1>
							
						</div>
					</div>		
					<!--Display Core testimonials-->			
					<div class="row">
							
						<!--Get remaining testimonials from database-->
						@foreach($fb as $f)

						<div class="col-lg-4 col-md-6">
							<div class="single-review">
								<h4>{{$f->firstname}} {{$f->lastname}}</h4>
								<p>
                                {{$f->feedback_content}}
								</p>
								<div class="star">
									<span class="fa fa-star checked"></span>
									<span class="fa fa-star checked"></span>
									<span class="fa fa-star checked"></span>
									<span class="fa fa-star checked"></span>
									<span class="fa fa-star checked"></span>
								</div>
							</div>
						</div>

						@endforeach
						<!--End reviews Area -->										
					</div>
					
				</div>	
			</section>
			 
@endsection
