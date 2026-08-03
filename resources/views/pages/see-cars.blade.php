@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Véhicules'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Véhicules'])
    
    <div class="container-fluid py-4">
    <div class="row">
            <div class="card col-md-12">
                <h2 class="card-header">{{$c->car_name}} - {{$c->car_year}}</h2>
               <!-- @if($c->car_status == 'Available')
                <center><a href="/rent-cars?car_id={{$c->id}}"><button class="btn btn-primary btn-sm ms-auto">Réserver</button></a></center>
                @endif -->

                @if($c->car_status == 'Pending' and (Auth::user()->role="admin" or Auth::user()->role=="logistique"))
                <center><a href="/approve-cars?car_id={{$c->id}}"><button class="btn btn-primary btn-sm ms-auto">Approuver</button></a></center>
                <center><a href="/disapprove-cars?car_id={{$c->id}}"><button class="btn btn-secondary btn-sm ms-auto">Rejeter</button></a></center>
                @endif

                <div class="row">
                        <div class="col-lg-3">
                               <center> <img style="height:150px; border-radius:20px;padding:20px;" src="/storage/app/public/Car_{{$c->id}}/{{$c->car_exterior_img}}.jpg" class="circle"> </center>
                        </div>
                        
                        <div class="col-lg-3">
                        <center><img style="height:150px; border-radius:20px;padding:20px;" src="/storage/app/public/Car_{{$c->id}}/{{$c->car_rear_img}}.jpg" class="circle"></center>
                        </div>

                        <div class="col-lg-3">
                        <center><img style="height:150px; border-radius:20px;padding:20px;" src="/storage/app/public/Car_{{$c->id}}/{{$c->car_front_img}}.jpg" class="circle"> </center>
                        </div>

                        <div class="col-lg-3">
                        <center><img style="height:150px; border-radius:20px;padding:20px;" src="/storage/app/public/Car_{{$c->id}}/{{$c->car_interior_img}}.jpg" class="circle"> </center>
                        </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                    <!-- Projects table -->
                        <table class="table align-items-center table-flush">
                            <thead class="thead-dark">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Nom</th>
                                <!--<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Immatriculation No.</th>-->
                                @if(Auth::user()->role=="admin" or Auth::user()->role=="logistique")
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">A partir de... @if(Auth::user()->role=="admin" or Auth::user()->role=="logistique"){{'- Prix proposé par le partenaire '}}@endif</th>
                                @endif
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Catégorie</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Disponibilité</th>
                                
                            </tr>
                            </thead>
                            <tbody>
                           
                                <tr>
                                <td>
                                    {{$c->car_name}} - {{$c->car_year}}
                                </td>
                               <!-- <td class="align-middle text-sm">
                                    {{$c->car_reg_no}}
                                </td>-->
                                
                                @if(Auth::user()->role=="admin")
                                <td class="align-middle text-sm">
                                    XOF {{$c->car_price}} @if(Auth::user()->role=="admin" or Auth::user()->role=="logistique") {{'- '.$c->car_price_by_staff}}@endif
                                </td>
                                @endif
                                <td class="align-middle  text-sm">
                                    {{$c->category_name}}
                                </td>
                                
                                <td class="align-middle text-center text-sm">
                                   
                                        @if($c->car_status == 'Available')
                                        
                                        <?php echo '<span class="badge badge-sm bg-gradient-success">Disponible</span>';?>
                                        
                                        @elseif($c->car_status == 'Hired')
                                        
                                           <?php echo '<span class="badge badge-sm bg-gradient-secondary">Indisponible</span>'; ?>

                                        @elseif($c->car_status == 'Pending')
                        
                                        <?php echo '<span class="badge badge-sm bg-gradient-secondary">En attente</span>'; ?>
                                        @endif
                                        
                                 
                                </td>
                                
                                </tr>
                           
                            </tbody>
                        </table>
                    </div>
                </div>    
            </div>
        </div>
        
        
        @include('layouts.footers.auth.footer')
    </div>
           
            
@endsection
