@extends('arsha.app',['title' => $guide->guide_firstname.' '.$guide->guide_lastname])

@section('content')

<style>
    .guide-hero{
        background-image:url('../arsha/assets/img/conducteurs-hero.png');
        background-repeat: no-repeat;
        background-size: cover;
        background-position:center;
        width:100%;
        height:250px;
    }
</style>

<section class="guide-hero"></section>

<section>
<div class="container" style="padding-top:40px;">

    @if(session('success'))
    <p style="color:green;text-align:center;">{{ session('success') }}</p>
    @endif

    <div class="row">
        <div class="col-lg-4">
            <center><img src="/storage/app/public/Guide_{{$guide->id}}/{{$guide->guide_photo}}.jpg" style="width:100%;max-width:280px;height:280px;object-fit:cover;border-radius:20px;"></center>
        </div>
        <div class="col-lg-8">
            <h1 style="font-family:'Ubuntu';font-weight:700;">{{$guide->guide_firstname}} {{$guide->guide_lastname}}</h1>
            <p style="font-size:20px;">
                @for($i=1;$i<=5;$i++)
                    @if($i <= round($guide->average_rating))★@else☆@endif
                @endfor
                ({{$guide->reviews_count}} avis)
            </p>
            <strong>Langues parlées :</strong> {{ implode(', ', $guide->guide_languages ?: []) }}<br>
            <strong>Pays / Ville :</strong> {{$guide->guide_country}}@if(count($guide->guide_cities ?: [])), {{ implode(', ', $guide->guide_cities) }}@endif<br>
            <strong>Spécialités :</strong> {{ implode(', ', $guide->guide_specialties ?: []) }}<br>
            <strong>Expérience :</strong> {{$guide->guide_experience_years}} an(s)<br>
            @if($guide->guide_rate)<strong>Tarif :</strong> {{$guide->guide_rate}} / jour<br>@endif
            @if($guide->guide_availability)<strong>Disponibilité :</strong> {{$guide->guide_availability}}<br>@endif

            @if($guide->guide_bio)
            <p style="margin-top:20px;">{{$guide->guide_bio}}</p>
            @endif

            <p style="margin-top:20px;color:#777;">
                Pour réserver ce guide ou demander un devis, merci de passer par notre formulaire de
                <a href="/guide">demande de guide</a> — notre équipe se chargera de vous mettre en relation.
            </p>
        </div>
    </div>

    <hr style="margin-top:40px;">

    <h3 style="font-family:'Ubuntu';font-weight:600;margin-top:30px;">Avis clients ({{$guide->reviews_count}})</h3>

    <div class="row" style="margin-top:20px;">
        @forelse($reviews as $review)
        <div class="col-lg-6">
            <div style="border:1px solid #eee;border-radius:15px;padding:15px;margin-bottom:20px;">
                <strong>{{$review->firstname}} {{$review->lastname}}</strong>
                <span style="color:#F9A622;">
                    @for($i=1;$i<=5;$i++)
                        @if($i <= $review->rating)★@else☆@endif
                    @endfor
                </span>
                <p>{{$review->comment}}</p>
            </div>
        </div>
        @empty
        <div class="col-lg-12"><p>Aucun avis pour le moment.</p></div>
        @endforelse
    </div>

    @auth
    <h4 style="font-family:'Ubuntu';font-weight:600;margin-top:20px;">Laisser un avis</h4>
    <form method="post" action="{{ route('guide-reviews.store') }}" style="max-width:500px;">
        @csrf
        <input type="hidden" name="guide_id" value="{{$guide->id}}">
        <div class="form-group">
            <label>Note</label>
            <select name="rating" class="form-control" required>
                <option value="5">5 - Excellent</option>
                <option value="4">4 - Très bien</option>
                <option value="3">3 - Bien</option>
                <option value="2">2 - Moyen</option>
                <option value="1">1 - Décevant</option>
            </select>
        </div>
        <div class="form-group">
            <label>Commentaire</label>
            <textarea name="comment" class="form-control" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Envoyer mon avis</button>
    </form>
    @else
    <p><a href="/login">Connectez-vous</a> pour laisser un avis.</p>
    @endauth

</div>
</section>

@endsection
