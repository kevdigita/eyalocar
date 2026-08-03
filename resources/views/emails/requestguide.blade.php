<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
</head>
<body style="background: #e5e5e5; padding: 30px;">

<div style="max-width: 320px; margin: 0 auto; padding: 20px; background: #fff;">
	<h3>Demande de guide - {{$data->firstname}} {{$data->lastname}}</h3>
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
    <td style="font-weight:600;">Demandeur</td>
    <td>{{$data->firstname}} {{$data->lastname}}</td>
  </tr>
  <tr>
    <td style="font-weight:600;">Téléphone</td>
    <td>{{$data->phone_number}}</td>
  </tr>
  <tr>
    <td style="font-weight:600;">Destination</td>
    <td>{{$data->country}}, {{$data->city}} @if($data->tourist_site) ({{$data->tourist_site}}) @endif</td>
  </tr>
  <tr>
    <td style="font-weight:600;">Langue souhaitée</td>
    <td>{{$data->language}}</td>
  </tr>
  <tr>
    <td style="font-weight:600;">Type de service</td>
    <td>{{$data->service_type}}</td>
  </tr>
  <tr>
    <td style="font-weight:600;">Expérience minimum</td>
    <td>{{$data->experience_min}}</td>
  </tr>


</table>

    <hr>
    Cliquez
    <a href="{{ENV('APP_URL')}}view-requestguides?request_id={{$data->id}}"> ici </a>
       pour accéder à  cette demande.
    <br>





    <br><br>
    <center><img style="width:50%;height:auto;" src="{{ENV('APP_URL')}}otrade/img/logo-eyalocar.jpg"><br></center>

</div>
<center><br>{{env('APP_SLOGAN')}}</center>

</body>
</html>
