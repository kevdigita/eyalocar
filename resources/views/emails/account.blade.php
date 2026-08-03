<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
</head>
<body style="background: #e5e5e5; padding: 30px;" >

<div style="max-width: 320px; margin: 0 auto; padding: 20px; background: #fff;">
	<h3>Demande de suppression de compte - {{ENV('APP_NAME')}}</h3>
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


Je viens par ce message demande la fermeture de mon compte à ce nom d'utilisateur:

<table id="customers">
  <tr>
    <td style="font-weight:600;">Nom d'utilisateur (email)</td>
    <td>{{$data['email']}}</td>
  </tr>


</table>
    <hr>


    <br>
	<div>Bienvenue sur  {{ENV('APP_NAME')}}!</div>

    cliquez pour accéder à <a href="{{ENV('APP_ROOT')}}login"> la plateforme</a>.

    <br><br>
    <center><img style="width:50%;height:auto;" src="{{ENV('APP_ROOT')}}img/logo-eyalocar.jpg"><br></center>

</div>
<center>{{ENV('APP_SLOGAN')}}<br></center>

</body>
</html>
