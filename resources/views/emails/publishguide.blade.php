<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
</head>
<body style="background: #e5e5e5; padding: 30px;" >

<div style="max-width: 320px; margin: 0 auto; padding: 20px; background: #fff;">
	<h3>Guide - {{ENV('APP_NAME')}}</h3>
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


<div>Cher partenaire, votre profil de guide touristique, {{$data->guide_firstname}} {{$data->guide_lastname}}, a été accepté et publié sur la plateforme avec succès.
Veuillez vous connecter à la section ''Guides'' sur notre application afin de le voir.
</div>

<table id="customers">

  <tr>Nous vous remercions pour votre confiance.</tr>

</table>

    <hr>

    <div>     </div>


    <br>
	<div></div>

    cliquez pour accéder au <a href="{{ENV('APP_URL')}}list-guide?guide_id={{ $data->id }}"> profil publié</a>.

    <br><br>
    <center><img style="width:50%;height:auto;" src="{{ENV('APP_URL')}}otrade/img/logo-eyalocar.jpg"><br></center>

</div>
<center><br>{{env('APP_SLOGAN')}}</center>

</body>
</html>
