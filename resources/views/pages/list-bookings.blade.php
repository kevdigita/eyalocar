@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Liste des réservations'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Liste de réservations'])
    <div class="container-fluid py-4">
    <div class="row">
            <div class="card col-md-12">
                <h2 class="card-header">Réservations</h2>

                <div class="card-body">
                    <div class="table-responsive">
                    <!-- Projects table -->
                        <table class="table align-items-center table-flush">
                            <thead class="thead-dark">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Nom du véhicule</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Immatriculation No.</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Nom de la société / personne</th>
                                @if(Auth::user()->role=="admin" or Auth::user()->role=="commercial")
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">A partir de ...</th>
                                @endif
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Période de réservation</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Montant total</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Montant payé</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Montant restant</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Statut</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $cnt=0;?>
                            @foreach($bookings as $c)
                            <?php $cnt+=1;?>
                                <tr>
                                <td class="align-middle text-center text-sm">
                                    <?php echo $cnt;?>
                                </td>
                                <td>
                                    {{$c->car_name}}
                                </td>
                                <td class="align-middle text-center text-sm">
                                    {{$c->car_reg_no}}
                                </td>

                                <td class="align-middle text-center text-sm">
                                    {{$c->booking_society}}
                                </td>
                               
                               @if(Auth::user()->role=="admin" or Auth::user()->role=="commercial")
                                <td class="align-middle text-center text-sm">
                                    {{$c->booking_price}} XOF
                                </td>
                                @endif

                                <td class="align-middle text-center text-sm">
                                   Du {{$c->booking_de}} au  {{$c->booking_dd}}
                                </td>

                                <td class="align-middle text-center text-sm">
                                    {{$c->booking_amount}} XOF
                                </td>

                                <td class="align-middle text-center text-sm" style="color:green;">
                                    <b>{{$c->total_payments}} XOF</b>
                                </td>

                                <td class="align-middle text-center text-sm" style="color:red;">
                                    <b>{{$c->remaining_amount}} XOF</b>
                                    @if((Auth::user()->role=="admin" or Auth::user()->role=="commercial") and $c->booking_status != 'Paid')
                                        <a href  ="/remind-payment?booking_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-paper-plane"></i> 
                                                Relancer
                                        </a>
                                    @endif
                                </td>
                                
                                <td class="align-middle text-center text-sm">
                                   
                                        @if($c->booking_status == 'Approved')
                                        
                                        <?php echo '<span class="badge badge-sm bg-gradient-warning">Approuvé</span>';?>
                                        
                                        @elseif($c->booking_status == 'Confirmed')

                                        <?php echo '<span class="badge badge-sm bg-gradient-success">Confirmé</span>';?>
                                        
                                        @elseif($c->booking_status == 'Disapproved')

                                        <?php echo '<span class="badge badge-sm bg-gradient-danger">Rejeté</span>';?>


                                        @elseif($c->booking_status == 'Paid')
                                        
                                           <?php echo '<span class="badge badge-sm bg-gradient-secondary">Payée</span>'; ?>

                                        @elseif($c->booking_status == 'Pending')
                        
                                        <?php echo '<span class="badge badge-sm bg-gradient-secondary">En attente</span>'; ?>
                                        @endif
                                        
                                 
                                </td>
                                <td>
                                        <a href  ="/see-bookings?booking_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-eye"></i>
                                                Voir
                                        </a>
                                        
                                        @if($c->booking_status == 'Pending' and (Auth::user()->role=="admin" or Auth::user()->role=="commercial"))
                                        <a href  ="/approve-bookings?booking_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-edit"></i> 
                                                Approuver
                                        </a>
                                        @endif

                                        @if($c->booking_status == 'Pending' and (Auth::user()->role=="admin" or Auth::user()->role=="commercial"))
                                        <a href  ="/disapprove-bookings?booking_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-edit"></i> 
                                                Rejeter
                                        </a>
                                        @endif

                                        @if($c->booking_status == 'Approved' and Auth::user()->id==$c->booking_user)
                                        <a href  ="/confirm-bookings?booking_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-edit"></i> 
                                                Confirmer
                                        </a> 
                                        @endif

                                        @if($c->booking_status == 'Confirmed' and Auth::user()->id==$c->booking_user)
                                        <a href  ="/pay-bookings?booking_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-edit"></i> 
                                                Payer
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
