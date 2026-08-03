@extends('otrade.app',['title' => "Alerte Assurance / Visite Technique"])

@section('content')

<!-- start banner Area -->
<section class="banner-area relative" id="home">	
				<div class="overlay overlay-bg"></div>
				<div class="container">
					<div class="row d-flex align-items-center justify-content-center">
						<div class="about-content col-lg-12">
							<h2 class="text-white">
								Alerte Assurance / Visite Technique
							</h2>	
							<p class="text-white link-nav"><a href="/">Home </a>  <span class="lnr lnr-arrow-right"></span>  <a href="#"> Alerte Assurance / Visite technique</a></p>
						</div>											
					</div>
				</div>
			</section>
			<!-- End banner Area -->	

			
			<div class="container">

			<br>

			<div class="row"><div class="col-lg-3 col-md-3"></div>
						<div class="col-lg-6 col-md-6">
							<div class="single-feature">
							<h4>Souscription Alerte Assurance / Visite Technique</h4>
							
						<!--	<p>Nous mettons à votre disposition Alerte Assurance / Visite technique. Des outils d'aide au 
								rappel pour vous aider à vous rappeler de votre renouvellement et de l'arrivée à 
								terme/expiration de vos assurances et visites techniques.</p><br>-->
							
							<p>Recevez 30 jours à l'arrivée à terme de votre assurance et visite technique
								 des rappels journaliers en vous inscrivant gratuitement à nos programmes d'alertes.</p><br><br>

								
							<style>
							body {font-family: Arial, Helvetica, sans-serif;}
							* {box-sizing: border-box;}

							input, select {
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


							<form action="/add-alertes" method="post">
								@csrf
								<label for="fname">Nom et Prénoms</label>
								<input required type="text" maxlength="100" id="fname" name="alerte_name" placeholder="Votre nom ..">
								
								<label for="fname">Téléphone</label>
								<input required type="text" maxlength="100" id="fname" name="alerte_telephone" placeholder="Ex: +229 97......">

								<label for="lname">E-mail</label>
								<input required type="email" id="lname"  maxlength="100" name="alerte_email" placeholder="Votre adresse e-mail ..">
								
								<label for="lname">Type</label>
								<select name="alerte_type" required>
								<option selected disabled>Choisir ...</option>
								<option value="Assurance">Assurance</option>
								<option value="Visite Technique">Visite Technique</option>
								</select>

								<label for="lname">Date d'expiration</label>
								<input required type="date" min="{{ date("Y-m-d") }}" max="{{date('Y-m-d', strtotime(date("Y-m-d"). ' + 2 years'))}}" id="lname" name="alerte_date">

								<label for="lname">Informations sur le véhicule</label>
								<input required type="text"  maxlength="100" id="lname" name="alerte_car_informations" placeholder="Immatriculation et autres">

								<!-- RECAPTCHA -->


								<input type="submit" value="Envoyer">
							</form>




								
							</div>
						</div>
						<div class="col-lg-3 col-md-3"></div>
						</div>
					</div>
     
@endsection
