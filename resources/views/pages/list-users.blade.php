@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Liste des utilisateurs'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Liste des utilisateurs'])
    <div class="container-fluid py-4">
    <div class="row">

            <div class="card col-md-12">
                <h2 class="card-header">Utilisateurs - staff</h2>

                <div class="card-body">
                    <div class="table-responsive">
                    <!-- Projects table -->
                        <table class="table align-items-center table-flush">
                            <thead class="thead-dark">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Nom</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Identifiants</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">E-mail</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Téléphone</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Adresse<th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $cnt=0;?>
                            @foreach($staffs as $s)
                            <?php $cnt+=1;?>
                                <tr>
                                <td class="align-middle text-center text-sm">
                                    <?php echo $cnt;?>
                                </td>
                                <td>
                                    {{$s->firstname ?? ''}} {{$s->lastname ?? ''}}
                                </td>
                                <td class="align-middle text-center text-sm">
                                    {{$s->type_identifier ?? ''}} {{$s->identifier ?? ''}}
                                </td>
                                
                                <td class="align-middle text-center text-sm">
                                    {{$s->email}}
                                </td>
                                
                                <td class="align-middle text-center text-sm">
                                    {{$s->phone_number ?? ''}}
                                </td>
                                <td>
                                    {{$s->city ?? ''}}     {{$s->address ?? ''}}    
                                </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>    
            </div>
            <hr style="margin-top:20px;margin-bottom:20px;">
            <div class="card col-md-12">
                <h2 class="card-header">Utilisateurs - client</h2>

                <div class="card-body">
                    <div class="table-responsive">
                    <!-- Projects table -->
                        <table class="table align-items-center table-flush">
                            <thead class="thead-dark">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Nom</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Identifiants</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">E-mail</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Téléphone</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Adresse<th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $cnd=0;?>
                            @foreach($clients as $s)
                            <?php $cnd+=1;?>
                                <tr>
                                <td class="align-middle text-center text-sm">
                                    <?php echo $cnd;?>
                                </td>
                                <td>
                                    {{$s->firstname ?? ''}} {{$s->lastname ?? ''}}
                                </td>
                                <td class="align-middle text-center text-sm">
                                    {{$s->type_identifier ?? ''}} {{$s->identifier ?? ''}}
                                </td>
                                
                                <td class="align-middle text-center text-sm">
                                    {{$s->email}}
                                </td>
                                
                                <td class="align-middle text-center text-sm">
                                    {{$s->phone_number ?? ''}}
                                </td>
                                <td>
                                    {{$s->city ?? ''}}     {{$s->address ?? ''}}    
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
