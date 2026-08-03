@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Demande de guide'])
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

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

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Demande de guide'])

    <div class="container-fluid py-4">
    <div class="row">
      <div class="card col-md-12">
      <h6 class="card-header">{{$requestguide->firstname.' '.$requestguide->lastname}}</h6>
      <h6>{{$requestguide->country}}@if($requestguide->city), {{$requestguide->city}}@endif @if($requestguide->tourist_site) ({{$requestguide->tourist_site}}) @endif — Langue: {{$requestguide->language}}</h6>

      <div class="card-body">
        <div class="table-responsive">
          @if($requestguide->status=="Pending")
          <table id="customers">
            <tr>
              <th>Informations</th>
              <th>Envoyé?</th>
            </tr>
            @foreach($guides as $guide)
            <tr>
              <td style="">
              <div class="row">
                <div class="col-lg-3">
                </div>
                <div class="col-lg-3">
                  <center> <img style="height:150px; border-radius:20px;padding:20px;" src="/storage/app/public/Guide_{{$guide->id}}/{{$guide->guide_photo}}.jpg" class="circle"> </center>
                </div>
                <div class="col-lg-6">
                {{$guide->guide_firstname.' '.$guide->guide_lastname }} - Contacts: {{$guide->guide_whatsapp.' '.$guide->guide_email}}<br>
                Langues: {{ implode(', ', $guide->guide_languages ?: []) }} - Pays: {{$guide->guide_country}}
                </div>
              </td>
              <td>

              <input type="checkbox" name="action{{$guide->id}}" id="action{{$guide->id}}" title="" value=""/>

              <script type="text/javascript">
              $("#action{{$guide->id}}").change(function () {
                  if($(this).is(":checked")) {
                      var value = "00";
                  } else {
                      var value = "11";
                  }

                  $.ajax({
                      type: "POST",
                      headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                      url: "/add-rrguides",
                      data: {
                        guide_id:{{$guide->id}},
                        request_id:{{$requestguide->id}},
                          action: value
                      },
                  });
              });
              </script>

              </td>
            </tr>
            @endforeach
            <tr>
            <center><a href="/send-rrguides?request_id={{$requestguide->id}}"><button class="btn btn-primary btn-sm ms-auto">Envoyer au demandeur</button></a></center>
            </tr>

            <tr>
            <center><a href="/sendno-rrguides?request_id={{$requestguide->id}}"><button class="btn btn-danger btn-sm ms-auto">Aucun guide disponible</button></a></center>
            </tr>
          </table>
          @elseif($requestguide->status=="Treated")

          <table id="customers">
            @foreach($rrguides as $guide)
            <tr>
              <td style="">
              <div class="row">
                <div class="col-lg-3">
                </div>
                <div class="col-lg-3">
                  <center> <img style="height:150px; border-radius:20px;padding:20px;" src="/storage/app/public/Guide_{{$guide->id}}/{{$guide->guide_photo}}.jpg" class="circle"> </center>
                </div>
                <div class="col-lg-6">
                  @if($guide->status=="not reserved")
                  <center style="color:orange;font-weight:600;">Non réservé</center>
                  @elseif($guide->status=="reserved")
                  <center style="color:green;font-weight:600;"> Réservé</center>
                  @endif
                  {{$guide->guide_firstname.' '.$guide->guide_lastname }} - Contacts: {{$guide->guide_whatsapp.' '.$guide->guide_email}}<br>
                  Langues: {{ implode(', ', json_decode($guide->guide_languages ?? '[]', true) ?: []) }} - Pays: {{$guide->guide_country}}

                </div>
              </td>
            </tr>
            @endforeach

          </table>

          @endif
          </div>
        </div>
      </div>
    </div>


        @include('layouts.footers.auth.footer')
    </div>

@endsection
