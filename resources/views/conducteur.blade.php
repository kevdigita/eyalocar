@extends('arsha.app',['title' => "Conducteurs"])

@section('content')

<style>
    .conducteur-section{
        background-image:url('../arsha/assets/img/conducteurs-hero.png');
        background-repeat: no-repeat;
        background-size: cover; 
        background-position:center;
        width:auto;
        height:500px; 
        z-index: 99;
  
    }

    

    .title-conducteur{
        margin-top:200px;
        color:#184391;
        font-weight:700;
        font-size: 60px;
    }

</style>
<section class="conducteur-section">

</section>
<div class="container">
    <div class="row">
        <h1 style="color:black;text-align:center;font-weight:600;font-size:60px;margin-top:20px;margin-bottom:20px;">Les conducteurs</h1>
    </div>

    <div class="row">
    <div class="col-lg-3"></div>

    <div class="col-lg-3" style="text-align:center;">
        <img src="{{ asset('arsha') }}/assets/img/self-drive-icon.png" style="width:80px;margin:15px;"><br>
        <a href="/form-drivers" class="btn-alert">Conduire</a>
    </div>

    <div class="col-lg-3" style="text-align:center;">
        <img src="{{ asset('arsha') }}/assets/img/drive-icon.png" style="width:80px;margin:15px;"><br>
        <a href="list-conducteurs" class="btn-alert">Se faire conduire</a>
    </div>

    <div class="col-lg-3"></div>
    
    </div>

    <div class="row">
    <div class="col-lg-3"></div>
    <div class="col-lg-6" style="text-align:center;font-size:18px;margin-top:30px;">Nous mettons 
    a votre dispositions des chauffeurs expériementés et qualifiés afin de rentre toutes vos traversées aisées. 
    Et si vous voulez faire bénéficier de vos compétences nos clients, vous êtes les bien venus</div>
    <div class="col-lg-3"></div>
     
    </div>
</div>


<section class="text"> 
<!--<img src="{{ asset('arsha') }}/assets/img/homme.jpg" alt="" class="img-responsive img-tete">-->

	
  </section>
@endsection

 
