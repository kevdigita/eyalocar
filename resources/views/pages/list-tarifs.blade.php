@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Liste de tarifs'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Liste de tarifs'])
    <div class="container-fluid py-4">
    <div class="row">
            <div class="card col-md-12">
                <h2 class="card-header">Catégories - Tarifs</h2>
                @if(Auth::user()->role=="admin" or Auth::user()->role=="logistique" or Auth::user()->role=="commercial")
                <center><a href="/form-tarifs"><button class="btn btn-primary btn-sm ms-auto">Ajouter</button></a></center>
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
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Tarif</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Reduction</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Action<th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $cnt=0;?>
                            @foreach($tarifs as  $c)
                            <?php $cnt+=1;?>
                                <tr>
                                <td class="align-middle text-center text-sm">
                                    <?php echo $cnt;?>
                                </td>
                                <td>
                                    {{$c->category_name}} 
                                </td>
                              
                                <td class="align-middle text-center text-sm">
                                    {{$c->category_tarif_apd}} FCFA
                                </td>
                                
                                <td class="align-middle text-center text-sm">         
                                    {{$c->category_reduction}}%  
                                </td>
                                <td>
                                    <a href  ="/edit-tarifs?tarif_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                        <i class="fa fa-edit"></i> 
                                            Mettre à jour
                                    </a>
                                
                                    <a href  ="/delete-tarifs?id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                        <i class="fa fa-trash"></i> 
                                            Supprimer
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
