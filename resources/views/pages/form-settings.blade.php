@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Formulaire paramètre'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Paramètres'])
    
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <form role="form" method="POST" action={{ route('settings.update') }} enctype="multipart/form-data">
                        @csrf
                        <div class="card-header pb-0">
                            <div class="d-flex align-items-center">
                                <p class="mb-0">Mise à  jour</p>
                                <button type="submit" class="btn btn-primary btn-sm ms-auto">Enregistrer</button>
                            </div>
                        </div>
                        <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="exampleInputEmail1">Paiement minimum à  la reservation(%)</label>
                                <input min="0" max="100" value="{{$setting->minimum_paiement? $setting->minimum_paiement: 50}}" type="text" required name="minimum_paiement" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>

                            <div class="form-group col-md-4">
                                <label for="exampleInputEmail1">Pourcentage bonus (%)</label>
                                <input min="0" max="100" value="{{$setting->pourcentage_bonus? $setting->pourcentage_bonus: 2}}" type="number" required name="pourcentage_bonus" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>

                            <!--

                            <div class="form-group col-md-4">
                                <label for="exampleInputEmail1">Limite Bonus (Point/XOF)</label>
                                <input min="0" max="50000" value="{{$setting->limite_bonus? $setting->limite_bonus: 0}}" type="text" required name="limite_bonus" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>

                            <div class="form-group col-md-4">
                                <label for="exampleInputEmail1">Expiration du bonus (Jours)</label>
                                <input min="0" type="number" value="{{$setting->expiration_bonus? $setting->expiration_bonus: 30}}" required name="expiration_bonus" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>-->

                            <div class="form-group col-md-6">
                                <label for="exampleInputEmail1">Utilisation des bonus autorisée?</label>
                                <select class="form-control" name="allow_bonus" id="allow_bonus">
                                
        
                                    @if($setting->allow_bonus==1)
                                    <option value=1 selected>Oui</option>
                                    <option value=0>Non</option>
                                    @else
                                    <option value=1>Oui</option>
                                    <option value=0 selected>Non</option>
                                    @endif
                                 
                                    
                                </select>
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
