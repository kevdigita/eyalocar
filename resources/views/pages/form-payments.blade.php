@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Formulaire paiement'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Formulaire paiement'])
    
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <form role="form" method="POST" action={{ route('payments.add') }} enctype="multipart/form-data">
                        @csrf
                        <div class="card-header pb-0">
                            <div class="d-flex align-items-center">
                                <p class="mb-0">Ajouter un paiement</p>
                                <button type="submit" class="btn btn-primary btn-sm ms-auto">Enregistrer</button>
                            </div>
                            <table style="margin-top:20px;">
                            <tr><td class="font-weight-bold">{{$booking->car_name}}</td></tr>
                            <tr><td class="font-weight-bold">{{$booking->car_reg_no}}</td></tr>
                            <tr><td class="font-weight-bold">Coût  {{$booking->booking_amount}} XOF</td></tr>
                            <tr><td class="font-weight-bold">Reste à payer  {{$remaining}} XOF</td></tr>
                            </table>
                                
                        </div>
                        <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="exampleInputEmail1">Montant du paiement</label>
                                <input value="" type="number" min="{{ $remaining<$booking->booking_amount/2 ? $remaining : round($booking->booking_amount/2)}}" max="{{$remaining+100}}" required name="payment_amount" class="form-control" id="car_price" aria-describedby="emailHelp">
                            </div>
                        </div>
                        <input  name="booking_id" value="{{$booking->id}}" style="display:none;">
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
