<!DOCTYPE html>
<html lang="fr">

<head>
    <link href='https://fonts.googleapis.com/css?family=Ubuntu' rel='stylesheet'>
    <!-- Google tag (gtag.js) -->
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-K3PT31VCJD"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-K3PT31VCJD');
    </script>
    <!-- End Google tag (gtag.js) -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="/img/apple-icon.png">
    <link rel="icon" type="image/png" href="/img/favicon.png">
    <title>
        {{$title ?? ''}} - Eyalocar
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">





    <!-- firebase integration end -->

    <!-- Comment out (or don't include) services that you don't want to use -->
    <!-- <script src="https://www.gstatic.com/firebasejs/5.5.9/firebase-storage.js"></script> -->


    <!-- Add your stylesheets or other head content here -->
    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <!-- Nucleo Icons -->
   <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
<link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
<link id="pagestyle" href="{{ asset('assets/css/argon-dashboard.css') }}" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- CSS Files -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <!-- Inclure jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Inclure Bootstrap JavaScript -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>




<script src="{{ asset('assets/js/swal.js') }}"></script>

      <script>
        $(document).ready(function () {
            // Fonction pour mettre à jour le nombre de notifications
            function updateNotificationCount() {
                $.ajax({
                    type: "GET",
                    url: "/notifications", // Remplacez par le chemin de votre script PHP
                    success: function (response) {
                        // Mettez à jour le contenu du badge avec le résultat
                        $("#notification-count").text(response);
                    },
                    error: function (error) {
                        console.log("Erreur lors de la requête AJAX : " + error);
                    }
                });
            }

            // Appelez la fonction initiale
            updateNotificationCount();

            // Rafraîchissez le nombre de notifications toutes les X secondes (par exemple, toutes les 10 secondes)
            setInterval(updateNotificationCount, 10000);
        });
    </script>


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



</head>

<body class="{{ $class ?? '' }}">
    <script type="module">
        console.log("NIBEE WALAI");
        // Importer les modules nécessaires
        import { initializeApp } from 'https://www.gstatic.com/firebasejs/10.13.0/firebase-app.js';
        import { getMessaging, getToken, onMessage } from 'https://www.gstatic.com/firebasejs/10.13.0/firebase-messaging.js';

        var myInputElement = document.getElementById("deviceToken");

        // Your web app's Firebase configuration
        var firebaseConfig = {
        apiKey: "AIzaSyAwX1Selm6tSulubBgQesjQDY2wnCQFOj4",
        authDomain: "advanced-eyalocar.firebaseapp.com",
        databaseURL: "https://advanced-eyalocar-default-rtdb.firebaseio.com",
        projectId: "advanced-eyalocar",
        storageBucket: "advanced-eyalocar.appspot.com",
        messagingSenderId: "152343507164",
        appId: "1:152343507164:web:8f54096af4ff7fe099c419",
        measurementId: "G-K3PT31VCJD"
        };

        // Initialiser Firebase
        const app = initializeApp(firebaseConfig);
        const messaging = getMessaging(app);

        // Fonction pour demander la permission de recevoir des notifications
        async function requestNotificationPermission() {
            try {
                // Demander la permission d'afficher les notifications
                Notification.requestPermission().then(permission => {
                    if (permission === "granted") {
                        console.log("Notification permission granted.");
                        // Obtenir le token de notification
                        return getToken(messaging);
                    } else {
                        console.error("Notification permission denied.");
                    }
                }).then(token => {
                    if (token) {
                        console.log("Token received: ", token);
                        // Assurez-vous que `myInputElement` est défini dans votre DOM
                        document.getElementById("deviceToken").value = token;
                    }
                });
            } catch (err) {
                console.error("Unable to get permission to notify.", err);
            }
        }

        // Appeler la fonction pour demander la permission
        requestNotificationPermission();

        // Écouter les messages entrants
        onMessage(messaging, (payload) => {
            console.log("Message received: ", payload);
            const notificationTitle = payload.notification.title;
            const notificationOptions = {
                body: payload.notification.body,
                icon: 'chemin/vers/icone.png'
            };

            // Afficher la notification
            if (Notification.permission === "granted") {
                new Notification(notificationTitle, notificationOptions);
            }
        });
      </script>


    @guest
        @yield('content')
    @endguest

    @auth
        @if (in_array(request()->route()->getName(), ['sign-in-static', 'sign-up-static', 'login', 'register', 'recover-password', 'rtl', 'virtual-reality']))
            @yield('content')
        @else
            @if (!in_array(request()->route()->getName(), ['profile', 'profile-static']))
                <div class="min-height-300 bg-primary position-absolute w-100"></div>
            @elseif (in_array(request()->route()->getName(), ['profile-static', 'profile']))
                <div class="position-absolute w-100 min-height-300 top-0" style="background-image: url('https://raw.githubusercontent.com/creativetimofficial/public-assets/master/argon-dashboard-pro/assets/img/profile-layout-header.jpg'); background-position-y: 50%;">
                    <span class="mask bg-primary opacity-6"></span>
                </div>
            @endif
            @include('layouts.navbars.auth.sidenav')
                <main class="main-content border-radius-lg">
                    @yield('content')
                </main>
        @endif
    @endauth

<script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
    <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
    </script>
    <!-- Github buttons -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->

<script src="{{ asset('assets/js/argon-dashboard.js') }}"></script>
    @stack('js');

    <script src="https://cdn.kkiapay.me/k.js">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
  <script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>

  <script>
        $(document).ready( function () {
            $('#myTable').DataTable();
        });
    </script>

</body>


</html>
