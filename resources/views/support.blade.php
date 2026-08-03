@extends('arsha.app',['title' => "Contactez le support"])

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
    <h5 style="text-align:center; color:#114912;font-weight:bold;">Contactez le support</h5>
    </div>
    <div class="col-lg-3"></div>

    </div>
</div>
</div>
</section>


<section class="text">
<div class="container">

    <div class="row">
        <div class="col-lg-6 col-md-6">
            <div class="single-feature">






                <p style="text-align:center;font-size:18px;"></p><br>


                <style>
                input, select, textarea {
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


                <form action="/support" method="post" enctype="multipart/form-data">
                    @csrf
                    <select name="urgence" required>
                    <option hidden selected >Sélectionner le niveau  d'urgence</option>
                    <option value="Haute">Haute</option>
                    <option value="Moyenne">Moyenne</option>
                    <option value="Basse">Basse</option>
                    </select>



                    <input  placeholder="Entrez votre nom  & prénoms" type="text" required name="nom">
                    <input  placeholder="Entrez votre adresse email" type="email" required name="email_address">
                    <input  placeholder="Entrez votre numéro de téléphone" type="" required name="telephone">
                    <input  placeholder="Entrez l'objet du message" type="text" required name="objet">
                    <textarea placeholder="Entrez le message" name="message"></textarea>




                    <input type="submit" value="ENVOYER">
                </form>







	        </div>
        </div>
        <div class="col-lg-6 col-md-6 order-1 order-lg-2 hero-img" data-aos="zoom-in" data-aos-delay="50">
            <img src="{{ asset('arsha') }}/assets/img/eyalocar/LOUEZ1.png" style="margin-top:50px;" class="img-fluid animated" alt="">
        </div>
	</div>
</div>
</section>

@endsection
