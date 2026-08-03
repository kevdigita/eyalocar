@extends('arsha.app',['title' => "Recherche de voiture"])

@section('content')

<style>


    .banniere::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 80vh;
        margin-top: 40px;
        background: rgba(0, 0, 0, 0.7); /* Noir avec une opacité de 50% */
        z-index: 1;
    }

        .banniere * {
        position: relative;
        z-index: 2; /* Le contenu de la section reste au-dessus de l'overlay */
    }

</style>


<section id="hero" class="banniere" style=" background-image:url('../arsha/assets/img/louez.png');
        background-repeat: no-repeat;
        background-size: cover;
        background-position:center;" class="d-flex align-items-center">
    <div class="container">
        <div class="row" style="color:white;padding-top:200px;">

            <div class="col-lg-6">
                <h5 style="font-family:'Ubuntu';">Prêt à prendre la route ? Choisissez parmi notre
                flotte de véhicules bien entretenus et récents.
                Avec EYALOCAR, profitez d'une expérience de location fluide et sans tracas.
                Réservez votre véhicule dès maintenant et partez en toute confiance !</h5>

            </div>
            <div class="col-lg-2">

            </div>
            <div class="col-lg-4" style="color:white; text-align:right;">
                <h1 style="font-family:'Ubuntu';color:white; text-align:right;">Roulez comme vous voulez</h1>
                <a href="https://play.google.com/store/apps/details?id=com.eyalocar" target="_blank">
                    <img style="width:40%;margin-bottom:10px" src="{{ asset('img') }}/playstore.png" alt="Get it on Google Play">
                </a>
                <a href="https://apps.apple.com/bj/app/eyalocar/id6463830690?l=fr-FR" target="_blank">
                <img style="width:40%;margin-bottom:10px" src="{{ asset('img') }}/appstore.png" alt="Download on the App Store">
                </a>
            </div>

</div>
     <div>
     </div>
   </div>
   </section>




<section class="text" style="padding:0px;">


	<div class="container">


                <div class="single-feature">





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

            .containera {
            border-radius: 5px;
            background-color: #f2f2f2;
            padding: 20px;
            }
            </style>



							<form action="/rechercher-voiture" method="post" enctype="multipart/form-data" style="margin-top:100px;margin-bottom:100px">
								@csrf
                                <div class="row">

                                    <div class="col-lg-3">
                                        <select name="category_id" required>
                                        <option hidden selected >Sélectionner la catégorie</option>
                                        @foreach($categories as $cat)
                                        <option value="{{$cat->id}}">{{$cat->category_name }}</option>
                                        @endforeach
                                        </select>
                                    </div>

                                    <div class="col-lg-3">
                                        <input min="{{ date("Y") - 8 }}" max="{{ date("Y") }}" placeholder="Entrez l'année minimum" type="number" required name="year_minimum"  >
                                    </div>
                                    <div class="col-lg-3">
                                        <input min="{{ date("Y") - 8 }}" max="{{ date("Y") }}" placeholder="Entrez l'année maximum" type="number" required name="year_maximum"  >
                                    </div>
                                    <div class="col-lg-3">
                                    <input min="25000"  placeholder="Entrez votre budget (FCFA)" type="number" required name="budget"  >
                                </div>
                                <div class="col-lg-4">

                                </div>
                                <div class="col-lg-4">
                                    <input type="submit" class="button-link" value="Rechercher">
                                   </div>
                            </div>



							</form>

							</div>
						</div>

						</div>
					</div>

    </div>

  </section>

@endsection
