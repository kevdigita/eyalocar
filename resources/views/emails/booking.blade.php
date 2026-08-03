<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
</head>
<body style="background: #e5e5e5; padding: 30px;" >

<div style="max-width: 320px; margin: 0 auto; padding: 20px; background: #fff;">
	<h3>Réservation de véhicules - {{$data->booking_society}}</h3>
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




<table id="customers">
  <tr>
    <td style="font-weight:600;">Nom du véhicule</td>
    <td>{{$data->car_name}}</td>
  </tr>

  

    <tr>
    <td style="font-weight:600;">Date de la réservation</td>
    <td>{{$data->booking_date}}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Nombre de jours</td>
    <td>{{$data->booking_days}}</td>
  </tr>

  <tr style="display:none;">
    <td style="font-weight:600;">A partir de ...</td>
    <td>{{$data->booking_price}} XOF</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Montant de la réservation</td>
    <td>{{$data->booking_amount}} XOF</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Nom du soumissionnaire</td>
    <td>{{$data->booking_society}}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Adresse et contact</td>
    <td>{{$data->city}},  {{$data->booking_phone_number}}, {{$data->email}}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Autres informations</td>
    <td>IFU {{$data->booking_ifu}}</td>
  </tr>

</table>

    <hr>
     
    <div>     </div>


    <br>
	<div>Veuillez patientier pendant que nous traitons votre réservation !</div>

    cliquez pour accéder à <a href="{{ENV('APP_URL')}}see-bookings?booking_id={{ $data->id }}">la réservation</a>

    <br><br>

    <center><img style="width:50%;height:auto;" src="{{ENV('APP_URL')}}otrade/img/logo-eyalocar.jpg"><br></center>

</div>
<center><br>{{env('APP_SLOGAN')}}</center>

</body>
</html>
