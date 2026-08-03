@extends('otrade.app',['title' => "Détails"])

@section('content')

            
			<!-- start banner Area -->
			<section class="banner-area relative" id="home">	
				<div class="overlay overlay-bg"></div>
				<div class="container">
					<div class="row d-flex align-items-center justify-content-center">
						<div class="about-content col-lg-12">
							<h2 class="text-white">
										{{ $car->car_name ?? '' }}	
							</h2>	
							<p class="text-white link-nav"><a href="/">Home </a>  <span class="lnr lnr-arrow-right"></span>  <a href="/cars"> Véhicules</a> <span class="lnr lnr-arrow-right"></span>  <a href="#"> <?php echo $car->car_name;?></a></p>
						</div>											
					</div>
				</div>
			</section>
			<!-- End banner Area -->	

			<div class="whole-wrap">
				<div class="container">
					<div class="section-top-border">
						<h3 class="mb-30">{{ $car->car_name ?? '' }}</h3>
						<div class="row">
							<div class="col-md-12">
								<img src="/storage/app/public/Car_{{$car->id}}/{{ $car->car_exterior_img.'.jpg' ?? '' }}" alt="" class="img-fluid">
							</div>
							
						</div>
					</div>
                    <div class="section-top-border">
						<h3 class="mb-30">{{ $car->car_name ?? '' }} Détails</h3>
						<div class="row">
							<div class="col-md-4">
                                <p>
                                    <b>Catégorie</b>    : {{ $car->category_name ?? '' }} <br>
                                    <!--<b>Numéro </b>      : {{ $car->car_reg_no ?? '' }} <br>-->
                                    <b>Statut </b>      : <?php if($car->car_status =='Hired'){echo "<span class='badge badge-danger'>Indisponible</span>";}else{echo"<span class='badge badge-success'>Disponible</span>";}?> <br>
                                </p>
							</div>
							
						</div>
					</div>
					<div class="section-top-border">
						<h3 class="mb-30">{{ $car->car_name ?? '' }} - Caractéristiques</h3>
						<div class="row">
							<div class="col-md-12">
                                <p><?php echo $car->car_features;?></p>
							</div>
						</div>
					</div>

					<div class="section-top-border">
						<h3>{{ $car->car_name ?? '' }} - Galérie d'images</h3>
						<div class="row gallery-item">

							<div class="col-md-6">
								<a href="/storage/app/public/Car_{{$car->id}}/{{ $car->car_exterior_img.'.jpg' ?? '' }}" class="img-pop-up"><div class="single-gallery-image" style="background: url(/storage/app/public/Car_{{$car->id}}/{{ $car->car_exterior_img.'.jpg' ?? '' }});"></div></a>
							</div>
							<div class="col-md-6">
								<a href="/storage/app/public/Car_{{$car->id}}/{{ $car->car_interior_img.'.jpg' ?? '' }}" class="img-pop-up"><div class="single-gallery-image" style="background: url(/storage/app/public/Car_{{$car->id}}/{{ $car->car_interior_img.'.jpg' ?? '' }});"></div></a>
							</div>
							<div class="col-md-6">
								<a href="/storage/app/public/Car_{{$car->id}}/{{ $car->car_front_img.'.jpg' ?? '' }}" class="img-pop-up"><div class="single-gallery-image" style="background: url(/storage/app/public/Car_{{$car->id}}/{{ $car->car_front_img.'.jpg' ?? '' }});"></div></a>
							</div>
							<div class="col-md-6">
								<a href="/storage/app/public/Car_{{$car->id}}/{{ $car->car_rear_img.'.jpg' ?? '' }}" class="img-pop-up"><div class="single-gallery-image" style="background: url(/storage/app/public/Car_{{$car->id}}/{{ $car->car_rear_img.'.jpg' ?? '' }});"></div></a>
							</div>

							
						</div>
                            <hr>
                                <?php 
                                if($car->car_status == 'Hired')
                                {
                                    echo 
                                    "
                                        <a class='text-uppercase btn btn-outline-danger' href=''>Patientez car ce véhicule est actuellement occupé!</a>

                                    ";

                                }
                                    else
                                    {
                                            echo 
                                            "

                                                <a class='text-uppercase btn btn-outline-success' href='/rent-cars?car_id=$car->id'>Réserver le véhicule</a>

                                            ";
                                    }

                                ?>
					</div>


                 <br>
				</div>
			</div>
			<!-- End Align Area -->
@endsection
