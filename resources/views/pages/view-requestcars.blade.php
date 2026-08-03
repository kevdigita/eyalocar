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
    @include('layouts.navbars.auth.topnav', ['title' => 'Demande de véhicule'])
    
    <div class="container-fluid py-4">
    <div class="row">
      <div class="card col-md-12">
      <h6 >{{$requestcar->firstname.' '.$requestcar->lastname}} ({{$requestcar->budget}} XOF)</h6>
      <h6>{{$requestcar->city.', '.$requestcar->address}}</h6>
      <h6 >{{$requestcar->phone_number.', '.$requestcar->email}}</h6>
      <h6 >{{$requestcar->year_minimum.' - '.$requestcar->year_maximum}} ({{$requestcar->category_name}})</h6>
      
      <div class="card-body">
        <div class="table-responsive">
          @if($requestcar->status=="Pending")
          <table id="customers">
            <tr>
            <th>Informations</th>
            <th>Propriétaire</th>
            <th>Envoyé?</th> 
            </tr>
            @foreach($cars as $car)
            <tr>
              <td class="align-middle text-center text-sm">
                
                <img style="height:200px; border-radius:20px;padding:20px;" src="/storage/app/public/Car_{{$car->id}}/{{$car->car_exterior_img}}.jpg" class="circle"> <br>
                {{$car->car_name}} - A partir de {{$car->car_price}} XOF<br>
                {{$car->category_name}} - {{$car->car_year}}
                
              </td>
              <td class="align-middle text-center text-sm">
                {{$car->firstname}} {{$car->lastname}} <br>
                <b>Tel: {{$car->phone_number}} </b><br>
                <b>Immat.. : {{$car->car_reg_no}} </b><br>

                {{$car->email}} <br>
                {{$car->type_identifier}} {{$car->identifier}} <br>


                </td>
              <td>

              
              <input type="checkbox" name="action{{$car->id}}" id="action{{$car->id}}" title="" value=""/>
              
              <script type="text/javascript">
              $("#action{{$car->id}}").change(function () {
                  if($(this).is(":checked")) {
                      var value = "00";
                  } else {
                      var value = "11";
                  }

                  $.ajax({
                      type: "POST",
                      headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                      url: "/add-rrcars",
                      data: {
                        car_id:{{$car->id}},
                        request_id:{{$requestcar->id}},
                          action: value // as you are getting in php $_POST['action1'] 
                      },
                  });
              });
              </script>
                
              </td>
            </tr>
            @endforeach 
            <tr>
            <center><a href="/send-rrcars?request_id={{$requestcar->id}}"><button class="btn btn-primary btn-sm ms-auto">Envoyer au demandeur</button></a></center>
            </tr>
            <tr>
            <center><a href="/sendno-rrcars?request_id={{$requestcar->id}}"><button class="btn btn-danger btn-sm ms-auto">Aucun véhicule disponible</button></a></center>
            </tr>
          </table>
          @elseif($requestcar->status=="Treated" or $requestcar->status=="Not available")

          <table id="customers">
            @foreach($rrcars as $car)
            <tr>
              <td class="align-middle text-center text-sm">
                  <img style="height:200px; border-radius:20px;padding:20px;" src="/storage/app/public/Car_{{$car->car_id}}/{{$car->car_exterior_img}}.jpg" class="circle">
                  <br>
                  @if($car->status=="not reserved")
                  <center style="color:orange;font-weight:600;">Non réservé</center>
                  @elseif($car->status=="reserved")
                  <center style="color:green;font-weight:600;"> Réservé</center>
                  @endif <br>
                {{$car->car_name}} - A partir de {{$car->car_price}} XOF<br>
                {{$car->category_name}} - {{$car->car_year}}
                
              </td>
              <td class="align-middle text-center text-sm">
                  {{$car->firstname}} {{$car->lastname}} <br>
                  <b>Tel: {{$car->phone_number}} </b><br>
                  <b>Immat.. : {{$car->car_reg_no}} </b><br>
                  {{$car->email}} <br>
                  {{$car->type_identifier}} {{$car->identifier}} <br>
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
