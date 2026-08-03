@extends('arsha.app',['title' => "Ajouter un conducteur"])

@section('content')

<style>
    .alerte-section{
        background-image:url('../arsha/assets/img/');
        background-repeat: no-repeat;
        background-size: cover;
        background-position:center;
        width:100%;
        height:150px;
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
<div class="row" style="padding-top:50px">
    <div class="col-lg-3"></div>

    <div class="col-lg-6">
    <h5 style="text-align:center; color:#114912;font-weight:bold;">AJOUTER UN CONDUCTEUR</h5>
    </div>
    <div class="col-lg-3"></div>

    </div>
</div>
</div>
</section>


<section class="text" style="padding:0px;">


	<div class="container">

    <div class="row">
						<div class="col-lg-6 col-md-6">
							<div class="single-feature">



							<p style="text-align:center;font-size:18px;"></p><br>


							<style>
							input, select {
							width: 100%;
							padding: 12px;
              padding-left:2px;
							border: none;
              border-bottom: 1px solid #114912;
							margin-top: 6px;
							margin-bottom: 16px;
							resize: vertical;
							}

              label{
                font-weight:bold;
              }

							input[type=submit] {
							background-color:#114912 ;
							color: white;
              font-weight:bold;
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


							<form action="/ajouter-conducteur" method="post" enctype="multipart/form-data">
								@csrf
								<input required type="text" maxlength="100"  name="driver_lastname" placeholder="Entrez le nom du conducteur">
								<input required type="text" maxlength="100"  name="driver_firstname" placeholder="Entrez le prénom du conducteur">

                                <select name="driver_type" required>
								<option value="Permis B" selected >Permis B</option>
								<option value="Permis C">Permis C</option>
								<option value="Permis D">Permis D</option>

								</select>

                <input required type="text" maxlength="100"  name="driver_city" placeholder="Entrez la ville du conducteur">
                <input required type="text" maxlength="100"  name="driver_address" placeholder="Entrez l'adresse du conducteur">

								<input required type="text" maxlength="100"  name="driver_phone_number" placeholder="Entrez le numéro du conducteur">

								<input required type="email" id="lname"  maxlength="100" name="driver_email" placeholder="Entrez le mail">
								<input required type="number" id="lname"   min="1900" max="{{ date("Y") }}" name="driver_year" placeholder="Entrez l'année du  permis">

                <label>Image CIP du  conducteur</label>
                <input required type="file" name="driver_cip">

                <label>Image profil du  conducteur</label>
                <input required type="file" name="driver_photo">

                <label>Image permis du  conducteur</label>
                <input required type="file" name="driver_permis">


								<input type="submit" value="Envoyer">
							</form>





							</div>
						</div>
            <div class="col-lg-6 col-md-6 order-1 order-lg-2 hero-img" data-aos="zoom-in" data-aos-delay="50">
              <img src="{{ asset('arsha') }}/assets/img/eyalocar/LOUEZ1.png" style="margin-top:50px;" class="img-fluid animated" alt="">
            </div>
						</div>
					</div>

    </div>

  </section>

@endsection
