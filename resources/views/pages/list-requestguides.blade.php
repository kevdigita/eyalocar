@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Les demandes de guides'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Demandes de guides'])
    <div class="container-fluid py-4">
    <div class="row">
            <div class="card col-md-12">
                <h2 class="card-header">Demandes de guides</h2>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="" id="myTable">
                            <thead class="thead-dark">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Message</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Action<th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $cnt=0;?>
                            @foreach($requestguides as $c)
                            <?php $cnt+=1;?>
                                <tr>
                                <td class="align-middle text-center text-sm">
                                    <?php echo $cnt;?>
                                </td>
                                <td>
                                @if($c->status=='Pending')
                                    <center style="color:orange;font-weight:600;"> En attente</center>
                                @elseif($c->status=='Treated')
                                    <center style="color:green;font-weight:600;"> Traité</center>
                                @elseif($c->status=='Not available')
                                    <center style="color:red;font-weight:600;"> Pas de guide disponible!</center>
                                @endif
                                <b>Demandeur: </b>{{$c->firstname.' '.$c->lastname}} <br>
                                <b>Contacts: </b> {{$c->phone_number.', '.$c->email}}<br>
                                <b>Destination: </b>{{$c->country}}@if($c->city), {{$c->city}}@endif @if($c->tourist_site) ({{$c->tourist_site}}) @endif <br>
                                <b>Langue souhaitée:</b> {{$c->language}}<br>
                                <b>Type de service:</b> {{$c->service_type}}<br>
                                <b>Expérience minimum:</b> {{$c->experience_min}}<br>

                                </td>
                                <td>
                                    <a href  ="/view-requestguides?request_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                        <i class="fa fa-eye"></i>
                                            Voir
                                    </a>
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
