@extends('otrade.app',['title' => "Contact"])

@section('content')

<!-- start banner Area -->
<section class="banner-area relative" id="home">	
				<div class="overlay overlay-bg"></div>
				<div class="container">
					<div class="row d-flex align-items-center justify-content-center">
						<div class="about-content col-lg-12">
							<h2 class="text-white">
								Nous Contacter
							</h2>	
							<p class="text-white link-nav"><a href="/">Home </a>  <span class="lnr lnr-arrow-right"></span>  <a href="#"> Contact</a></p>
						</div>											
					</div>
				</div>
			</section>
			<!-- End banner Area -->	

			<!-- Start contact-page Area -->
			<section class="contact-page-area section-gap">
				<div class="container">
					<div class="row">
						<div class="col-lg-4 d-flex flex-column address-wrap">
							<div class="single-contact-address d-flex  flex-row">
								<div class="icon">
									<span class="lnr lnr-home"></span>
								</div>
								<div class="contact-details">
									<h5>Cotonou, Bénin</h5>
									<p>200 mètres après la pharmacie en allant vers la cité Houeyiho</p>
								</div>
							</div>
						</div>
						<div class="col-lg-4 d-flex flex-column address-wrap">
							<div class="single-contact-address d-flex flex-row">
								<div class="icon">
									<span class="lnr lnr-phone-handset"></span>
								</div>
								<div class="contact-details">
									<h5>+229 96291414 / +229 64640404</h5>
									<p>24h/24 (7j/7)</p>
								</div>
							</div>
						</div>

						<div class="col-lg-4 d-flex flex-column address-wrap">
							<div class="single-contact-address d-flex flex-row">
								<div class="icon">
									<span class="lnr lnr-envelope"></span>
								</div>
								<div class="contact-details">
									<h5>otrade.company.sarl@gmail.com</h5>
									<p>Envoyez-nous vos requête à tous moment!</p>
								</div>
							</div>														
						</div>
						
					</div>
				</div>	
			</section>
			<!-- End contact-page Area -->
			<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.191761614855!2d2.3898132142661854!3d6.369224726705841!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x102355455f9173c7%3A0x7f74647e798449ef!2sO&#39;TRADE%20COMPANY!5e0!3m2!1sfr!2sbj!4v1667752022815!5m2!1sfr!2sbj" width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>


			<div class="container">

			<br>

			<div class="row">
						<div class="col-lg-6 col-md-6">
							<div class="single-feature">
							<h4>Formulaire de contact</h4>
							@if($state==1)
							<h5>Votre message a été transmis. Merci  de nous avoir contacter!</h5>
							@endif
								
							<style>
							body {font-family: Arial, Helvetica, sans-serif;}
							* {box-sizing: border-box;}

							input, textarea {
							width: 100%;
							padding: 12px;
							border: 1px solid #ccc;
							border-radius: 4px;
							box-sizing: border-box;
							margin-top: 6px;
							margin-bottom: 16px;
							resize: vertical;
							}

							input[type=submit] {
							background-color: #04AA6D;
							color: white;
							padding: 12px 20px;
							border: none;
							border-radius: 4px;
							cursor: pointer;
							}

							input[type=submit]:hover {
							background-color: #45a049;
							}

							.containera {
							border-radius: 5px;
							background-color: #f2f2f2;
							padding: 20px;
							}
							</style>


							<form action="" method="post">
								@csrf
								<label for="fname">Nom et Prénoms</label>
								<input required type="text" maxlength="100" id="fname" name="nom" placeholder="Votre nom ..">

								<label for="lname">E-mail</label>
								<input required type="email" id="lname" name="email" placeholder="Votre adresse e-mail ..">
								
								<label for="lname">Téléphone</label>
								<input required type="phone" id="lname" name="telephone" placeholder="+229 00 00 00 00">


								<label for="subject">Message</label>
								<textarea required id="subject" name="message" placeholder="Ecrire quelque chose.." style="height:200px"></textarea>

								<input type="submit" value="Envoyer">
							</form>




								
							</div>
						</div>
						<div class="col-lg-6 col-md-6">
							<div class="single-feature"><center>
								<br>
								
						        <br>
						<p>Chers clients, nous mettons toute notre 
						logistique à contribution pour vous offrir un 
						service de qualité. 
						Pour toutes vos suggestions ou requêtes, veuillez nous contacter. Merci</p>		</center>						
							</div>
						</div>
						
						</div>
					</div>
     
@endsection
