<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
</head>
<body style="background: #e5e5e5; padding: 30px;" >

<div style="max-width: 320px; margin: 0 auto; padding: 20px; background: #fff;">
	<h3>Support & Assistance - {{$data['objet']}}</h3>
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
    <td style="font-weight:600;">Objet</td>
    <td>{{$data['objet']}}</td>
  </tr>
  <tr>
    <td style="font-weight:600;">Nom & prénoms</td>
    <td>{{$data['nom']}}</td>
  </tr>
  <tr>
    <td style="font-weight:600;">Adresse e-mail</td>
    <td>{{$data['email_address']}}</td>
  </tr>
  <tr>
    <td style="font-weight:600;">Téléphone</td>
    <td>{{$data['telephone']}}</td>
  </tr>
  <tr>
    <td style="font-weight:600;">Niveau d'urgence</td>
    <td>{{$data['urgence']}}</td>
  </tr>



  <tr>
    <td style="font-weight:600;">Détails</td>
    <td><p>{{$data['message']}}</p></td>
  </tr>

</table>

    <hr>

    <div>     </div>


    <br>
	<div>Merci de traiter cette demande d'assistance!</div>



    <center><img style="width:50%;height:auto;" src="{{ENV('APP_URL')}}otrade/img/logo-eyalocar.jpg"><br></center>

</div>
<center><br>{{env('APP_SLOGAN')}}</center>

</body>
</html>
