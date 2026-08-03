	<!DOCTYPE html>
	<html lang="fr" class="no-js">
	<head>
		<!-- Mobile Specific Meta -->
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<!-- Favicon-->
		<link rel="shortcut icon" href="{{asset('otrade')}}/img/elements/fav.png">
		<!-- Author Meta -->
		<meta name="author" content="Manlabs Technologies">
 		<!-- Meta Description -->
		<meta name="description" content="Bienvenue sur la plateforme de l'Agence de location de voitures et de suivi de chantier O'TRADE COMPANY">
		<!-- Meta Keyword -->
		<meta name="keywords" content="">
		<!-- meta character set -->
		<meta charset="UTF-8">
		<!-- Site Title -->
		<title>{{$title ?? ''}} - Eyalocar</title>
		<script src="https://www.google.com/recaptcha/api.js"></script>


		<script src="assets/js/swal.js"></script>

			<?php if(isset($success)) {?>
			<!--This code for injecting an alert-->
			<script>
						setTimeout(function () 
						{ 
							swal("Réussi","<?php echo $success;?>","success");
						},
							50);
			</script>

			<?php } ?>

			<?php if(isset($err)) {?>
			<!--This code for injecting an alert-->
			<script>
						setTimeout(function () 
						{ 
							swal("Attention","<?php echo $err;?>","warning");
						},
							50);
			</script>

			<?php } ?>

		

		<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet"> 
			<!--
			CSS
			============================================= -->
			<link rel="stylesheet" href="{{ asset('otrade') }}/css/linearicons.css">
			<link rel="stylesheet" href="{{ asset('otrade') }}/css/font-awesome.min.css">
			<link rel="stylesheet" href="{{ asset('otrade') }}/css/bootstrap.css">
			<link rel="stylesheet" href="{{ asset('otrade') }}/css/magnific-popup.css">
			<link rel="stylesheet" href="{{ asset('otrade') }}/css/nice-select.css">					
			<link rel="stylesheet" href="{{ asset('otrade') }}/css/animate.min.css">
			<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">			
			<link rel="stylesheet" href="{{ asset('otrade') }}/css/owl.carousel.css">
			<link rel="stylesheet" href="{{ asset('otrade') }}/css/main.css">
			<link rel="stylesheet" href="{{ asset('otrade') }}/modeste-assets/style.css">

			

		</head>
		<body>

			 
             @include('otrade.inc.nav')

             @yield('content')

			<!-- start footer Area -->		
			@include('otrade.inc.footer')
			<!-- End footer Area -->		

			<script src="{{ asset('otrade') }}/js/vendor/jquery-2.2.4.min.js"></script>
			<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
			<script src="{{ asset('otrade') }}/js/vendor/bootstrap.min.js"></script>			
			<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBhOdIF3Y9382fqJYt5I_sswSrEw5eihAA"></script>
			<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>			
  			<script src="{{ asset('otrade') }}/js/easing.min.js"></script>			
			<script src="{{ asset('otrade') }}/js/hoverIntent.js"></script>
			<script src="{{ asset('otrade') }}/js/superfish.min.js"></script>	
			<script src="{{ asset('otrade') }}/js/jquery.ajaxchimp.min.js"></script>
			<script src="{{ asset('otrade') }}/js/jquery.magnific-popup.min.js"></script>	
			<script src="{{ asset('otrade') }}/js/owl.carousel.min.js"></script>			
			<script src="{{ asset('otrade') }}/js/jquery.sticky.js"></script>
			<script src="{{ asset('otrade') }}/js/jquery.nice-select.min.js"></script>	
			<script src="{{ asset('otrade') }}/js/waypoints.min.js"></script>
			<script src="{{ asset('otrade') }}/js/jquery.counterup.min.js"></script>					
			<script src="{{ asset('otrade') }}/js/parallax.min.js"></script>		
			<script src="{{ asset('otrade') }}/js/mail-script.js"></script>	
			<script src="{{ asset('otrade') }}/js/main.js"></script>
			
			<!--BOTTON WHATSSAP-->
        <script>
    var url = 'https://wati-integration-service.clare.ai/ShopifyWidget/shopifyWidget.js?36179';
    var s = document.createElement('script');
    s.type = 'text/javascript';
    s.async = true;
    s.src = url;
    var options = {
  "enabled":true,
  "chatButtonSetting":{
      "backgroundColor":"#128c7e",
      "ctaText":"",
      "borderRadius":"0",
      "marginLeft":"0",
      "marginBottom":"20",
      "marginRight":"20",
      "position":"right"
  },
  "brandSetting":{
      "brandName":"Eyalocar",
      "brandSubTitle":"En ligne(24h/24)",
      "brandImg":"{{ENV('APP_URL')}}img/favicon.png",
      "welcomeText":"",
      "messageText":"Que puissions nous pour vous ?",
      "backgroundColor":"#128c7e",
      "ctaText":"Démarrez !",
   
      "autoShow":false,
      "phoneNumber":"22952242474"
  }
};
    s.onload = function() {
        CreateWhatsappChatWidget(options);
    };
    var x = document.getElementsByTagName('script')[0];
    x.parentNode.insertBefore(s, x);
</script>
		</body>
	</html>



