@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Formulaire conducteur'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Formulaire conducteur'])
    
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <form role="form" method="POST" action={{ route('drivers.update') }} enctype="multipart/form-data">
                        @csrf
                        <div class="card-header pb-0">
                            <div class="d-flex align-items-center">
                                <p class="mb-0">Editer un conducteur</p>
                                <button type="submit" class="btn btn-primary btn-sm ms-auto">Mettre à jour</button>
                            </div>
                        </div>
                        <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="exampleInputEmail1">Nom  du  conducteur</label>
                                <input value="{{$c->driver_lastname}}" maxlength="100" type="text" required name="driver_lastname" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>

                            <input name="id" style="display:none;" value="{{$c->id}}">


                            <div class="form-group col-md-4">
                                <label for="exampleInputEmail1">Prénoms du  conducteur</label>
                                <input value="{{$c->driver_firstname}}" maxlength="100" type="text" required name="driver_firstname" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>

                            <div class="form-group col-md-4">
                                <label for="exampleInputEmail1">Ville du  conducteur</label>
                                <input value="{{$c->driver_city}}" maxlength="100" type="text" required name="driver_city" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>

                            <div class="form-group col-md-4">
                                <label for="exampleInputEmail1">Adresse du  conducteur</label>
                                <input value="{{$c->driver_address}}" maxlength="100" type="text" required name="driver_address" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>


                            <div class="form-group col-md-4">
                                <label for="exampleInputEmail1">Adresse e-mail du  conducteur</label>
                                <input value="{{$c->driver_email}}" maxlength="100" type="email" required name="driver_email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>

                            


                            <div class="form-group col-md-4">
                                <label for="exampleInputEmail1">Numéro de téléphone</label>
                                <input  value="{{$c->driver_phone_number}}" maxlength="100" type="tel" required name="driver_phone_number" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>

                            
                            
                            <div class="form-group col-md-6">
                                <label for="exampleInputEmail1">Type conducteur</label>
                                <select class="form-control" name="driver_type" id="driver_type" required>
                                    @if($c->driver_type=="Véhicule léger")
                                    <option value="Véhicule léger" selected >Véhicule léger</option>
                                    <option value="Véhicule lourd">Véhicule lourd</option>
                                    @elseif($c->driver_type=="Véhicule lourd")
                                    <option value="Véhicule léger">Véhicule léger</option>
                                    <option value="Véhicule lourd" selected >Véhicule lourd</option>
                                    @endif
                                </select>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="exampleInputEmail1">Année du  permis</label>
                                <input  min="1900" value="{{$c->driver_year}}" max="{{date('Y')}}" type="number"  required name="driver_year" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>

                            

                        </div>

                        <hr>
                        <p style="color:red;"><b>NB:</b>Uploadez des images de 5Mo au plus!</p>


                        <div class="row">

                            <div class="form-group col-md-4">
                                <label for="exampleInputEmail1">Image CIP</label>
                                <input type="file" name="driver_cip" class="form-control btn btn-outline-success" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="exampleInputEmail1">Image Permis</label>
                                <input type="file" name="driver_permis" class="form-control btn btn-outline-success" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="exampleInputEmail1">Photo de profil</label>
                                <input type="file" name="driver_photo" class="form-control btn btn-outline-success" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            
                        </div>
                        <hr>
                        <p><b>NB:</b> Nous espérons recevoir dans les prochaines 24H et par notre adresse mail, les différentes pièces ci dessous : Permis,CIP et autres pièces utiles à l'adresse e-mail <a href="mailto:otrade.company.sarl@gmail.com">otrade.company.sarl@gmail.com</a></p>

                        
                            
                        </div>
                    </form>
                </div>
            </div>
            
        </div>
        <script src="//cdn.ckeditor.com/4.13.1/full/ckeditor.js"></script>
    <script type="text/javascript">
    //CKEDITOR.replace('driver_features')
  </script>
        @include('layouts.footers.auth.footer')
    </div>
@endsection
