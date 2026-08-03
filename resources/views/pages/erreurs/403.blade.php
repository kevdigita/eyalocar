@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100','title' => 'Accès refusé'])

@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => 'Accès refusé'])
    
    <div class="container-fluid py-4">
        <div class="row">
        <div class="col-md-12">
            <div class="card">
                <center>
                    <h1 style="color:red;font-weight:600;padding:100px 0 100px 0;"> 403 Accès refusé!</h1>
                </center>
            </div>
        </div>
        </div>
            
        @include('layouts.footers.auth.footer')
    </div>
@endsection
