@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Non trouvé'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Compte désactivé'])
    
    <div class="container-fluid py-4">
        <div class="row">
        <div class="col-md-12">
            <div class="card">
                <center>
                    <h1 style="color:red;font-weight:600;padding:100px 0 100px 0;">Votre compte a été désactivé!</h1>
                </center>
            </div>
        </div>
        </div>
            
        @include('layouts.footers.auth.footer')
    </div>
@endsection
