@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Liste de véhicules'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Liste de véhicules'])
    <div class="container-fluid py-4">
    <div class="row">
            <div class="card col-md-12">
                <h2 class="card-header">Véhicules</h2>
                @if(Auth::user()->role=="admin" or Auth::user()->role=="logistique")
                <center><a href="/form-cars"><button class="btn btn-primary btn-sm ms-auto">Ajouter</button></a></center>
                @endif

                <div class="card-body">
                    <div class="table-responsive">
                    <!-- Projects table -->
                        <table class="table align-items-center table-flush">
                            <thead class="thead-dark">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Nom</th>
                                <!--<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Immatriculation No.</th>-->
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Catégorie</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Disponibilité</th>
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
                                </td>
                                <td>
                                    {{$c->car_name}} - {{$c->car_year}}
                                </td>
                               <!-- <td class="align-middle text-center text-sm">
                                    {{$c->car_reg_no}}
                                </td>-->
                                
                                <td class="align-middle text-center text-sm">
                                    {{$c->category_name}}
                                </td>
                                
                                <td class="align-middle text-center text-sm">
                                   
                                        @if($c->car_status == 'Available')
                                        
                                        <?php echo '<span class="badge badge-sm bg-gradient-success">Disponible</span>';?>
                                        
                                        @elseif($c->car_status == 'Hired')
                                        
                                           <?php echo '<span class="badge badge-sm bg-gradient-secondary">Indisponible</span>'; ?>

                                        @elseif($c->car_status == 'Disapproved')

                                        <?php echo '<span class="badge badge-sm bg-gradient-danger">Rejeté</span>'; ?>

                                        @elseif($c->car_status == 'Pending')
                        
                                        <?php echo '<span class="badge badge-sm bg-gradient-secondary">En attente</span>'; ?>
                                        @endif
                                        
                                 
                                </td>
                                <td>
                                        <a href  ="/see-cars?car_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-eye"></i>
                                                Voir
                                        </a>
                                        

                                        <!--<a href  ="/rent-cars?car_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-edit"></i> 
                                            Réserver
                                        </a>-->
                                        @if(($c->car_status == 'Pending' and $c->car_owner == Auth::user()->id ) or Auth::user()->role=='admin' or Auth::user()->role=='logistique')
                                        <a href  ="/edit-cars?car_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-edit"></i> 
                                                Mettre à jour
                                        </a>
                                        

                                        <a href  ="/delete-cars?id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-trash"></i> 
                                                Supprimer
                                        </a> 
                                        @endif       
                                </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>    
            </div>
        </div>
        
        
        @include('layouts.footers.auth.footer')
    </div>
@endsection
