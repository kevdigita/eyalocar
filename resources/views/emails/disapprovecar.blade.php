<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
</head>
<body style="background: #e5e5e5; padding: 30px;" >

<div style="max-width: 320px; margin: 0 auto; padding: 20px; background: #fff;">
	<h3>Véhicule - {{ENV('APP_NAME')}}</h3>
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

<div>Cher partenaire, votre demande d'ajout de véhicule à la flotte {{ENV('APP_NAME')}} n'a pas été approuvée.<br>
Veuillez contacter notre service client au <b> +229 96291414 / +229 64640404 </b> Afin de  réajuster votre Profil s'il vous plaît.</div>

    <br>

<table id="customers">
<tr>
    <td style="font-weight:600;">Nom du véhicule</td>
    <td>{{$data->car_name}}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Immatriculation</td>
    <td>{{$data->car_reg_no}}</td>
  </tr>

  <tr>Nous vous remercions pour votre confiance.</tr>

  
</table>

    <hr>
     
    <div>     </div>


    <br>
	<div></div>

    cliquez pour accéder au <a href="{{ENV('APP_URL')}}see-cars?car_id={{ $data->id }}"> véhicule</a>.

    <br><br>
    <center><img style="width:50%;height:auto;" src="{{ENV('APP_URL')}}otrade/img/logo-eyalocar.jpg"><br></center>

</div>
<center><br>{{env('APP_SLOGAN')}}</center>

</body>
</html>
