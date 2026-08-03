@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Formulaire catégorie -tarif'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Formulaire catégorie - tarif'])
    
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <form role="form" method="POST" action={{ route('tarifs.update') }} enctype="multipart/form-data">
                        @csrf
                        <div class="card-header pb-0">
                            <div class="d-flex align-items-center">
                                <p class="mb-0">Editer une catégorie - tarif</p>
                                <button type="submit" class="btn btn-primary btn-sm ms-auto">Mettre à  jour</button>
                            </div>
                        </div>
                        <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="exampleInputEmail1">Nom de la catégorie</label>
                                <input maxlength="100" type="text" value="{{$tarif->category_name}}" required name="category_name" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>

                            <input name="id" style="display:none;" value="{{$tarif->id}}">



                            <div class="form-group col-md-4">
                                <label for="exampleInputEmail1">Tarif - A partir de ... (XOF)</label>
                                <input maxlength="10" type="text" value="{{$tarif->category_tarif_apd}}" required name="category_tarif_apd" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>

                            <div class="form-group col-md-4">
                                <label for="exampleInputEmail1">Réduction</label>
                                <input type="number" min="0" max="100" value="{{$tarif->category_reduction}}" required name="category_reduction" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                        </div>

                        <hr>
                        <p style="color:red;"><b>NB: </b>Uploadez des images de 5Mo au plus!</p>


                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="exampleInputEmail1">Image vitrine de la catégorie</label>
                                <input type="file"  name="category_photo" class="form-control btn btn-outline-success" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>   
                        </div>

                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="exampleInputEmail1">Description de la catégorie</label>
                                <textarea maxlength="500" type="text" required name="category_description" class="form-control" id="car_features" aria-describedby="emailHelp">{{$tarif->category_description}}</textarea>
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
