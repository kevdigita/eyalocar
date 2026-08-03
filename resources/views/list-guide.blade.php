@extends('arsha.app',['title' => "Nos guides touristiques"])

@section('content')

<style>
    .guides-section{
        background-image:url('../arsha/assets/img/conducteurs-hero.png');
        background-repeat: no-repeat;
        background-size: cover;
        background-position:center;
        width:100%;
        height:300px;
    }

    .title-guides{
        margin-top:10px;
        text-align:center;
        color:#184093;
        font-weight:600;
        font-size: 40px;
    }

    .guide-card{
        border:1px solid #eee;padding:20px;margin-bottom:40px;
        background: linear-gradient(270deg, rgba(17, 73, 18, 0.3) 27%, rgba(41, 175, 43, 0.3) 68%);
        border-radius: 20px;
    }
</style>

<section class="guides-section"></section>

<section>
<div class="container" style="padding-top:30px;">
    <h1 class="title-guides">Nos guides touristiques</h1>

    <form method="get" action="/list-guide" class="row" style="margin-bottom:30px;">
        <div class="col-md-2"><input type="text" name="country" placeholder="Pays" value="{{ request('country') }}" class="form-control"></div>
        <div class="col-md-2"><input type="text" name="city" placeholder="Ville" value="{{ request('city') }}" class="form-control"></div>
        <div class="col-md-2"><input type="text" name="tourist_site" placeholder="Site touristique" value="{{ request('tourist_site') }}" class="form-control"></div>
        <div class="col-md-2">
            <select name="language" class="form-control">
                <option value="" @selected(!request('language'))>Langue</option>
                <option value="fr" @selected(request('language')=='fr')>Français</option>
                <option value="en" @selected(request('language')=='en')>Anglais</option>
                <option value="ar" @selected(request('language')=='ar')>Arabe</option>
                <option value="es" @selected(request('language')=='es')>Espagnol</option>
                <option value="zh" @selected(request('language')=='zh')>Chinois</option>
            </select>
        </div>
        <div class="col-md-2"><input type="number" min="0" name="experience_min" placeholder="Expérience min" value="{{ request('experience_min') }}" class="form-control"></div>
        <div class="col-md-2"><button type="submit" class="btn btn-primary" style="width:100%;">Filtrer</button></div>
    </form>

    @if(count($guides)<=0)
    <center><h3 style="font-family:'Ubuntu';padding:50px 0px 50px 0px">Aucun guide ne correspond à votre recherche.</h3></center>
    @endif

    <div class="row">
        @foreach($guides as $guide)
        <div class="col-lg-4 col-md-6">
            <div class="guide-card">
                <center><img src="/storage/app/public/Guide_{{$guide->id}}/{{$guide->guide_photo}}.jpg" style="width:100%;max-width:200px;height:200px;object-fit:cover;border-radius:15px;"></center>
                <h4 style="text-align:center;font-weight:600;margin-top:15px;">{{$guide->guide_firstname}} {{$guide->guide_lastname}}</h4>
                <p style="text-align:center;">
                    @for($i=1;$i<=5;$i++)
                        @if($i <= round($guide->average_rating))★@else☆@endif
                    @endfor
                    ({{$guide->reviews_count}} avis)
                </p>
                <strong>Langues :</strong> {{ implode(', ', $guide->guide_languages ?: []) }}<br>
                <strong>Pays / Ville :</strong> {{$guide->guide_country}}@if(count($guide->guide_cities ?: [])), {{ implode(', ', $guide->guide_cities) }}@endif<br>
                @if($guide->guide_rate)<strong>Tarif :</strong> {{$guide->guide_rate}} / jour<br>@endif
                @if($guide->guide_availability)<strong>Disponibilité :</strong> {{$guide->guide_availability}}<br>@endif

                <div style="text-align:center;margin-top:15px;">
                    <a href="/guide/{{$guide->id}}">
                        <button style="color:black; background-color:#F9A622; width:150px;height:30px; border-radius:5px;border:none;">Voir le profil</button>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
</section>

@endsection
