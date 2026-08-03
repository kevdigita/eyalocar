@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Demande de véhicule'])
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
    @include('layouts.navbars.auth.topnav', ['title' => 'Demande de conducteur'])
    
    <div class="container-fluid py-4">
    <div class="row">
      <div class="card col-md-12">
      <h6 class="card-header">{{$requestdriver->firstname.' '.$requestdriver->lastname}}</h6>
      <h6>{{$requestdriver->tranche_age}} ({{$requestdriver->permis}})</h6>
      
      <div class="card-body">
        <div class="table-responsive">
          @if($requestdriver->status=="Pending")
          <table id="customers">
            <tr>
              <th>Informations</th>
              <th>Envoyé?</th> 
            </tr>
            @foreach($drivers as $driver)
            <tr>
              <td style="">
              <div class="row">
                <div class="col-lg-3">
                </div>
                <div class="col-lg-3">
                  <center> <img style="height:150px; border-radius:20px;padding:20px;" src="/storage/app/public/Driver_{{$driver->id}}/{{$driver->driver_photo}}.jpg" class="circle"> </center>
                </div>
                <div class="col-lg-6">
                {{$driver->driver_firstname.' '.$driver->driver_lastname }} - Contacts: {{$driver->driver_phone_number.' '.$driver->driver_email}}<br>
                {{$driver->driver_type}} - Adresse: {{$driver->driver_city.', '.$driver->driver_address}}
                </div>
              </td>
              <td>

              
              <input type="checkbox" name="action{{$driver->id}}" id="action{{$driver->id}}" title="" value=""/>
              
              <script type="text/javascript">
              $("#action{{$driver->id}}").change(function () {
                  if($(this).is(":checked")) {
                      var value = "00";
                  } else {
                      var value = "11";
                  }

                  $.ajax({
                      type: "POST",
                      headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                      url: "/add-rrdrivers",
                      data: {
                        driver_id:{{$driver->id}},
                        request_id:{{$requestdriver->id}},
                          action: value // as you are getting in php $_POST['action1'] 
                      },
                  });
              });
              </script>
                
              </td>
            </tr>
            @endforeach 
            <tr>
            <center><a href="/send-rrdrivers?request_id={{$requestdriver->id}}"><button class="btn btn-primary btn-sm ms-auto">Envoyer au demandeur</button></a></center>
            </tr>

            <tr>
            <center><a href="/sendno-rrdrivers?request_id={{$requestdriver->id}}"><button class="btn btn-danger btn-sm ms-auto">Aucun conducteur disponible</button></a></center>
            </tr>
          </table>
          @elseif($requestdriver->status=="Treated")

          <table id="customers">
            @foreach($rrdrivers as $driver)
            <tr>
              <td style="">
              <div class="row">
                <div class="col-lg-3">
                </div>
                <div class="col-lg-3">
                  <center> <img style="height:150px; border-radius:20px;padding:20px;" src="/storage/app/public/Driver_{{$driver->id}}/{{$driver->driver_photo}}.jpg" class="circle"> </center>
                </div>
                <div class="col-lg-6">
                  @if($driver->status=="not reserved")
                  <center style="color:orange;font-weight:600;">Non réservé</center>
                  @elseif($driver->status=="reserved")
                  <center style="color:green;font-weight:600;"> Réservé</center>
                  @endif
                  {{$driver->driver_firstname.' '.$driver->driver_lastname }} - Contacts: {{$driver->driver_phone_number.' '.$driver->driver_email}}<br>
                {{$driver->driver_type}} - Adresse: {{$driver->driver_city.', '.$driver->driver_address}}
                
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
