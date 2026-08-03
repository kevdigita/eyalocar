	<!DOCTYPE html>
	<html lang="fr" class="no-js">
	<head>
        <link href='https://fonts.googleapis.com/css?family=Ubuntu' rel='stylesheet'>

		<!-- Google tag (gtag.js) -->
		<script async src="https://www.googletagmanager.com/gtag/js?id=G-K3PT31VCJD"></script>
		<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());

		gtag('config', 'G-K3PT31VCJD');
		</script>

		<!-- Mobile Specific Meta -->
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<!-- Favicon-->
		<link rel="shortcut icon" href="{{asset('arsha')}}/assets/img/fav.png">
		<!-- Author Meta -->
		<meta name="author" content="Manlabs Technologies">
 		<!-- Meta Description -->
		<meta name="description" content="Bienvenue sur la plateforme de l'Agence de location de voitures Eyalocar">
		<!-- Meta Keyword -->
		<meta name="keywords" content="">
		<!-- meta character set -->
		<meta charset="UTF-8">
		<!-- Site Title -->
		<title>{{$title ?? ''}} - Eyalocar</title>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
		<script src="https://www.google.com/recaptcha/api.js"></script>

		<script>
		window.onload = function() {
		var currentYear = new Date().getFullYear();
		var yearMaximumInput = document.getElementById("year_maximum");
		var yearMinimumInput = document.getElementById("year_minimum");
		yearMaximumInput.max = currentYear;
		yearMaximumInput.min = currentYear-8;
		yearMinimumInput.min = currentYear-8;
		};
		</script>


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


		<!-- Vendor CSS Files -->
		<link href="{{asset('arsha')}}/assets/vendor/aos/aos.css" rel="stylesheet">
		<link href="{{asset('arsha')}}/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
		<link href="{{asset('arsha')}}/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
		<link href="{{asset('arsha')}}/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
		<link href="{{asset('arsha')}}/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
		<link href="{{asset('arsha')}}/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
		<link href="{{asset('arsha')}}/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

		<!-- Template Main CSS File -->
		<link href="{{asset('arsha')}}/assets/css/style.css" rel="stylesheet">
		<link href="{{asset('arsha')}}/assets/css/base.css" rel="stylesheet">

        <style>
            #cookie-banner {
                position: fixed;
                bottom: 0;
                left: 0;
                width: 100%;
                background: #114912;
                color: white;
                text-align: center;
                padding: 15px;
                display: none;
                z-index: 9999999;
                font-size: 13px;
            }
            #cookie-banner button {
                margin: 5px;
                padding: 10px 15px;
                cursor: pointer;
                border-radius: 30px;

            }
            .accept {
                background: white;
                color: #114912;
                border : white solid 1px;
            }
            .decline {
                background: #F9A622;
                color: black;
                border : black solid 1px;

            }
        </style>


		</head>
		<body>
            <div id="cookie-banner">
                <p>Nous utilisons des cookies pour améliorer votre expérience sur notre application.
                    En continuant à utiliser l'application Eyalocar,
                     vous acceptez notre utilisation des cookies conformément à notre <a href="politique-de-cookies"> politique de confidentialité</a>.</p>
                <button class="accept" onclick="acceptCookies()">J'accepte</button>
                <button class="decline" onclick="declineCookies()">Je refuse</button>

                <p>Pour plus d'informations sur l'utilisation des cookies et sur la façon de les contrôler,
                veuillez consulter notre <a href="politique-de-cookies"> politique de cookies</a> </p>

                <p>En utilisant l'application <strong>Eyalocar</strong>, vous consentez expressément à la collecte et au traitement de vos données personnelles conformément à notre
                    <a href="politique-de-confidentialite" target="_blank">politique de confidentialité</a>.

                    Vous êtes invité à consulter notre <a href="politique-de-confidentialite" target="_blank">politique de confidentialité</a>
                    pour en savoir plus sur la manière dont nous traitons et protégeons vos
                     données et les modalités d'exercice de vos droits.
                </p>
            </div>


             @include('arsha.inc.nav')
    
             @yield('content')

			<!-- start footer Area -->
			@include('arsha.inc.footer')
			<!-- End footer Area -->

			<script src="{{asset('arsha')}}/assets/vendor/aos/aos.js"></script>
  <script src="{{asset('arsha')}}/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="{{asset('arsha')}}/assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="{{asset('arsha')}}/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="{{asset('arsha')}}/assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="{{asset('arsha')}}/vendor/waypoints/noframework.waypoints.js"></script>
  <script src="{{asset('arsha')}}/assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="{{asset('arsha')}}/assets/js/main.js"></script>

			<!--BOTTON WHATSSAP-->
        {{-- <script>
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
      "brandImg":"{{ENV('APP_URL')}}arsha/assets/img/logo-blanc.png",
      "welcomeText":"",
      "messageText":"Bonjour Eyalocar!",
      "backgroundColor":"#114912",
      "ctaText":"Démarrez !",

      "autoShow":false,
      "phoneNumber":"22952479595"
  }
};
    s.onload = function() {
        CreateWhatsappChatWidget(options);
    };
    var x = document.getElementsByTagName('script')[0];
    x.parentNode.insertBefore(s, x);
</script> --}}


<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        const currentPath = window.location.pathname;
        const navLinks = document.querySelectorAll('.nav-link');

        navLinks.forEach(link => {
            if(link.getAttribute('href') === currentPath) {
                link.classList.add('active');
            }
        });
    });


</script>

<script>
    function acceptCookies() {
        localStorage.setItem("cookieConsent", "accepted");
        document.getElementById("cookie-banner").style.display = "none";
    }

    function declineCookies() {
        localStorage.setItem("cookieConsent", "declined");
        document.getElementById("cookie-banner").style.display = "none";
    }

    function checkCookieConsent() {
        if (!localStorage.getItem("cookieConsent")) {
            document.getElementById("cookie-banner").style.display = "block";
        }
    }

    window.onload = checkCookieConsent;
</script>
		</body>
	</html>



