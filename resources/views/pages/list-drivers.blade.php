@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Liste de conducteurs'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Liste de conducteurs'])
    <div class="container-fluid py-4">
    <div class="row">
            <div class="card col-md-12">
                <h2 class="card-header">Conducteurs</h2>
                <!--
                @if(Auth::user()->role=="admin" or Auth::user()->role=="logistique")
                <center><a href="/form-drivers"><button class="btn btn-primary btn-sm ms-auto">Ajouter</button></a></center>
                @endif-->

                <div class="card-body">
                    <div class="table-responsive">
                    <!-- Projects table -->
                        <table class="table align-items-center table-flush">
                            <thead class="thead-dark">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Nom et informations</th>
                                <!--<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Immatriculation No.</th>-->
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Catégorie</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Action<th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $cnt=0;?>
                            @foreach($drivers as $c)
                            <?php $cnt+=1;?>
                                <tr>
                                <td class="align-middle text-center text-sm">
                                    <?php echo $cnt;?>
                                </td>
                                <td>
                                    {{$c->driver_firstname}} {{$c->driver_lastname}} <br> {{$c->driver_phone_number}}
                                    <br> {{$c->driver_email}}
                                </td>
                              
                                
                                <td class="align-middle text-center text-sm">
                                    {{$c->driver_type}}
                                </td>
                                
                                
                                <td>

                                        @if((Auth::user()->role=='admin' or Auth::user()->role=="logistique") and $c->driver_status == 'Pending')
                                        <a href  ="/publish-drivers?id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-edit"></i> 
                                                Publier
                                        </a>
                                        @endif
                                        
                                        @if(($c->driver_status == 'Pending' and $c->driver_user == Auth::user()->id ) or Auth::user()->role=='admin')
                                        <a href  ="/edit-drivers?driver_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-edit"></i> 
                                                Mettre à jour
                                        </a>
                                        @endif
                                        
                                        @if(Auth::user()->role=='admin' or Auth::user()->role=='logistique')
                                        <a href  ="/delete-drivers?id={{$c->id}}" class="text-sm" style="margin-left:20px;">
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
