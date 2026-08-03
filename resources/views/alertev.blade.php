@extends('arsha.app',['title' => "Visite technique"])

@section('content')

<style>
    .alerte-section{
        background-image:url('../arsha/assets/img/vt-hero.png');
        background-repeat: no-repeat;
        background-size: cover; 
        background-position:center;
        width:100%;
        height:500px; 
        z-index: 99;
  
    }

    

    .title-alerte{
        margin-top:200px;
        color:#184391;
        font-weight:700;
        font-size: 60px;
    }

</style>
<section class="alerte-section">
<div class="">
<div class="container">
<div class="row" style="padding-top:300px">
    <div class="col-lg-3"></div>

    <div class="col-lg-3" style="text-align:center;">
        <a href="otrade-alerte-assurance" class="btn-alert-2">Assurance</a>
    </div>

    <div class="col-lg-3" style="text-align:center;">
        <a href="otrade-alerte-visite" class="btn-alert">Visite technique</a>
    </div>

    <div class="col-lg-3"></div>
    
    </div>
</div>
</div>
</section>


<section class="text"> 
<!--<img src="{{ asset('arsha') }}/assets/img/homme.jpg" alt="" class="img-responsive img-tete">-->

    
	<div class="container">

    <div class="row"><div class="col-lg-3 col-md-3"></div>
						<div class="col-lg-6 col-md-6">
							<div class="single-feature">
							<h2 style="text-align:center;">Souscription Alerte Visite technique</h2><br>
							
							<!--<p>Nous mettons à votre disposition Alerte Assurance / Visite technique. Des outils d'aide au 
								rappel pour vous aider à vous rappeler de votre renouvellement et de l'arrivée à 
								terme/expiration de vos assurances et visites techniques.</p><br>-->
							
							<p style="text-align:center;font-size:18px;">Recevez 30 jours à l'arrivée à terme de votre assurance
								 des rappels journaliers en vous inscrivant gratuitement à nos programmes d'alertes.</p><br>

								
							<style>
							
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
								<option value="Assurance" selected >Assurance</option>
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
        
    </div>
	
  </section>
 
@endsection
