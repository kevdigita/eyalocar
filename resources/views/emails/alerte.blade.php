<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
</head>
<body style="background: #e5e5e5; padding: 30px;" >

<div style="max-width: 320px; margin: 0 auto; padding: 20px; background: #fff;">
	<h3>Alerte Assurance / Visite technique - {{$data->alerte_name}}</h3>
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
    <td style="font-weight:600;">Type d'alerte</td>
    <td>{{$data->alerte_type}}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Informations sur le véhicule</td>
    <td>{{$data->alerte_car_informations}}</td>
  </tr>

    <tr>
    <td style="font-weight:600;">Date d'expiration</td>
    <td>{{$data->alerte_date}}</td>
  </tr>
</table>

    <hr>
    Veuillez 
    <a href="{{ENV('APP_URL')}}confirm-alertes?alerte_id={{$data->id * strlen($data->alerte_email)}}&alerte_email={{$data->alerte_email}}"> confirmer </a>
       ce mail.


    
    <br>

    <hr>
    Vous pouvez 
    <a href="{{ENV('APP_URL')}}stop-alertes?alerte_id={{$data->id * strlen($data->alerte_email)}}&alerte_email={{$data->alerte_email}}"> rejeter</a>
       cette alerte si vous ne souhaitez pas recevoir des notifications.




    <br><br>
    <center><img style="width:50%;height:auto;" src="{{ENV('APP_URL')}}otrade/img/logo-eyalocar.jpg"><br></center>

</div>
<center><br>{{env('APP_SLOGAN')}}</center>

</body>
</html>
