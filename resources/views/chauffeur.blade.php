@extends('arsha.app',['title' => "Chauffeurs Qualifiés"])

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
    <h1 style="color:black;text-align:center;font-weight:600;font-size:60px;margin-top:20px;margin-bottom:20px;">Chauffeurs qualifiés</h1>
    <h3 style="color:black;text-align:center;font-weight:600;margin-top:20px;margin-bottom:20px;">
    Location de chauffeurs 
    pour particuliers & location de chauffeurs pour les entreprises.
</h3>
        
    </div>

    <div class="row">
    <div class="col-lg-3"></div>

    <div class="col-lg-3" style="text-align:center;">
        <img src="{{ asset('arsha') }}/assets/img/drive-icon.png" style="width:80px;margin:15px;"><br>
        <a href="https://api.whatsapp.com/send?phone=22952242474&text=Bonjour,%20je%20souhaite%20m'ajouter%20en%20tant%20que%20chauffeur%20professionnel!" class="btn-alert">S'inscrire</a>
    </div>

    <div class="col-lg-3" style="text-align:center;">
        <img src="{{ asset('arsha') }}/assets/img/self-drive-icon.png" style="width:80px;margin:15px;"><br>
        <a href="https://api.whatsapp.com/send?phone=22952242474&text=Bonjour,%20je%20souhaite%20demander%20les%20services%20d'un%20chauffeur%20professionnel!" class="btn-alert">Demander</a>
    </div>

    <div class="col-lg-3"></div>
    
    </div>

    <div class="row">
    <div class="col-lg-2"></div>
    <div class="col-lg-8" style="text-align:left;font-size:18px;margin-top:30px;">O'trade company 
    développe la location de chauffeurs au Bénin, parce qu'il peut sembler étrange  
    à une personne de faire appel à une agence de location de chauffeurs 
    pour se faire conduire vers un lieu précis. 
    Pourtant louer les services d'un chauffeur à plusieurs avantages que O'trade Company 
    met à votre disposition comme par exemple : <br>
<ul style="text-align:left;"> 
    <li>si n'aviez plus de permis de conduite disponible </li>
    <li>en urgence de déplacement vous n'êtes pas en état de conduire  </li>
    <li>vous voulez confier vos enfants où des parents à déplacer à un endroit en voiture.  </li></ul>

Nos chauffeurs se déplacent donc et prennent le relais afin de vous apporter entière satisfaction .</div>
    <div class="col-lg-2"></div>
     
    </div>
</div>


<section class="text"> 
<!--<img src="{{ asset('arsha') }}/assets/img/homme.jpg" alt="" class="img-responsive img-tete">-->

	
  </section>
@endsection

 
