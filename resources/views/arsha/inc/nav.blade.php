<!-- ======= Header ======= -->

<header id="header" class="fixed-top ">
  <div class="container d-flex align-items-center">

    <style>
    #header .nav-link.active {
        color: #F9A622;
        font-weight: 600;
    }
    label { font-size:18px; }

    .responsive-center1 {
        color: white;
        font-size: 8vw;
        font-weight: 600;
        margin: 0;
    }
    .responsive-section {
        padding: 8vw;
        background-color:#114912;
    }
    @media (min-width: 1200px) {
        .responsive-center { font-size: 100px; }
        .responsive-section { padding: 10%; background-color:#114912; }
    }

    .button-link {
      display: inline-block;
      padding: 10px 20px;
      font-size: 16px;
      color: black;
      background-color: #F9A622;
      text-align: center;
      text-decoration: none;
      border-radius: 25px;
      border: 1px solid black;
      transition: background-color 0.3s ease;
    }
    .button-link:hover {
      background-color: #114912;
      border: 1px solid #F9A622;
    }

    .slick-dots li button:before { content: '–'; font-size: 30px; font-weight: 900; }
    .slick-dots li.slick-active button:before { content: '–'; color: #114912; }
    .slick-dots { text-align: center; padding-top: 10px; }
    .slick-dots li { margin: 0 0px; }
    .fade-img { opacity: 0; transition: opacity 3s ease; }
    .fade-img.visible { opacity: 1; }

    /* ── Modal de choix ─────────────────────────────────────── */
    #choice-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.55);
        backdrop-filter: blur(3px);
        z-index: 99999;
        align-items: center;
        justify-content: center;
    }
    #choice-modal-overlay.open {
        display: flex;
    }
    #choice-modal {
        background: #fff;
        border-radius: 20px;
        padding: 36px 32px 28px;
        max-width: 420px;
        width: calc(100% - 32px);
        box-shadow: 0 24px 60px rgba(0,0,0,0.18);
        position: relative;
        animation: modalIn .25s cubic-bezier(.34,1.56,.64,1) both;
    }
    @keyframes modalIn {
        from { opacity:0; transform: translateY(20px) scale(.96); }
        to   { opacity:1; transform: translateY(0)    scale(1);   }
    }
    #choice-modal .modal-close {
        position: absolute;
        top: 14px; right: 18px;
        background: none; border: none;
        font-size: 22px; color: #999;
        cursor: pointer; line-height: 1;
        transition: color .2s;
    }
    #choice-modal .modal-close:hover { color: #333; }
    #choice-modal .modal-icon {
        width: 52px; height: 52px;
        background: #EEF8EF;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 16px;
    }
    #choice-modal h3 {
        font-size: 18px; font-weight: 700;
        color: #111; margin: 0 0 6px;
    }
    #choice-modal p {
        font-size: 14px; color: #666;
        margin: 0 0 24px; line-height: 1.5;
    }
    .choice-btn {
        display: flex;
        align-items: center;
        gap: 14px;
        width: 100%;
        padding: 14px 18px;
        border-radius: 14px;
        border: 1.5px solid #E5E5E5;
        background: #fff;
        cursor: pointer;
        text-decoration: none;
        color: #111;
        font-size: 15px;
        font-weight: 600;
        transition: border-color .2s, background .2s, transform .15s;
        margin-bottom: 12px;
    }
    .choice-btn:last-child { margin-bottom: 0; }
    .choice-btn:hover { transform: translateY(-2px); text-decoration: none; color: #111; }
    .choice-btn.choice-web:hover  { border-color: #114912; background: #F0FAF1; }
    .choice-btn.choice-wa:hover   { border-color: #25D366; background: #F0FDF4; }
    .choice-btn .choice-btn-icon {
        width: 42px; height: 42px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .choice-web .choice-btn-icon { background: #EEF8EF; }
    .choice-wa  .choice-btn-icon { background: #E8FAF0; }
    .choice-btn .choice-btn-text { text-align: left; }
    .choice-btn .choice-btn-text small {
        display: block;
        font-size: 12px; font-weight: 400; color: #888;
        margin-top: 2px;
    }
    .choice-divider {
        display: flex; align-items: center; gap: 10px;
        margin: 4px 0 12px; color: #bbb; font-size: 12px;
    }
    .choice-divider::before, .choice-divider::after {
        content: ''; flex: 1; height: 1px; background: #eee;
    }
    </style>

    <h1 class="logo me-auto">
      <a href="/" id="logobleu"><img src="{{ asset('arsha') }}/assets/img/logo.png" alt="" title="" style="width:auto;height:80px" /></a>
      <a href="/" id="logoblanc"><img src="{{ asset('arsha') }}/assets/img/logo-blanc.png" alt="" title="" style="width:auto;height:80px" /></a>
    </h1>

    <nav id="navbar" class="navbar">
      <ul>
        <li><a class="nav-link scrollto" href="/">Accueil</a></li>

        <li class="dropdown">
          <a href="#"><span class="nav-link scrollto">Voitures</span> <i class="bi bi-chevron-down"></i></a>
          <ul>
            <li>
              {{-- Louer une voiture → choix site ou WhatsApp --}}
              <a href="#" onclick="openChoiceModal(event, 'voiture')">Louer une voiture</a>
            </li>
            <li><a href="/ajouter-voiture">Ajouter ma voiture</a></li>
          </ul>
        </li>

        <li class="dropdown">
          <a href="#"><span class="nav-link scrollto">Conducteurs</span> <i class="bi bi-chevron-down"></i></a>
          <ul>
            <li><a href="/rechercher-conducteur">Devenir conducteur</a></li>
            <li>
              {{-- Demander un conducteur → choix site ou WhatsApp --}}
              <a href="#" onclick="openChoiceModal(event, 'conducteur')">Demander un conducteur</a>
            </li>
          </ul>
        </li>

        <li class="dropdown">
          <a href="#"><span class="nav-link scrollto">Guides</span> <i class="bi bi-chevron-down"></i></a>
          <ul>
            <li><a href="/ajouter-guide">Devenir guide</a></li>
            <li>
              {{-- Demander un guide → choix site ou WhatsApp --}}
              <a href="#" onclick="openChoiceModal(event, 'guide')">Demander un guide</a>
            </li>
          </ul>
        </li>

        <li class="dropdown">
          <a href="#"><span class="nav-link scrollto">Livraison</span> <i class="bi bi-chevron-down"></i></a>
          <ul>
            <li><a href="{{ route('client.livraisons.index') }}">Mes livraisons</a></li>
          </ul>
        </li>

        <li style="margin-right:100px;" class="dropdown">
          <a href="#"><span class="nav-link scrollto">Mes demandes</span> <i class="bi bi-chevron-down"></i></a>
          <ul>
            <li><a href="/demande-voitures">Mes demandes de Voitures</a></li>
            <li><a href="/demande-conducteurs">Mes demandes de Conducteurs</a></li>
            <li><a href="/demande-guides">Mes demandes de Guides</a></li>
            <li><a href="/reservations">Mes Réservations</a></li>
            <li><a href="/paiements">Mes Paiements</a></li>
          </ul>
        </li>

        <li class="dropdown">
          <a href="#"><span class="nav-link scrollto">Mon compte</span> <i class="bi bi-chevron-down"></i></a>
          <ul>
            @auth
              <li><a href="profil">Profil ({{ Auth::user()->bonus }} points)</a></li>
              @php $isLivreur = \App\Models\Livreur::where('user_id', Auth::id())->exists(); @endphp
              @if($isLivreur || Auth::user()->role != 'staff')
                <li><a href="dashboard">Tableau de bord</a></li>
              @endif
            @else
              <li><a href="{{ route('login') }}">Se connecter</a></li>
              <li><a href="{{ route('register') }}">S'inscrire</a></li>
            @endauth
          </ul>
        </li>
      </ul>
      <i class="bi bi-list mobile-nav-toggle"></i>
    </nav>

  </div>

  {{-- Alerte numéro de téléphone --}}
  <div id="phone-alert" style="
      background: #FAEEDA;
      border-left: 4px solid #BA7517;
      padding: 12px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-top: 10px;
      left: 0; right: 0;
      z-index: 999;
      flex-wrap: wrap;
  ">
    <div style="display: flex; align-items: center; gap: 10px;">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#BA7517" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
      </svg>
      <span style="font-size: 14px; color: #633806; font-weight: 500;">
        Pensez à renseigner votre numéro de téléphone sur votre profil.
      </span>
    </div>
    <div style="display: flex; align-items: center; gap: 12px;">
      <a href="/profil" style="
          font-size: 13px; font-weight: 500; color: #633806;
          background: #FAC775; padding: 6px 14px; border-radius: 6px;
          text-decoration: none; border: 0.5px solid #BA7517; white-space: nowrap;
      ">Mettre à jour →</a>
      <button onclick="document.getElementById('phone-alert').style.display='none'" style="
          background: none; border: none; cursor: pointer;
          font-size: 18px; color: #854F0B; line-height: 1; padding: 0;
      ">&times;</button>
    </div>
  </div>
  @if(request()->is('profil'))
    <style>#phone-alert { display: none !important; }</style>
  @endif

</header><!-- End Header -->


<!-- ======= Modal de choix (site web / WhatsApp) ======= -->
<div id="choice-modal-overlay" onclick="closeChoiceModal(event)">
  <div id="choice-modal" role="dialog" aria-modal="true" aria-labelledby="choice-modal-title">

    <button class="modal-close" onclick="closeChoiceModalDirect()" aria-label="Fermer">&times;</button>

    <div class="modal-icon">
      <!-- Icône selon le contexte, injectée par JS -->
      <span id="choice-modal-icon-wrap"></span>
    </div>

    <h3 id="choice-modal-title">Comment souhaitez-vous continuer ?</h3>
    <p id="choice-modal-desc">Choisissez de poursuivre directement sur le site ou de nous contacter via WhatsApp.</p>

    <a id="choice-web-btn" href="#" class="choice-btn choice-web">
      <span class="choice-btn-icon">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#114912" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/>
          <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
        </svg>
      </span>
      <span class="choice-btn-text">
        Continuer sur le site
        <small>Remplissez le formulaire en ligne</small>
      </span>
    </a>

    <div class="choice-divider">ou</div>

    <a id="choice-wa-btn" href="#" target="_blank" rel="noopener" class="choice-btn choice-wa">
      <span class="choice-btn-icon">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="#25D366">
          <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/>
        </svg>
      </span>
      <span class="choice-btn-text">
        Continuer sur WhatsApp
        <small>Discutez avec nous en direct</small>
      </span>
    </a>

  </div>
</div>

<script>
(function () {
  var WHATSAPP_NUMBER = '22998630000';

  var config = {
    voiture: {
      label:   'une voiture',
      webUrl:  '/rechercher-voiture',
      waText:  'Bonjour, je souhaite louer une voiture.',
      icon:    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#114912" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13" rx="2"/><path d="M16 8h4l3 5v3h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
      desc:    'Vous souhaitez louer une voiture. Comment préférez-vous procéder ?',
    },
    conducteur: {
      label:   'un conducteur',
      webUrl:  '/rechercher-conducteur',
      waText:  'Bonjour, je souhaite demander un conducteur.',
      icon:    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#114912" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
      desc:    'Vous souhaitez demander un conducteur. Comment préférez-vous procéder ?',
    },
    guide: {
      label:   'un guide touristique',
      webUrl:  '/rechercher-guide',
      waText:  'Bonjour, je souhaite demander un guide touristique.',
      icon:    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#114912" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
      desc:    'Vous souhaitez demander un guide touristique. Comment préférez-vous procéder ?',
    },
  };

  window.openChoiceModal = function (e, type) {
    e.preventDefault();
    var c = config[type];
    if (!c) return;

    document.getElementById('choice-modal-icon-wrap').innerHTML = c.icon;
    document.getElementById('choice-modal-desc').textContent     = c.desc;
    document.getElementById('choice-web-btn').href               = c.webUrl;

    var waUrl = 'https://wa.me/' + WHATSAPP_NUMBER + '?text=' + encodeURIComponent(c.waText);
    document.getElementById('choice-wa-btn').href = waUrl;

    document.getElementById('choice-modal-overlay').classList.add('open');
    document.body.style.overflow = 'hidden';
  };

  window.closeChoiceModalDirect = function () {
    document.getElementById('choice-modal-overlay').classList.remove('open');
    document.body.style.overflow = '';
  };

  window.closeChoiceModal = function (e) {
    // Ferme seulement si on clique sur l'overlay (pas sur le modal lui-même)
    if (e.target === document.getElementById('choice-modal-overlay')) {
      closeChoiceModalDirect();
    }
  };

  // Fermeture avec Echap
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeChoiceModalDirect();
  });
})();
</script>
