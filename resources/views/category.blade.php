@extends('arsha.app',['title' => "Véhicules"])

@section('content')

<style>
    .cars-section{
        
        background-image:url('../arsha/assets/img/cars-hero.png');
        background-repeat: no-repeat;
        background-size: cover; 
        background-position:center;
        width:100%;
        height:500px; 
        z-index: 99;
  
    }

  
    .title-cars{
        margin-top:180px;
        text-align:right;
        color:white;
        font-weight:700;
        font-size: 60px;
    }

</style>
<section class="cars-section">
<div class="">
<div class="container">
    <p class="title-cars"> Choisissez <br>votre voiture</p>
</div>
</div>
</section>


<section class="text"> 
<!--<img src="{{ asset('arsha') }}/assets/img/homme.jpg" alt="" class="img-responsive img-tete">-->

    
	<div class="container">
        <div  class="row">
        <style>
                    .flex-container {
                      display: flex;
                      flex-wrap: wrap;
                      text-align: center;
                    }
                    
                    .flex-item-left {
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
							 <a href="/category?category_id={{$category->id}}" class="btn-alert" style="width:100%;">
							     {{$category->category_name}}
							 </a>
					    </div>
						@endforeach
				    </div>
        </div>
        
        <style>
            .car-item{
                height:300px;
                width:100%;
                border-radius:20px;
                background-repeat: no-repeat;
                background-size: cover; 
                background-position:center;
                margin-bottom:10px;
            }

            .car-infos{
                border-radius:20px;
                text-align:center;
                font-size:18px;
                border:solid 1px black;
            }

            .badge-success{
                color:#43B6A3;
            }

            .badge-danger{
                color:red;
            }

        </style>

        <div class="row" style="margin-top:30px;text-align:center;">
           @foreach($cars as $car)
            <div class="col-lg-4" style="text-align:center;padding:40px;">
            
            <div class="car-item" style="background-image:url('/storage/app/public/Car_{{$car->id}}/<?php echo $car->car_exterior_img?>.jpg');">
            </div>

            <div class="car-infos">
            <!--<h4 class="">{{ $car->car_name }}</h4>-->
            <b>Type    :</b> {{ $car->category_name }} <br>
            <!--	Immatriculation No.       : {{ $car->car_reg_no }} <br> -->
            <b>Statut : </b><?php if($car->car_status =='Hired'){echo "<span class='badge-danger'>Indisponible</span>";}else{echo"<span class='badge-success'>Disponible</span>";}?> <br>
            <a class="btn-booking" href="/rent-cars?car_id=<?php echo $car->id;?>">Réserver</a> 
            <a class="btn-details" href="/view_car?car_id=<?php echo $car->id;?>">...</a>
            </div>

            </div>
            @endforeach
        </div>
            
        <div class="flex-item-right">
            <a href="/tarifs" class="btn-alert" style="width:100%;text-align:center;">
                Voir nos tarifs
            </a>
        </div>

    </div>
	
  </section>
 
@endsection
