@extends('arsha.app',['title' => "Réservation de voiture"])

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
   </div>
</section>



<section class="text" style="padding:0px;">
	<div class="container">
    <div class="single-feature">

        <form action="/reserver-voiture" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">


            <input   type="text" required name="car_id"  hidden value="{{$car->id}}">
            <div class="col-lg-4">
            <input  maxlength="100" placeholder="Nom/Société" type="text" required name="booking_society"  >
            </div>
            <div class="col-lg-4">
            <input  maxlength="100" placeholder="Téléphone" type="text" required name="booking_phone_number" >
            </div>
            <div class="col-lg-4">
            <input  maxlength="100" placeholder="IFU, CIP ou Carte CEDEAO" type="text" required name="booking_ifu" >
            </div>
            <div class="col-lg-4">
            <input  maxlength="100" placeholder="Trajet" type="text" required name="booking_circuit" >
            </div>
            <div class="col-lg-4">
            <input  maxlength="100" placeholder="Lieu  de départ" type="text" required name="booking_le" >
            </div>
            <div class="col-lg-4">
            <input  maxlength="100" placeholder="Lieu  de destination" type="text" required name="booking_ld" >
            </div>
            <div class="col-lg-4">
            <label>Date d'embarquement</label>
            <input   type="date" value="{{ date("Y-m-d") }}"  min="{{ date("Y-m-d") }}" onchange="calculateCost()" required name="booking_de" id="booking_de" >
            </div>
            <div class="col-lg-4">
            <label>Date de débarquement</label>
            <input onchange="calculateCost()" value="{{ date("Y-m-d") }}" type="date" min="{{ date("Y-m-d") }}" required name="booking_dd" id="booking_dd">
            </div>
            <div class="col-lg-4">
            <label>Heure d'embarquement</label>
            <input  type="time" onchange="calculateCost()" required name="booking_he" >
            </div>
            <div class="col-lg-4">

            </div>
            <div class="col-lg-4">

            <table>
                <tr>
                    <td style="padding:10px;"><strong>Prix journalier</strong></td>
                    <td><strong><span id="perday">{{$car->car_price}}</span> FCFA</strong></td>
                </tr>
                <tr>
                    <td style="padding:10px;"><strong>Nombre de jours</strong></td>
                    <td><strong><span id="duration">0</span> Jours</strong></td>
                </tr>
                <tr>
                    <td style="padding:10px;"><strong>Montant total</strong></td>
                    <td><strong><span id="total_amount">0</span> FCFA</strong></td>
                </tr>
                <tr>
                    <td style="padding:10px;"><strong>Montant minimum à payer</strong></td>
                    <td><strong><span id="min_amount">0</span> FCFA</strong></td>
                </tr>
            </table>

            <input id="payment_amount" min=""  placeholder="Entrez le montant à  payer " type="number" required name="payment_amount"  >



            <input type="submit" class="button-link" value="Réserver">
            </div>
        </div>
        </form>


    </div>

</div>


  </section>
  <!--Fonction de calcul automatique du  cout de la reservation-->
  <script>
        function calculateCost() {
			num1 = document.getElementById("booking_de").value;
            document.getElementById("booking_dd").setAttribute('min', num1)

            const startDate = new Date(document.getElementById('booking_de').value);
            const endDate = new Date(document.getElementById('booking_dd').value);

            if (startDate > endDate) {
                alert("La date de départ ne peut pas être après la date d'arrivée.");
                return;
            }

            const diffInDays = Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24)+1);
            const baseCost = diffInDays * {{$car->car_price}}; // Coût de base par jour (ici 50€)


            // Affichage du coût total
            document.getElementById('duration').textContent = `${diffInDays}`;
            document.getElementById('total_amount').textContent = `${baseCost}`;

            // Calcul du paiement minimum (50%)
            const minPayment = Math.round(baseCost * {{$setting->minimum_paiement/100}});
            document.getElementById('min_amount').textContent = `${minPayment}`;
			document.getElementById("payment_amount").setAttribute('min', minPayment)
			document.getElementById("payment_amount").setAttribute('max', baseCost)

        }
    </script>

@endsection
