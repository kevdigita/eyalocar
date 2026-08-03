@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Formulaire commentaire'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Formulaire commentaire'])
    
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <form role="form" method="POST" action={{ route('feedbacks.add') }} enctype="multipart/form-data">
                        @csrf
                        <div class="card-header pb-0">
                            <div class="d-flex align-items-center">
                                <p class="mb-0">Ajouter un commentaire</p>
                                <button type="submit" class="btn btn-primary btn-sm ms-auto">Enregistrer</button>
                            </div>
                        </div>
                        <div class="card-body">
                        <div class="row">

                            <div class="form-group col-md-6">
                                <label for="exampleInputEmail1">Commentaire</label>
                                <textarea  placeholder="Ecrire ..." required name="feedback_content" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"></textarea>
                            </div> 

                        </div>

                        
                            
                        </div>
                    </form>
                </div>
            </div>
            
        </div>
        <script src="//cdn.ckeditor.com/4.13.1/full/ckeditor.js"></script>
    <script type="text/javascript">
    CKEDITOR.replace('car_features')
  </script>
        @include('layouts.footers.auth.footer')
    </div>
@endsection
