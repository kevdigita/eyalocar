@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Liste de commentaires'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Liste de commentaires'])
    <div class="container-fluid py-4">
    <div class="row">
            <div class="card col-md-12">
                <h2 class="card-header">Commentaires</h2>
               
                <center><a href="/form-feedbacks"><button class="btn btn-primary btn-sm ms-auto">Ajouter</button></a></center>
                
                <div class="card-body">
                    <div class="table-responsive">
                    <!-- Projects table -->
                        <table class="table align-items-center table-flush">
                            <thead class="thead-dark">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Nom</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Commentaires</th>
                                @if(Auth::user()->role=="admin" or Auth::user()->role=="commercial")
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Statut</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Action<th>
                                @endif
                            </tr>
                            </thead>
                            <tbody>
                            <?php $cnt=0;?>
                            @foreach($f as $c)
                            <?php $cnt+=1;?>
                                <tr>
                                <td class="align-middle text-center text-sm">
                                    <?php echo $cnt;?>
                                </td>
                                <td>
                                    {{$c->lastname}} {{$c->firstname}} 
                                </td>
                                <td class="align-middle text-center text-sm">
                                    {{$c->feedback_content}}
                                </td>
                                
                                @if(Auth::user()->role=="admin" or Auth::user()->role=="commercial")
                                <td class="align-middle text-center text-sm">
                                   
                                        @if($c->feedback_status == 'Published')
                                        <?php echo '<span class="badge badge-sm bg-gradient-success">Publié</span>';?>
                                        @elseif($c->feedback_status == 'Pending')
                                        <?php echo '<span class="badge badge-sm bg-gradient-secondary">Non publié</span>'; ?>
                                        @endif
                                        
                                 
                                </td>
                                <td>
                                        @if($c->feedback_status == 'Pending')
                                        <a href  ="/publish-feedbacks?feedback_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-eye"></i>
                                                Publier
                                        </a> 
                                        @endif  
                                </td>
                                @endif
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
