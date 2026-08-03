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




<table id="customers">
  <tr>
    <td style="font-weight:600;">Nom du guide</td>
    <td>{{$data->guide_lastname}} {{$data->guide_firstname}}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Nationalité / Pays de résidence</td>
    <td>{{$data->guide_nationality}}, {{$data->guide_country}}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Contact</td>
    <td>{{$data->guide_email}}, <br>WhatsApp : {{$data->guide_whatsapp}}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Langues parlées</td>
    <td>{{ implode(', ', $data->guide_languages ?? []) }}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Spécialités</td>
    <td>{{ implode(', ', $data->guide_specialties ?? []) }}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Expérience</td>
    <td>{{$data->guide_experience_years}} an(s)</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Autres informations</td>
    <td>
    @if($data->guide_certification_file)
    <a href="{{ENV('APP_URL')}}storage/app/public/Guides/{{$data->guide_certification_file}}.jpg">Télécharger le diplôme/certification</a><br>
    @endif
    <a href="{{ENV('APP_URL')}}storage/app/public/Guide_{{$data->id}}/{{$data->guide_photo}}.jpg">Télécharger Photo de profil</a><br>
    </td>
  </tr>

</table>

    <hr>

    <div>     </div>


    <br>
	<div>Veuillez patientier pendant que nous traitons votre demande!</div>

    cliquez pour accéder aux <a href="{{ENV('APP_URL')}}list-guides"> guides</a>.

    <br><br>
    <center><img style="width:50%;height:auto;" src="{{ENV('APP_URL')}}otrade/img/logo-eyalocar.jpg"><br></center>

</div>
<center><br>{{env('APP_SLOGAN')}}</center>

</body>
</html>
