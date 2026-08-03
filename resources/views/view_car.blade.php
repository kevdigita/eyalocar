@extends('arsha.app',['title' => "Véhicule"])

@section('content')

<style>
    .cars-section{
        background-image:url('/storage/app/public/Car_{{$car->id}}/<?php echo $car->car_exterior_img?>.jpg');
        background-repeat: no-repeat;
        background-size: cover; 
        background-position:center;
        width:100%;
        height:600px; 
        z-index: 99;
    }

    .title-cars{
        margin-top:180px;
        text-align:right;
        color:white;
        font-weight:700;
        font-size: 60px;
    }

    .td1{
        text-align:right; 
        font-size:18px;
        font-weight:600;
        width:50%;   
        padding-bottom:10px;  

    }

    .td2{
        text-align:left; 
        font-size:18px;
        font-weight:400;
        width:50%;
        padding-left:20px;
        padding-bottom:10px;  
    }

    .cars-slider{
        margin-top:400px;
        background-color:rgba(24,64,147,0.5);
    }


    .car-item{
                height:100px;
                width:100%;
                border-radius:3px;
                background-repeat: no-repeat;
                background-size: cover; 
                background-position:center;
                margin:6px;
            }

    @media (max-width: 575px) {
        .car-item{
            width:100%;
        }
    }
</style>
<section class="cars-section" id="carssection">

<div class="row">
<center class="cars-slider">
    <div class="col-lg-2"></div> 
    <div class="col-lg-8">
        
        <div class="row">
            <div class="col-3" onclick="replace1()">
            <div class="car-item" style="background-image:url('/storage/app/public/Car_{{$car->id}}/<?php echo $car->car_exterior_img?>.jpg');">
            </div></div>
            <div class="col-3" onclick="replace2()">
            <div class="car-item" style="background-image:url('/storage/app/public/Car_{{$car->id}}/<?php echo $car->car_interior_img?>.jpg');">
            </div></div>
            <div class="col-3" onclick="replace3()">
            <div class="car-item" style="background-image:url('/storage/app/public/Car_{{$car->id}}/<?php echo $car->car_front_img?>.jpg');">
            </div></div>
            <div class="col-3" onclick="replace4()">
            <div class="car-item" style="background-image:url('/storage/app/public/Car_{{$car->id}}/<?php echo $car->car_rear_img?>.jpg');">
            </div></div>
        </div> 
    </div> 
    <div class="col-lg-2"></div> 
</center>
</div>

</section>


<section class="text"> 
<!--<img src="{{ asset('arsha') }}/assets/img/homme.jpg" alt="" class="img-responsive img-tete">-->

    
	<div class="container">

        <center><h2 style="font-weight:600;margin:20px 0px 30px 0px;">{{$car->car_name}}</h2></center>

        <div  class="row"> 


        
        <table style="width:100%;">
            <tr>
                <td class="td1">Année:</td>
                <td class="td2">{{$car->car_year}}</td>
            </tr>

            <tr>
                <td class="td1">Carburant:</td>
                <td class="td2">_________</td>
            </tr>

            <tr>
                <td class="td1">Puissance Fiscale:</td>
                <td class="td2">_________</td>
            </tr>

            <tr>
                <td class="td1">Nombre de portes:</td>
                <td class="td2">_________</td>
            </tr>

            <tr>
                <td class="td1">Boîte de vitesse:</td>
                <td class="td2">_________</td>
            </tr>

            <tr>
                <td class="td1">Version:</td>
                <td class="td2">Full options</td>
            </tr>
        </table>
        
        
        </div>
        
        

        <center><a href="https://api.whatsapp.com/send?phone=22952242474&text=Bonjour,%20je%20souhaite%20réserver%20le%20véhicule%20<?php echo $car->car_name.' ('.$car->car_features.').' ?>" class="btn-details" style="text-align:center;font-size:18px; margin:30px;">
            Réserver
        </a></center>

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


    </div>	
</section>

<script>
    function replace1() {
        document.getElementById("carssection").style.backgroundImage = "url('/storage/app/public/Car_{{$car->id}}/<?php echo $car->car_exterior_img?>.jpg')";  
    }

    function replace2() {
        document.getElementById("carssection").style.backgroundImage = "url('/storage/app/public/Car_{{$car->id}}/<?php echo $car->car_interior_img?>.jpg')";  
    }

    function replace3() {
        document.getElementById("carssection").style.backgroundImage = "url('/storage/app/public/Car_{{$car->id}}/<?php echo $car->car_front_img?>.jpg')";  
    }

    function replace4() {
        document.getElementById("carssection").style.backgroundImage = "url('/storage/app/public/Car_{{$car->id}}/<?php echo $car->car_rear_img?>.jpg')";  
    }

</script>
 
@endsection
