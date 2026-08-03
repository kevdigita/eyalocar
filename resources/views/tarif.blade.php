@extends('arsha.app',['title' => "Tarifs"])

@section('content')

<style>
    .tarifs-section{
        
        background-image:url('../arsha/assets/img/tarifs-hero.png');
        background-repeat: no-repeat;
        background-size: cover; 
        background-position:center;
        width:100%;
        height:400px; 
        z-index: 99;
  
    }

    

    .title-tarifs{
        margin-top:50px;
        text-align:right;
        color:#184093;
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



</style>
<section class="tarifs-section">
<div class="container">
   <h1 class="title-tarifs">Toute une <br> flotte à votre <br> disposition</h1> 
</div>
</section>

<section>
    <div class="container">
        <?php $i=0; ?>
        @foreach($categories as $c)
        <?php $i++; ?>
        @if($i%2==1)
        <div class="row" style="padding-top:30px;padding-bottom:30px;">
            <div class="col-lg-6">
                <img src="/storage/app/public/Categorie_{{$c->id}}/photo.png" style="margin-bottom: 20px; width:80%; border-radius:20px;"></div>
            <div class="col-lg-4" style="text-align:right;">
                <h1 style="color:#184093;font-weight:700;text-align:right;">{{$c->category_name}}</h1>
                <p style="color:#184093;font-size:16px;text-align:right;">{{$c->category_description}}</p>
                <a href="/category?category_id={{$c->id}}" style="color:#184093;background-color:white;border:2px solid #184093;padding:7px;border-radius:20px;">Voir plus...</a>

            </div>
            <div class="col-lg-2" style="margin-top:35px;">

                @if($c->category_reduction>0)
                <div style="margin-left:100px;z-index:9;position:relative;background-color:#F40101;
                color:white; height:50px;width:50px;font-size:16px;
                 font-weight:500;border-radius:25px; text-align:center;
                 vertical-align:middle;display: table-cell;">{{$c->category_reduction}}%</div>
                @endif

                <div style="margin-top:-25px;padding-top:20px;text-align:center;background-color:#43B6A3;color:white; height:150px; width:150px; border-radius:75px; font-size:22px;">
                    APD <br> <b style="font-weight:600;">{{$c->category_tarif_apd}}</b> <br> F CFA
                </div>
            </div>
        </div>
        @else

        <div class="row" style="padding-top:30px;padding-bottom:30px;">
            
            <div class="col-lg-2 order-3 order-md-1" style="margin-top:35px;">
                @if($c->category_reduction>0)
                    <div style="margin-left:100px;z-index:9;position:relative;background-color:#F40101;
                    color:white; height:50px;width:50px;font-size:16px;
                    font-weight:500;border-radius:25px; text-align:center;
                    vertical-align:middle;display: table-cell;">{{$c->category_reduction}}%</div>
                @endif

                <div style="margin-top:-25px;padding-top:20px;text-align:center;background-color:#43B6A3;color:white; height:150px; width:150px; border-radius:75px; font-size:22px;">
                    APD <br> <b style="font-weight:600;">{{$c->category_tarif_apd}}</b> <br> F CFA
                </div>
            </div>
            <div class="col-lg-4 order-2 order-md-2" style="text-align:left;">
                <h1 style="color:#184093;font-weight:700;text-align:left;">{{$c->category_name}}</h1>
                <p style="color:#184093;font-size:16px;text-align:left;">{{$c->category_description}}</p>
                <a href="/category?category_id={{$c->id}}" style="color:#184093;background-color:white;border:2px solid #184093;padding:7px;border-radius:20px;">Voir plus...</a>
            </div>
            <div class="col-lg-6 order-1 order-md-3">
                <img src="/storage/app/public/Categorie_{{$c->id}}/photo.png" style="margin-bottom: 20px; width:80%; border-radius:20px;"></div>
            

        </div>

        @endif

        @endforeach
    </div>
</section>




 
@endsection
