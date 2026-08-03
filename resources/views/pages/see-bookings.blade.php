@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Réservations'])
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Réservations'])
    
    <div class="container-fluid py-4">
    <div class="row">
            <div class="card col-md-12">
                <h2 class="card-header">{{$c->car_name}} ({{$c->booking_amount}} XOF)</h2>
                @if($c->booking_status == 'Confirmed' and Auth::user()->id==$c->booking_user)
                <center><a href="/pay-bookings?booking_id={{$c->id}}"><button class="btn btn-primary btn-sm ms-auto">Payer</button></a></center>
                @endif

                @if($c->booking_status == 'Approved' and Auth::user()->id==$c->booking_user)
                <center><a href="/confirm-bookings?booking_id={{$c->id}}"><button class="btn btn-primary btn-sm ms-auto">Payer</button></a></center>
                @endif

                @if($c->booking_status == 'Pending' and (Auth::user()->role=="admin" or Auth::user()->role=="commercial"))
                <center><a href="/approve-bookings?booking_id={{$c->id}}"><button class="btn btn-primary btn-sm ms-auto">Approuver</button></a></center>
                <center><a href="/disapprove-bookings?booking_id={{$c->id}}"><button class="btn btn-secondary btn-sm ms-auto">Envoyer la liste des véhicules</button></a></center>
                @endif
                <div class="row">
                        <div class="col-lg-4 order-lg-2">
                               <center> <img style="height:150px; border-radius:20px;" src="/storage/app/public/Car_{{$c->booking_car}}/{{$c->car_exterior_img}}.jpg" class="circle"> </center>
                        </div>

                      
                        
                        <!--
                        <div class="col-lg-4 order-lg-2">
                        <center><img style="height:150px; border-radius:20px;" src="/storage/app/public/Car_{{$c->booking_car}}/{{$c->car_rear_img}}.jpg" class="circle"></center>
                        </div>

                        <div class="col-lg-4 order-lg-2">
                        <center><img style="height:150px; border-radius:20px;" src="/storage/app/public/Car_{{$c->booking_car}}/{{$c->car_front_img}}.jpg" class="circle"> </center>
                        </div>
-->
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                    <!-- Projects table -->
                        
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
  
    <th></th>
    <th>Valeurs</th>
    
  </tr>
  <tr>
    <td style="font-weight:600;">Nom du véhicule</td>
    <td>{{$c->car_name}}</td>
  </tr>

<!--  <tr>
    <td style="font-weight:600;">Immatriculation</td>
    <td>{{$c->car_reg_no}}</td>
  </tr>-->

  <tr>
    <td style="font-weight:600;">Période de réservation</td>
    <td>Du {{$c->booking_de}} au {{$c->booking_dd}}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Heure d'embarquement</td>
    <td>{{$c->booking_he}}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Lieu d'embarquement</td>
    <td>{{$c->booking_le}}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Lieu de destination</td>
    <td>{{$c->booking_ld}}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Description du trajet</td>
    <td>{{$c->booking_circuit}}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Nombre de jours</td>
    <td>{{$c->booking_days}}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">A partir de ...</td>
    <td>{{$c->booking_price}} XOF</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Montant de la réservation</td>
    <td>{{$c->booking_amount}} XOF</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Nom de la société / personne</td>
    <td>{{$c->booking_society}}</td>
  </tr>

  <tr>
    <td style="font-weight:600;">Adresse et contact</td>
    <td>IFU : {{$c->booking_ifu}},  {{$c->booking_phone_number}}, {{$c->email}}</td>
  </tr>
</table>

@if(Auth::user()->role=="admin" or Auth::user()->role=="commercial")
                    <!--TABLEA DE L'ADMINISTRATEUR-->
                    <br> <br>
                    
                    <!-- Projects table -->
                        <table class="table align-items-center table-flush">
                            <thead class="thead-dark">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Nom</th>
                                <!--<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Immatriculation No.</th>-->
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Catégorie - Image</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Informations - propriétaire</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Action<th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $cnt=0;?>
                            @foreach($cars as $c)
                            <?php $cnt+=1;?>
                                <tr>
                                <td class="align-middle text-center text-sm">
                                    <?php echo $cnt;?>
                                    @if($c->car_status == 'Available')
                                    <input type="checkbox" checked name="action{{$c->id}}" id="action{{$c->id}}" title="" value=""/>
                                    @endif
                                    @if($c->car_status == 'Hired')
                                    <input type="checkbox" name="action{{$c->id}}" id="action{{$c->id}}" title="" value=""/>
                                    @endif

                                    <script type="text/javascript">
                                    $("#action{{$c->id}}").change(function () {

                                        if($(this).is(":checked")) {
                                            var value = "00";
                                        } else {
                                            var value = "11";
                                        }

                                        
                                        $.ajax({
                                            type: "POST",
                                            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                            url: "/update-cars-by-category",
                                            data: {
                                                car_id:{{$c->id}},
                                                action: value // as you are getting in php $_POST['action1'] 
                                            },
                          
                                        });
                                    });
                                    </script>
                                </td>
                                <td>
                                    {{$c->car_name}} - {{$c->car_year}}

                                </td>
                               <!-- <td class="align-middle text-center text-sm">
                                    {{$c->car_reg_no}}
                                </td>-->
                                
                                <td class="align-middle text-center text-sm">
                                    {{$c->category_name}} <br><br>
                                    <center> <img style="height:150px; border-radius:20px;" src="/storage/app/public/Car_{{$c->id}}/{{$c->car_exterior_img}}.jpg" class="circle"> </center>

                                </td>
                                
                                <td class="align-middle text-center text-sm">
                                {{$c->firstname}} {{$c->lastname}} <br>
                                <b>Tel: {{$c->phone_number}} </b><br>
                                {{$c->email}} <br>
                                {{$c->type_identifier}} {{$c->identifier}} <br>



                                </td>
                                <td>
                                        <a href  ="/see-cars?car_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-eye"></i>
                                                Voir
                                        </a>
                                        

                                        <a href  ="/rent-cars?car_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-edit"></i> 
                                            Réserver
                                        </a>
                                        @if(($c->car_status == 'Pending' and $c->car_owner == Auth::user()->id ) or Auth::user()->role=='admin' or Auth::user()->role=="commercial")
                                        <a href  ="/edit-cars?car_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-edit"></i> 
                                                Mettre à jour
                                        </a>
                                        

                                        <a href  ="/?delete-cars?id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-trash"></i> 
                                                Supprimer
                                        </a> 
                                        @endif       
                                </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                @endif




                    </div>
                </div>    
            </div>
        </div>
        
        
        @include('layouts.footers.auth.footer')
    </div>
           
            
@endsection
