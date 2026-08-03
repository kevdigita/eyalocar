@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Liste de paiements'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Liste de paiements'])
    <div class="container-fluid py-4">
    <div class="row">
            <div class="card col-md-12">
                <h2 class="card-header">Paiements</h2>

                <div class="card-body">
                    <div class="table-responsive">
                    <!-- Projects table -->
                        <table class="table align-items-center table-flush">
                            <thead class="thead-dark">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Nom</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Référence</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Montant</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Etat</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Validation</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $cnt=0;?>
                            @foreach($p as $c)
                            <?php $cnt+=1;?>
                                <tr>
                                <td class="align-middle text-center text-sm">
                                    <?php echo $cnt;?>
                                </td>
                                <td class="align-middle text-center text-sm">
                                    {{$c->lastname}}  {{$c->firstname}}
                                </td>
                                <td class="align-middle text-center text-sm">
                                    {{$c->payment_reference}} <b>( payé par {{$c->payment_method}} ) </b>
                                </td>
                                
                                <td class="align-middle text-center text-sm">
                                    {{$c->payment_amount}} XOF  
                                </td>

                               
                                
                                <td class="align-middle text-center text-sm">
                                   
                                        @if($c->payment_status == 'Verified')
                                        
                                           <?php echo '<span class="badge badge-sm bg-gradient-success">Réussi</span>'; ?>

                                           @elseif($c->payment_status == 'Pending')
                        
                                            <?php echo '<span class="badge badge-sm bg-gradient-secondary">En attente</span>'; ?>
                                            @elseif($c->payment_status == 'Failed')
                        
                                            <?php echo '<span class="badge badge-sm bg-gradient-danger">Echoué</span>'; ?>
                                        @endif
                                </td>

                                <td class="align-middle text-center text-sm">
                                   
                                        @if($c->admin_validation == 'Validated')
                                        
                                           <?php echo '<span class="badge badge-sm bg-gradient-success">Validé</span>'; ?>

                                           @elseif($c->admin_validation == 'Pending')
                        
                                            <?php echo '<span class="badge badge-sm bg-gradient-secondary">En attente</span>'; ?>
                                            @elseif($c->admin_validation == 'Invalidated')
                        
                                            <?php echo '<span class="badge badge-sm bg-gradient-danger">Invalidé</span>'; ?>
                                        @endif
                                </td>

                                <td class="align-middle text-center text-sm">
                                
                                    @if((Auth::user()->role=="admin" or Auth::user()->role=="commercial") and $payment_status="Pending")

                                        <a href  ="/verify-payments?payment_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-edit"></i> 
                                                Réussite?
                                        </a>

                                        <a href  ="/reject-payments?payment_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-edit"></i> 
                                                Echec?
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
