<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
</head>
<body style="background: #e5e5e5; padding: 30px;" >

<div style="max-width: 320px; margin: 0 auto; padding: 20px; background: #fff;">
	<h3>Conducteur - {{ENV('APP_NAME')}}</h3>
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
    <td style="font-weight:600;">Nom du soumissionnaire</td>
    <td>{{$data->driver_lastname}} {{$data->driver_firstname}}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Type de conducteur</td>
    <td>{{$data->driver_type}}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Adresse et contact</td>
    <td>{{$data->driver_city}},<br>{{$data->driver_address}}, <br>  {{$data->driver_phone_number}}, <br>{{$data->driver_email}}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Autres informations</td>
    <td>
    <a href="{{ENV('APP_URL')}}storage/app/public/Drivers/{{$data->driver_cip}}.jpg">Télécharger CIP</a><br>
    <a href="{{ENV('APP_URL')}}storage/app/public/Drivers/{{$data->driver_permis}}.jpg">Télécharger Permis</a><br>
    <a href="{{ENV('APP_URL')}}storage/app/public/Driver_{{$data->id}}/{{$data->driver_photo}}.jpg">Télécharger Photo de profil</a><br>
    </td>
  </tr>

</table>

    <hr>
     
    <div>     </div>


    <br>
	<div>Veuillez patientier pendant que nous traitons votre demande!</div>

    cliquez pour accéder aux <a href="{{ENV('APP_URL')}}list-drivers"> conducteurs</a>.

    <br><br>
    <center><img style="width:50%;height:auto;" src="{{ENV('APP_URL')}}otrade/img/logo-eyalocar.jpg"><br></center>

</div>
<center><br>{{env('APP_SLOGAN')}}</center>

</body>
</html>
