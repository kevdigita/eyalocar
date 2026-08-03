<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
</head>
<body style="background: #e5e5e5; padding: 30px;" >

<div style="max-width: 320px; margin: 0 auto; padding: 20px; background: #fff;">
	<h3>Réservation approuvée - {{$data->booking_society}}</h3>
    <hr>

    <style>
#customers {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#customers td, #customers th {
  border: 1px solid #ddd;
  padding: 8px;
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #13ECD7;
  color: white;
}
</style>

<div>Votre demande de réservation de véhicules chez O'trade a été approuvée.
   Joindre les différents moyens de paiement. (Momo, numéro bancaire)
</div>


<table id="customers">
  <tr>
    <td style="font-weight:600;">Nom du véhicule</td>
    <td>{{$data->car_name}}</td>
  </tr>

  

  <tr>
    <td style="font-weight:600;">Montant de la réservation</td>
    <td>{{$data->booking_amount}} XOF</td>
  </tr>

</table>

    <hr>


    <br>
	<div>Merci pour votre confiance. </div>

    cliquez pour confirmer <a href="{{ENV('APP_URL')}}confirm-bookings?booking_id={{ $data->id }}">la réservation</a>
    
    <br>
    
    <b><a href="{{ENV('APP_URL')}}politique-de-confidentialite">Politique de confidentialité</a></b>
        

    <br><br>
    <center><img style="width:50%;height:auto;" src="{{ENV('APP_URL')}}otrade/img/logo-eyalocar.jpg"><br></center>

</div>
<center><br>{{env('APP_SLOGAN')}}</center>

</body>
</html>
