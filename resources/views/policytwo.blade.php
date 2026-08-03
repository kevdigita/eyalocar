@extends('arsha.app',['title' => "Politique d'Utilisation"])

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
<div class="row" style="padding-top:70px">
    <div class="col-lg-3"></div>

    <div class="col-lg-6">
    <h5 style="text-align:center; color:#114912;font-weight:bold; font-family:'Ubuntu'">Politique d'Utilisation</h5>
    </div>
    <div class="col-lg-3"></div>

    </div>
</div>
</div>
</section>


<section class="text">
<div class="container">

    <div class="row">
        <div class="col-lg-12 col-md-12">
            <div class="single-feature">

            <p>Bienvenue sur EYALOCAR ! Pour garantir une expérience agréable et transparente, veuillez prendre connaissance de notre politique d'utilisation et renseigner votre contrat.</p>

            <ol>
                <li><strong>Choix de la Pièce d'Identité :</strong> Les utilisateurs doivent choisir une pièce d'identité valide parmi les options suivantes : CIP, Passeport ou Carte CEDEAO.</li>
                <li><strong>Annulation de Réservation :</strong> En cas d'annulation de réservation, l'agence retiendra 20% du montant total payé. Assurez-vous de consulter les conditions d'annulation avant de confirmer votre réservation.</li>
                <li><strong>Notification d'Excédent de Période de Réservation :</strong> Tout utilisateur prévoyant de dépasser la période de réservation initiale doit notifier l'entreprise EYALOCAR au moins 24 heures à l'avance.</li>
                <li><strong>Précision des Dates de Départ et d'Arrivée :</strong> Les utilisateurs sont tenus de préciser la date de départ et la date d'arrivée lors de la réservation. Assurez-vous que ces informations sont correctes pour éviter tout désagrément.</li>
                <ul>
                    <li>Date départ: </li>
                    <li>Heure de départ: </li>
                    <li>Date d'arrivée: </li>
                    <li>Heure d'arrivée: </li>
                </ul>
                <li><strong>Paiement en Ligne par Kkiapay :</strong> Les utilisateurs acceptent de payer en ligne via Kkiapay, offrant plusieurs possibilités de paiement telles que Mobile Money, Moov Money, Celtis Cash, carte bancaire et débit. Cette méthode de paiement garantit une expérience fluide et sécurisée.</li>
                <li><strong>Réservation de Voitures Neuves de Moins de 8 Ans :</strong> EYALOCAR se spécialise dans la réservation de voitures neuves de moins de 8 ans d'âge, garantissant ainsi une flotte de véhicules modernes et fiables.</li>
                <li><strong>Bonus de Fidélité :</strong> Les utilisateurs pourront cumuler des bonus de fidélité qu'ils pourront utiliser pour la réservation, couvrant une partie ou la totalité de leur quotation.</li>
                <li><strong>Responsabilité de l'Utilisateur :</strong> Les utilisateurs sont responsables de l'exactitude des informations fournies lors de la réservation. En cas de dommages causés au véhicule pendant la période de location, les utilisateurs sont tenus de nous fournir des informations ou détails sur les circonstances du fait.</li>
                <li><strong>Utilisation Conforme aux Lois et Régulations :</strong> Les utilisateurs s'engagent à utiliser les services d'EYALOCAR conformément aux lois et régulations en vigueur.</li>
                <li><strong>Confidentialité et Sécurité :</strong> EYALOCAR s'engage à protéger la confidentialité des informations des utilisateurs. Les données personnelles seront traitées conformément à notre politique de confidentialité.</li>
            </ol>

            <p>En utilisant l'application EYALOCAR, vous acceptez pleinement et consciencieusement les conditions énoncées dans cette politique d'utilisation. Pour toute question ou préoccupation, n'hésitez pas à contacter notre service client.</p>

            <p>Merci de faire partie de la communauté EYALOCAR, où la mobilité devient une expérience fluide et sécurisée !</p>









	        </div>
        </div>

	</div>
</div>
</section>

@endsection
