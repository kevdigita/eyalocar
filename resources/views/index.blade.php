@extends('arsha.app',['title' => "Accueil"])

@section('content')
<!-- Slick CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick-theme.css"/>
<!-- jQuery (Slick requires jQuery) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Slick JS -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.min.js"></script>

<style>


    .banniere::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 80vh;
        margin-top:40px;
        background: rgba(0, 0, 0, 0.5); /* Noir avec une opacité de 50% */
        z-index: 1;
    }

        .banniere * {
        position: relative;
        z-index: 2; /* Le contenu de la section reste au-dessus de l'overlay */
    }

</style>



<section id="hero" class="banniere" style=" background-image:url('../arsha/assets/img/accueil.png');
        background-repeat: no-repeat;
        background-size: cover;
        background-position:center;" class="d-flex align-items-center">
    <div class="container" >
     <div class="row">
        <span class="responsive-center1">Eyalocar!</span>
                    <br>

     </div>
     <div>
     </div>
   </div>
   </section>

   <section style="" class="d-flex align-items-center">
    <div class="container">
     <div class="row">
        <H1 style="text-align:center; font-weight:600; padding-bottom:20px;font-family:'Ubuntu'">Bienvenue</H1>

        <H4 style="text-align:center; font-weight:500; padding-bottom:20px;font-family:'Ubuntu'">
        Bienvenue chez EYALOCAR, où votre voyage commence !
        Découvrez notre large gamme de véhicules récents, nos conducteurs professionnels et notre service exceptionnel.
        Que vous soyez en voyage d'affaires, en vacances en famille,
        ou que vous ayez besoin d'une voiture pour une occasion spéciale, nous avons le véhicule parfait pour vous.
        Rejoignez-nous et vivez la différence !</H4>

     </div>
     <div>
     </div>
   </div>
   </section>

   <section style="" class="d-flex align-items-center">
    <div class="" style="width:100%">
        <div class="row">
            <div class="col-lg-6 responsive-section">
                <div class="container">
                <H3 style="color: white;font-weight:600; padding-bottom:20px;font-family:'Ubuntu'">La flotte la plus diversifiée au  Bénin</H3>
                <br>
                <H6 style="color: white; font-weight:500; padding-bottom:20px;font-family:'Ubuntu'">Location de voiture pour
                    Touriste
                    vos déplacements au bénin<br>
                    Réservez votre voiture en ligne maintenant à des prix avantageux.</H6><br>

                    <a href="/politique-dutilisation" class="button-link">En savoir plus</a>

                </div>
            </div>

            <div class="col-lg-6 " style=" background-image:url('../arsha/assets/img/image.png');background-repeat: no-repeat;
            background-size: cover;
            background-position:right;">
            </div>

     </div>

   </div>
   </section>

   <section style="" class="d-flex align-items-center">
    <div class="container">
     <div class="row">
        <H1 style="text-align:center; font-weight:600; padding-bottom:20px;font-family:'Ubuntu'">Un programme unique</H1>

        <H4 style="text-align:center; font-weight:500; padding-bottom:20px;font-family:'Ubuntu'">
            Nous offrons un programme unique qui permet aux propriétaires de véhicules tiers d'intégrer
            leurs voitures à notre flotte, leur offrant ainsi une opportunité de gagner.</H4>

     </div>
     <div>
     </div>
   </div>
   </section>

   <section style="" class="d-flex align-items-center">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 text-center fade-in">
          <img src="../arsha/assets/img/image1.png" alt="Image 1" class="fade-img" style="width:100%; height:auto;margin-bottom:30px">
          <h4 style="font-weight:600;font-family:'Ubuntu'">Louez 100% confort avec Eyalocar</h4>
        </div>
        <div class="col-lg-4 text-center fade-in">
          <img src="../arsha/assets/img/image2.png" alt="Image 2" class="fade-img" style="width:100%; height:auto;margin-bottom:30px">
          <h4 style="font-weight:600;font-family:'Ubuntu'">Faites de l'argent avec votre véhicule</h4>
        </div>
        <div class="col-lg-4 text-center fade-in">
          <img src="../arsha/assets/img/image3.png" alt="Image 3" class="fade-img" style="width:100%; height:auto;margin-bottom:30px">
          <h4 style="font-weight:600;font-family:'Ubuntu'">Devenez conducteur</h4>
        </div>
      </div>
    </div>
  </section>

   <section style="" class="d-flex align-items-center">
    <div class="container">
     <div class="row">
        <H4 style="text-align:center; font-weight:500; padding-bottom:20px;font-family:'Ubuntu'">
            De plus, nous mettons à disposition des conducteurs professionnels pour assurer
            une expérience de voyage sûre et agréable à nos clients. Chez EYALOCAR,
            nous nous efforçons de dépasser les attentes et de rendre chaque voyage mémorable. </H4>
        <H1 style="text-align:center; font-weight:600; padding-bottom:20px;font-family:'Ubuntu'">Rejoignez-nous
            et vivez la différence </H1>

     </div>
     <div>
     </div>
   </div>
   </section>

   <section style="" class="d-flex align-items-center">
    <div class="container">
      <div class="row">
        <h4 style="text-align:center; font-weight:600;font-family:'Ubuntu'">Nos partenaires</h4>
        <div class="slider-container" style="margin-top:50px;margin-bottom:50px;text-align:center;">
          <div class="partner-slider">
            @for($i = 1; $i <= 15; $i += 1)
            <div>
              <img src="/img/{{$i}}.jpeg" style="width:100px;margin:10px; border-radius:70px;">
            </div>
            @endfor
          </div>
        </div>
      </div>
    </div>
  </section>

  <script type="text/javascript">
    $(document).ready(function(){
      $('.partner-slider').slick({
        slidesToShow: 6,  // Display 6 images at a time
        slidesToScroll: 1,  // Scroll one image at a time
        autoplay: true,  // Automatically slide
        autoplaySpeed: 2000,  // Slide every 2 seconds
        arrows: true,  // Show navigation arrows
        dots: true,  // Disable dots
        responsive: [
          {
            breakpoint: 1024,
            settings: {
              slidesToShow: 4,  // Show 4 images on smaller screens
              slidesToScroll: 1
            }
          },
          {
            breakpoint: 768,
            settings: {
              slidesToShow: 2,  // Show 2 images on small mobile screens
              slidesToScroll: 1
            }
          }
        ]
      });
    });

    document.addEventListener('DOMContentLoaded', function () {
    const images = document.querySelectorAll('.fade-img');
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target); // Stop observing once visible
        }
        });
    });

    images.forEach(img => observer.observe(img));
    });

  </script>




 <!-- ======= Hero Section =======
 <section id="hero" class="d-flex align-items-center">
 <div class="container">
  <div class="row">
    <div class="col-lg-6 d-flex flex-column justify-content-center pt-4 pt-lg-0 order-2 order-lg-1" data-aos="fade-up" data-aos-delay="200">
      <h1 id="devise-accueil">{{env('APP_SLOGAN')}}</h1><br>
      <div class="d-flex justify-content-center justify-content-lg-start">
        <a href="#about" class="btn-get-started scrollto">Get Started</a>
      </div>
    </div>
    <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-in" data-aos-delay="200">
      <img src="{{ asset('arsha') }}/assets/img/eyalocar/1.jpg" class="img-fluid animated" alt="">
    </div>
  </div>

  <div>



    <a href="https://play.google.com/store/apps/details?id=com.eyalocar" target="_blank"><img style="max-width:40%;" src="{{ asset('img') }}/playstore.png"></a>

    <a href="https://apps.apple.com/bj/app/eyalocar/id6463830690?l=fr-FR" target="_blank"><img style="max-width:40%;" src="{{ asset('img') }}/appstore.png"></a>





  </div>
</div>
</section>
 End Hero
<div id="preloader"></div>-->
@endsection
