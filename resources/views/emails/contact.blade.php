<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
</head>
<body style="background: #e5e5e5; padding: 30px;" >

<div style="max-width: 320px; margin: 0 auto; padding: 20px; background: #fff;">
	<h3>Message - {{ENV('APP_NAME')}}</h3><br>
	<div>Nom: {{ $data['nom'] }}</div>
	<div>Email: {{ $data['email'] }}</div>
    	<div>Téléphone : {{ $data['telephone'] }}</div>

	<div>Message: {{ $data['message'] }}</div>

	<br>


	<div>Veuillez patientier pendant que nous traitons votre requête !</div>
</div>

<center><img style="width:90%;height:auto;" src="{{ENV('APP_URL')}}otrade/img/logo-eyalocar.jpg"><br><br>{{env('APP_SLOGAN')}}</center>


</body>
</html>
