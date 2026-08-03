@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Liste de véhicules par catégorie'])
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Liste de véhicules par catégorie'])
    <div class="container-fluid py-4">
    <div class="row">
            <div class="card col-md-12">
                <h2 class="card-header">{{ $category->category_name ?? 'Toutes catégories confondues'}}</h2>
                
                <!---FORMULAIRE DE FILTRE-->
                <div class="card-body">
                                    
                <form method="post" action="{{route('cars.list_by_category')}}">
                <div class="row">
                @csrf
                <div class="form-group col-md-4">
                    <select name="category_id" id="category_id" class="form-control">
                        <option value="9999">Toutes catégories confondues</option>
                        @foreach($categories as $c)
                        @if($c->id== ($category->id ?? ''))
                            <option selected value="{{ $c->id }}">{{ $c->category_name }}</option>
                        @else
                            <option  value="{{ $c->id }}">{{ $c->category_name }}</option>
                        @endif 
                        @endforeach                  
                    </select> 
                    </div>
                    <input type="submit" class="btn btn-secondary btn-sm ms-auto" value="Rafraîchir"> 
                </div>      
                </form>
                    
                @if(Auth::user()->role=="staff")
                    <!--TABLEA DE L'UTILISATEUR SIMPLE-->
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
                                    {{$c->car_name}}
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
                                        

                                        <a href  ="/rent-cars?car_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-edit"></i> 
                                            Réserver
                                        </a>
                                        @if(($c->car_status == 'Pending' and $c->car_owner == Auth::user()->id ) or Auth::user()->role=='admin'  or Auth::user()->role=='logistique')
                                        <a href  ="/edit-cars?car_id={{$c->id}}" class="text-sm" style="margin-left:20px;">
                                            <i class="fa fa-edit"></i> 
                                                Mettre à jour
                                        </a>
                                        

                                        <a href  ="/?delete-cars?id={{$c->id}}" class="text-sm" style="margin-left:20px;">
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
                @endif




                @if(Auth::user()->role=="admin" or Auth::user()->role=='logistique')
                    <!--TABLEA DE L'ADMINISTRATEUR-->
                    <div class="table-responsive">
                    <!-- Projects table -->
                        <table class="table align-items-center table-flush">
                            <thead class="thead-dark">
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">#</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Nom</th>
                                <!--<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Immatriculation No.</th>-->
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Catégorie - Image</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" scope="col">Informations - propriétaire</th>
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
                                    @if($c->car_status == 'Available')
                                    <input type="checkbox" checked name="action{{$c->id}}" id="action{{$c->id}}" title="" value=""/>
                                    @endif
                                    @if($c->car_status == 'Hired')
                                    <input type="checkbox" name="action{{$c->id}}" id="action{{$c->id}}" title="" value=""/>
                                    @endif

                                    <script type="text/javascript">
                                    $("#action{{$c->id}}").change(function () {

                                        if($(this).is(":checked")) {
                                            var value = "00";
                                        } else {
                                            var value = "11";
                                        }

                                        
                                        $.ajax({
                                            type: "POST",
                                            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                            url: "/update-cars-by-category",
                                            data: {
                                                car_id:{{$c->id}},
                                                action: value // as you are getting in php $_POST['action1'] 
                                            },
                                            //success: function (msg) {
                                                    //alert("Mise à jour effectuée avec succès!");
                                            //}
                                        });
                                    });
                                    </script>
                                </td>
                                <td>
                                    {{$c->car_name}} - {{$c->car_year}}

                                </td>
                               <!-- <td class="align-middle text-center text-sm">
                                    {{$c->car_reg_no}}
                                </td>-->
                                
                                <td class="align-middle text-center text-sm">
                                    {{$c->category_name}} <br><br>
                                    <center> <img style="height:150px; border-radius:20px;" src="/storage/app/public/Car_{{$c->id}}/{{$c->car_exterior_img}}.jpg" class="circle"> </center>

                                </td>
                                
                                <td class="align-middle text-center text-sm">
                                {{$c->firstname}} {{$c->lastname}} <br>
                                <b>Tel: {{$c->phone_number}} </b><br>
                                {{$c->email}} <br>
                                {{$c->type_identifier}} {{$c->identifier}} <br>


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
                                        

                                        <a href  ="/?delete-cars?id={{$c->id}}" class="text-sm" style="margin-left:20px;">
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
                @endif





                </div>    
            </div>
        </div>
        
        
        @include('layouts.footers.auth.footer')
    </div>
@endsection
