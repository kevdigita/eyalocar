<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
</head>
<body style="background: #e5e5e5; padding: 30px;" >

<div style="max-width: 320px; margin: 0 auto; padding: 20px; background: #fff;">
	<h3>Rappel de paiement</h3>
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
        <td style="font-weight:600;">Réservation: </td>
        <td>##{{$data->id}}</td>
      </tr>
      <tr>
        <td style="font-weight:600;">Véhicule: </td>
        <td>{{$data->car_name}}</td>
      </tr>
      <tr>
        <td style="font-weight:600;">Montant total: </td>
        <td>{{$data->booking_amount}} XOF</td>
      </tr>
      <tr>
        <td style="font-weight:600;color:green;">Montant payé: </td>
        <td>{{$data->total_payments}} XOF</td>
      </tr>
      <tr>
        <td style="font-weight:600;color:red;">Montant restant: </td>
        <td>{{$data->remaining_amount}} XOF</td>
      </tr>
    </table>
    <hr>


    <br>
	<div>Merci  de procéder au paiement depuis l'application.</div>


    <br><br>
    <center><img style="width:50%;height:auto;" src="{{ENV('APP_URL')}}otrade/img/logo-eyalocar.jpg"><br></center>

</div>
<center><br>{{env('APP_SLOGAN')}}</center>

</body>
</html>
