@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Formulaire réservation'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Formulaire réservation'])
    
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <form role="form" method="POST" action={{ route('bookings.add') }} enctype="multipart/form-data">
                        @csrf
                        <div class="card-header pb-0">
                            <div class="d-flex align-items-center">
                                <p class="mb-0">Ajouter une réservation</p>
                                <button type="submit" class="btn btn-primary btn-sm ms-auto">Enregistrer</button>
                            </div>
                            <table style="margin-top:20px;">
                            <tr><td class="font-weight-bold">{{$car->car_name}}</td></tr>
                            <!--<tr><td class="font-weight-bold">{{$car->car_reg_no}}</td></tr>-->
                            <tr><td class="font-weight-bold" style="display:none;">A partir de {{$car->car_price}} XOF</td></tr>
                            </table>
                                
                        </div>
                        <div class="card-body">
                        <div class="row">

                           <div class="form-group col-md-6">
                                <label for="exampleInputEmail1">Nom de la société / personne</label>
                                <input maxlength="100" value="{{Auth::user()->firstname}} {{Auth::user()->lastname}}" type="text" required name="booking_society" class="form-control" id="car_price" aria-describedby="emailHelp">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="exampleInputEmail1">Numéro IFU</label>
                                <input maxlength="100" value="@if(Auth::user()->type_identifier == 'IFU'){{Auth::user()->identifier}}@endif" type="text" required name="booking_ifu" class="form-control" id="car_price" aria-describedby="emailHelp">
                            </div>

                            <div class="form-group col-md-6">
                                <label for="exampleInputEmail1">Numéro de téléphone</label>
                                <input maxlength="100" value="{{Auth::user()->phone_number}}" type="tel" required name="booking_phone_number" class="form-control" id="car_price" aria-describedby="emailHelp">
                            </div>
                        </div>

                        <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="exampleInputEmail1">Lieu d'embarquement</label>
                                    <input maxlength="100" value="" type="text" required name="booking_le" class="form-control" id="car_price" aria-describedby="emailHelp">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="exampleInputEmail1">Lieu de destination</label>
                                    <input maxlength="100" value="" type="text" required name="booking_ld" class="form-control" id="car_price" aria-describedby="emailHelp">
                                </div>

                                <div class="form-group col-md-12">
                                    <label for="exampleInputEmail1">Description du trajet</label>
                                    <textarea maxlength="500" type="text" required name="booking_circuit"  class="form-control" id="car_price" aria-describedby="emailHelp"></textarea>
                                </div>
                        </div>

                        <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="exampleInputEmail1">Du ... </label>
                                    <input value="" onchange="datee()" type="date" min="{{ date("Y-m-d") }}" required name="booking_de" class="form-control" id="de" aria-describedby="emailHelp">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="exampleInputEmail1">au ...</label>
                                    <input value="" type="date" min="{{ date("Y-m-d") }}" required name="booking_dd" class="form-control" id="dd" aria-describedby="emailHelp">
                                </div>
                        </div>
                        
                        <div class="row">

                        <div class="form-group col-md-6" style="display:none;">
                                <label for="exampleInputEmail1">A partir de ... (XOF)</label>
                                <input value="{{$car->car_price}}" type="number" min="1" max="9999999" disabled required name="car_price" class="form-control" id="car_price" aria-describedby="emailHelp">
                            </div>
                        <div class="form-group col-md-6">
                                <label for="exampleInputEmail1">Heure d'embarquement</label>
                                <input value="" type="time" required name="booking_he" class="form-control" id="car_price" aria-describedby="emailHelp">
                            </div>

                            <input name="car_id" value="{{$car->id}}" style="display:none;"> 

                        </div>
                    </form>
                </div>
            </div>
            
        </div>

        <script>
            function datee()
            {
                    num1 = document.getElementById("de").value;
                    document.getElementById("dd").setAttribute('min', num1)
            }
        </script>


        <script src="//cdn.ckeditor.com/4.13.1/full/ckeditor.js"></script>
    <script type="text/javascript">
    CKEDITOR.replace('car_features')
  </script>
        @include('layouts.footers.auth.footer')
    </div>
@endsection
