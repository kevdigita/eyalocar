@extends('arsha.app',['title' => "Conducteurs"])
<link href="{{asset('arsha')}}/Slider/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{asset('arsha')}}/Slider/css/swiper.min.css">
  <link href="{{asset('arsha')}}/Slider/css/styl.css" rel="stylesheet">
@section('content')

<style>
    .conducteurs-section{
        background-image:url('../arsha/assets/img/conducteurs-hero.png');
        background-repeat: no-repeat;
        background-size: cover; 
        background-position:center;
        width:100%;
        height:500px; 
        z-index: 99;
        padding-top:20px;
  
    }

    .title-conducteurs{
        margin-top:10px;
        text-align:center;
        color:#184093;
        font-weight:600;
        font-size: 40px;
    }
</style>


<section class="conducteurs-section">
<div class="container">
</div>
</section>

<section>
<div class="container case-study" id="Section1">
    <h1 class="title-conducteurs">Permis B</h1>
        <div>
          <div class="row">
            <div class="col-md-12">
              <div>
              <!-- Swiper -->
              <div class="swiper-container client-swiper">
                <div class="swiper-wrapper">
                  @foreach($vb as $v)
                <div class="swiper-slide client-box">
                    <img src="/storage/app/public/Driver_{{$v->id}}/<?php echo $v->driver_photo?>.jpg" class="client-logo"><br>

                    <h3 class="text-left title" style="font-weight:600;;margin-top:50px;">Type de permis : {{$v->driver_type}}</h3>  
                    <h3 class="text-left title" style="font-weight:600;margin-top:10px;">Année du permis : {{$v->driver_year}}</h3>  
                </div>
                @endforeach
                </div>
              </div>
              <!-- Add Arrows -->
              <div class="swiper-button-next1"></div>
              <div class="swiper-button-prev1"></div>
            </div>
          </div>
        </div>

</div>
</section>

<section>
<div class="container">
    <h1 class="title-conducteurs">Permis C</h1>
    <div>
          <div class="row">
            <div class="col-md-12">
              <div>
              <!-- Swiper -->
              <div class="swiper-container client-swiper">
                <div class="swiper-wrapper">
                  @foreach($vc as $v)
                <div class="swiper-slide client-box">
                
                    <img src="/storage/app/public/Driver_{{$v->id}}/<?php echo $v->driver_photo?>.jpg" class="client-logo"><br>
                    <h3 class="text-left title" style="font-weight:600;;margin-top:50px;">Type de permis : {{$v->driver_type}}</h3>  
                    <h3 class="text-left title" style="font-weight:600;margin-top:10px;">Année du permis : {{$v->driver_year}}</h3>                 </div>
                @endforeach
                </div>
              </div>
              <!-- Add Arrows -->
              <div class="swiper-button-next1"></div>
              <div class="swiper-button-prev1"></div>
            </div>
          </div>
        </div>
</div>
</section>

<section>
<div class="container">
    <h1 class="title-conducteurs">Permis D</h1>
    <div>
          <div class="row">
            <div class="col-md-12">
              <div>
              <!-- Swiper -->
              <div class="swiper-container client-swiper">
                <div class="swiper-wrapper">
                  @foreach($vd as $v)
                <div class="swiper-slide client-box">
                
                    <img src="/storage/app/public/Driver_{{$v->id}}/<?php echo $v->driver_photo?>.jpg" class="client-logo"><br>
                    <h3 class="text-left title" style="font-weight:600;;margin-top:50px;">Type de permis : {{$v->driver_type}}</h3>  
                    <h3 class="text-left title" style="font-weight:600;margin-top:10px;">Année du permis : {{$v->driver_year}}</h3>                 </div>
                @endforeach
                </div>
              </div>
              <!-- Add Arrows -->
              <div class="swiper-button-next1"></div>
              <div class="swiper-button-prev1"></div>
            </div>
          </div>
        </div>
</div>
</section>


<section>
<div class="container">
    <center><a href="https://api.whatsapp.com/send?phone=22952242474&text=Je%20veux%20me%20faire%20conduire%20" class="btn-alert" >Contacter
	</a></center>
</div>
</section>


<div style="padding-top:100px;padding-bottom:100px;background-image:url('../arsha/assets/bg-fo.png');background-size:cover;">
<div class="row" >
<div class="col-3"></div>
<div class="col-2"><img src="../arsha/assets/ic1.png" style="width:100%"></div>
<div class="col-2"><img src="../arsha/assets/ic2.png" style="width:100%"></div>
<div class="col-2"><img src="../arsha/assets/ic3.png" style="width:100%"></div>
<div class="col-3"></div>
</div>

<div class="row" style="padding-top:50px;">
<div class="col-lg-3"></div>
<div class="col-lg-6"><p style="color:white;text-align:center;font-size:16px;">Nous mettons a votre dispositions 
des chauffeurs expériementés et qualifiés afin de rentre toutes vos traversées aisées. 
Et si vous voulez faire bénéficier de vos compétences nos clients, vous êtes les bien venus</p></div>
<div class="col-lg-3"></div>
</div>





</div>

<script src="{{asset('arsha')}}/Slider/js/jquery-2.1.1.js"></script>
      <script src="{{asset('arsha')}}/Slider/js/swiper.jquery.min.js"></script>
      <!-- Initialize Client Swiper -->
      <script>
      var swiper1 = new Swiper('.client-swiper', {
        slidesPerView: 3,
        paginationClickable: true,
        nextButton: '.swiper-button-next1',
        prevButton: '.swiper-button-prev1',
        spaceBetween: 60,
        // Responsive breakpoints
        breakpoints: {
          // when window width is <= 320px
          320: {
            slidesPerView: 1,
            spaceBetween: 10,
            pagination: '.swiper-pagination'
          },
          // when window width is <= 480px
          480: {
            slidesPerView: 1,
            spaceBetween: 20
          },
          // when window width is <= 640px
          640: {
            slidesPerView: 1,
            spaceBetween: 30
          }
        }
      });
      // Initialize Testimonial Swiper
      var swiper2 = new Swiper('.testimonial-swiper', {
        slidesPerView: 3,
        pagination: '.swiper-pagination',
        paginationClickable: true,
        spaceBetween: 30,
        grabCursor: true,
        freeMode: true,
        breakpoints: {
          // when window width is <= 320px
          320: {
            slidesPerView: 1,
            spaceBetween: 10,
          },
          // when window width is <= 480px
          480: {
            slidesPerView: 1,
            spaceBetween: 10
          },
          // when window width is <= 640px
          640: {
            slidesPerView: 1,
            spaceBetween: 10
          }
        }
      });
      </script>
      <script src="http://cdnjs.cloudflare.com/ajax/libs/waypoints/2.0.3/waypoints.min.js"></script>
      <script src="{{asset('arsha')}}/Slider/js/jquery.counterup.min.js"></script>
      <script>
      // Counterup
      $('.counter').counterUp({
        time: 1000
      });

      // Main Navigation
      $('#menu-toggle').click(function(){
        $(this).toggleClass('open'),
        $('.main-nav').toggleClass('show-it');
      })
      </script>

      

 
@endsection
