@extends('otrade.app',['title' => "Catégorie"])

@section('content')

<!-- start banner Area -->
<section class="banner-area relative" id="home">	
				<div class="overlay overlay-bg"></div>
				<div class="container">
					<div class="row d-flex align-items-center justify-content-center">
						<div class="about-content col-lg-12">
							<h2 class="text-white">
								{{$category->category_name}}			
							</h2>	
							<p class="text-white link-nav"><a href="/">Home </a>  <span class="lnr lnr-arrow-right"></span>  <a href="#"> {{$category->category_name}}</a></p>
						</div>											
					</div>
				</div>
			</section>
			<!-- End banner Area -->	

			<!-- Start model Area -->
			<section class="model-area section-gap" id="cars">
				<div class="container">
					<div class="row d-flex justify-content-center pb-40">
						<div class="col-md-8 pb-40 header-text">
							<h1 class="text-center pb-10">Choisissez votre modèle de voiture souhaité</h1>
							
						</div>
					</div>	
					
					
                    <style>
                    .flex-container {
                      display: flex;
                      flex-wrap: wrap;
                      text-align: center;
                    }
                    
                    .flex-item-left {
                      background-color: #f1f1f1;
                      margin: 5px;
                      flex: 23%;
                    }
                    
                    .flex-item-right {
                      flex: 23%;
                      padding:10px;
                    }
                    
                    /* Responsive layout - makes a one column-layout instead of a two-column layout */
                    @media (max-width: 800px) {
                      .flex-item-right, .flex-item-left {
                        flex: 48%;
                      }
                    }
                    
                    @media (max-width: 400px) {
                      .flex-item-right, .flex-item-left {
                        flex: 98%;
                      }
                    }
                    </style>
                    <div class="flex-container">
						
						@foreach($categories as $category)
						<div class="flex-item-right">
							 <a href="/category?category_id={{$category->id}}" class="text-uppercase primary-btn" style="width:100%;">
							     {{$category->category_name}}
							 </a>
					    </div>
						@endforeach
				    </div>
				    <br>
					
					@foreach($cars as $car)
						<hr>
						<div class="row align-items-center single-model item">
							<div class="col-lg-6 model-left">
								<div class="title justify-content-between d-flex">
									<h4 class="mt-20">{{ $car->car_name }}</h4>
									<!--<h3>A partir de  {{ $car->car_price }}<span>XOF</span></h3>-->
								</div>
								<p>
								</p>
								<p>

									Catégorie de véhicule     : {{ $car->category_name }} <br>
								<!--	Immatriculation No.       : {{ $car->car_reg_no }} <br> -->
									Statut du véhicule       : <?php if($car->car_status =='Hired'){echo "<span class='badge badge-danger'>Indisponible</span>";}else{echo"<span class='badge badge-success'>Disponible</span>";}?> <br>
									
								</p>
								<a class="text-uppercase primary-btn" href="/rent-cars?car_id=<?php echo $car->id;?>">Réserver le véhicule</a> <br>
								<br>
								<a class="text-uppercase primary-btn" href="/view_car?car_id=<?php echo $car->id;?>">Voir les détails du véhicule</a>

							</div>
							<div class="col-lg-6 model-right">
								<img style="max-width:200px;max-height:200px;" class="img-fluid" src="/storage/app/public/Car_{{$car->id}}/<?php echo $car->car_exterior_img.'.jpg';?>" alt="">
							</div>
						</div>
						<hr>
                        @endforeach

									
				</div>	
			</section>
			<!-- End model Area -->	
     
@endsection
