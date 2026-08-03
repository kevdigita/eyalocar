@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Liste de guides'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Liste de guides'])
    <div class="container-fluid py-4">
    <div class="row">
            <div class="card col-md-12">
                <h2 class="card-header">Guides touristiques</h2>
                @if(isset($success))
                <p style="color:green;">{{$success}}</p>
                @endif
                @if(isset($err))
                <p style="color:red;">{{$err}}</p>
                @endif

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-dark">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Nom et informations</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Langues / Spécialités</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Statut</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Action<th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $cnt=0;?>
                            @foreach($guides as $c)
                            <?php $cnt+=1;?>
                                <tr>
                                <td class="align-middle text-center text-sm">
                                    <?php echo $cnt;?>
                                </td>
                                <td>
                                    {{$c->guide_firstname}} {{$c->guide_lastname}} <br> {{$c->guide_whatsapp}}
                                    <br> {{$c->guide_email}}
                                </td>

                                <td class="align-middle text-center text-sm">
                                    {{ implode(', ', json_decode($c->guide_languages ?? '[]', true) ?: []) }}
                                    <br>
                                    {{ implode(', ', json_decode($c->guide_specialties ?? '[]', true) ?: []) }}
                                </td>

                                <td class="align-middle text-center text-sm">
                                    {{$c->guide_status}}
                                </td>

                                <td>

                                        @if((Auth::user()->role=='admin' or Auth::user()->role=="logistique") and $c->guide_status == 'Pending')
                                        <a href  ="/publish-guides?id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-edit"></i>
                                                Publier
                                        </a>
                                        @endif

                                        @if(($c->guide_status == 'Pending' and $c->guide_user == Auth::user()->id ) or Auth::user()->role=='admin')
                                        <a href  ="/edit-guides?guide_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-edit"></i>
                                                Mettre à jour
                                        </a>
                                        @endif

                                        @if(Auth::user()->role=='admin' or Auth::user()->role=='logistique')
                                        <a href  ="/delete-guides?id={{$c->id}}" class="text-sm" style="margin-left:20px;">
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
