<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
</head>
<body style="background: #e5e5e5; padding: 30px;" >

<div style="max-width: 320px; margin: 0 auto; padding: 20px; background: #fff;">
	<h3>Ajout de véhicule à la flotte - {{ENV('APP_NAME')}}</h3>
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
    <td style="font-weight:600;">Immatriculation</td>
    <td>{{$data->car_reg_no}}</td>
  </tr>



  <tr>
    <td style="font-weight:600;">Nom du soumissionnaire</td>
    <td>{{$data->lastname}} {{$data->firstname}}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Adresse et contact</td>
    <td>{{$data->city}},  {{$data->phone_number}}, {{$data->email}}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Autres informations</td>
    <td>{{$data->type_identifier}} {{$data->identifier}}</td>
  </tr>




</table>
<p>
    Cliquez pour accéder au <a href="{{ENV('APP_URL')}}see-cars?car_id={{ $data->id }}"> véhicule ajouté</a>.
  </p>

    <hr>

    <div>     </div>


    <br>
	<div>
        Merci pour votre pré-souscription !<br>

        <p>Veuillez vous rendre à notre agence pour valider votre véhicule en prenant rendez-vous.
        Cette étape nous permettra de confirmer vos informations et de prendre des photos afin de
        finaliser votre souscription.</p>

        <p>📞 Contact : 01 52 47 95 95 (<a href="https://wa.me/22952479595">Whatsapp</a>)</p>

        <p>À bientôt avec <a href="{{ENV('APP_URL')}}">Eyalocar</a> !</p></div>



    <br><br>
    <center><img style="width:50%;height:auto;" src="{{ENV('APP_URL')}}otrade/img/logo-eyalocar.jpg"><br></center>

</div>
<center><br>{{env('APP_SLOGAN')}}</center>

</body>
</html>
