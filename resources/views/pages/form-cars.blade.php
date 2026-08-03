@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Formulaire véhicule'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Formulaire véhicule'])
    
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <form role="form" method="POST" action={{ route('cars.add') }} enctype="multipart/form-data">
                        @csrf
                        <div class="card-header pb-0">
                            <div class="d-flex align-items-center">
                                <p class="mb-0">Ajouter un véhicule</p>
                                <button type="submit" class="btn btn-primary btn-sm ms-auto">Enregistrer</button>
                            </div>
                        </div>
                        <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="exampleInputEmail1">Nom véhicule</label>
                                <input maxlength="100" type="text" required name="car_name" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>

                            <div class="form-group col-md-4">
                                <label for="exampleInputEmail1">Année véhicule</label>
                                <input min="{{ date("Y") - 5 }}" max="{{ date("Y") }}" value="" type="number" required name="car_year" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>

                            <div class="form-group col-md-4">
                                <label for="exampleInputEmail1">Numéro d'immatriculation du véhicule</label>
                                <input maxlength="100" type="text" required name="car_reg_no" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>

                            <div class="form-group col-md-6">
                                <label for="exampleInputEmail1">A partir de ... (XOF)</label>
                                <input type="number" min="1" max="9999999" required name="car_price" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label for="exampleInputEmail1">Type véhicule</label>
                                <select class="form-control" name="car_category" id="car_category" >
                                
                                    <option>Sélectionnez le type de véhicule</option>
                                    @foreach($categories as $c)
                                        <option value="{{$c->id}}">{{$c->category_name }}</option>
                                    @endforeach
                                    
                                </select>
                            </div>

                            

                        </div>

                        <hr>
                        <p style="color:red;"><b>NB:</b>Uploadez des images de 1Mo au plus!</p>


                        <div class="row">

                            <div class="form-group col-md-3">
                                <label for="exampleInputEmail1">Image extérieure</label>
                                <input type="file" required name="car_exterior_img" class="form-control btn btn-outline-success" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="form-group col-md-3">
                                <label for="exampleInputEmail1">Image d'intérieur de voiture </label>
                                <input type="file" required name="car_interior_img" class="form-control btn btn-outline-success" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="form-group col-md-3">
                                <label for="exampleInputEmail1">Image arrière de voiture </label>
                                <input type="file" required name="car_rear_img" class="form-control btn btn-outline-success" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="form-group col-md-3">
                                <label for="exampleInputEmail1">Image avant de voiture </label>
                                <input type="file" required name="car_front_img" class="form-control btn btn-outline-success" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                        </div>
                        <hr>
                        <p><b>NB:</b> Nous espérons recevoir dans les prochaines 24H et par notre adresse mail, les différentes pièces ci dessous de votre véhicule : assurance du véhicule, carte grise et autres pièces utiles à l'adresse e-mail <a href="mailto:otrade.company.sarl@gmail.com">otrade.company.sarl@gmail.com</a></p>

                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="exampleInputEmail1">Caractéristiques distinctes de la voiture</label>
                                <textarea maxlength="500" type="text" required name="car_features"  class="form-control" id="car_features" aria-describedby="emailHelp"></textarea>
                            </div>
                            
                        </div> 
                            
                        </div>
                    </form>
                </div>
            </div>
            
        </div>
        <script src="//cdn.ckeditor.com/4.13.1/full/ckeditor.js"></script>
    <script type="text/javascript">
    //CKEDITOR.replace('car_features')
  </script>
        @include('layouts.footers.auth.footer')
    </div>
@endsection
