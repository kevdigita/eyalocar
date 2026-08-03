 @extends('arsha.app',['title' => "Conditions d'Utilisation eyalocar whatsapp bot"])

@section('content')<style>
    :root {
      --ink: #0d0d0d;
      --paper: #f5f0e8;
      --gold: #b8933a;
      --gold-light: #d4aa5a;
      --muted: #6b6355;
      --rule: #c8bfad;
      --accent-bg: #ede8dc;
      --white: #faf8f4;
    }

    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      background-color: var(--paper);
      color: var(--ink);
      font-family: 'Cormorant Garamond', Georgia, serif;
      font-size: 18px;
      line-height: 1.75;
      min-height: 100vh;
      position: relative;
      overflow-x: hidden;
    }

    /* ── Grain overlay ── */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
      pointer-events: none;
      z-index: 0;
      opacity: 0.5;
    }

    /* ── Sidebar navigation ── */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 240px;
      height: 100vh;
      background: var(--ink);
      padding: 48px 28px;
      display: flex;
      flex-direction: column;
      z-index: 100;
      overflow-y: auto;
    }

    .sidebar-logo {
      font-family: 'DM Mono', monospace;
      font-size: 10px;
      letter-spacing: 0.25em;
      text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 8px;
    }

    .sidebar-brand {
      font-family: 'Cormorant Garamond', serif;
      font-size: 22px;
      font-weight: 600;
      color: var(--white);
      line-height: 1.2;
      margin-bottom: 4px;
    }

    .sidebar-sub {
      font-family: 'DM Mono', monospace;
      font-size: 9px;
      color: var(--muted);
      letter-spacing: 0.15em;
      text-transform: uppercase;
      margin-bottom: 40px;
    }

    .sidebar-rule {
      width: 32px;
      height: 1px;
      background: var(--gold);
      margin-bottom: 32px;
    }

    .sidebar-nav {
      list-style: none;
      flex: 1;
    }

    .sidebar-nav li {
      margin-bottom: 6px;
    }

    .sidebar-nav a {
      display: block;
      font-family: 'DM Mono', monospace;
      font-size: 9.5px;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--muted);
      text-decoration: none;
      padding: 6px 0;
      border-bottom: 1px solid transparent;
      transition: color 0.2s, border-color 0.2s;
    }

    .sidebar-nav a:hover {
      color: var(--gold-light);
      border-color: var(--gold);
    }

    .sidebar-nav .nav-num {
      color: var(--gold);
      margin-right: 8px;
    }

    .sidebar-footer {
      font-family: 'DM Mono', monospace;
      font-size: 9px;
      color: #3a3630;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      line-height: 1.6;
    }

    /* ── Main content ── */
    .main {
      margin-left: 240px;
      min-height: 100vh;
      position: relative;
      z-index: 1;
    }

    /* ── Hero ── */
    .hero {
      background: var(--ink);
      padding: 80px 72px 64px;
      position: relative;
      overflow: hidden;
    }

    .hero::after {
      content: 'CGU';
      position: absolute;
      right: -20px;
      bottom: -40px;
      font-family: 'Cormorant Garamond', serif;
      font-size: 200px;
      font-weight: 300;
      color: rgba(255,255,255,0.03);
      line-height: 1;
      pointer-events: none;
      user-select: none;
    }

    .hero-eyebrow {
      font-family: 'DM Mono', monospace;
      font-size: 10px;
      letter-spacing: 0.3em;
      text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .hero-eyebrow::before {
      content: '';
      display: inline-block;
      width: 32px;
      height: 1px;
      background: var(--gold);
    }

    .hero-title {
      font-family: 'Cormorant Garamond', serif;
      font-size: clamp(32px, 4vw, 52px);
      font-weight: 300;
      color: var(--white);
      line-height: 1.15;
      max-width: 540px;
      margin-bottom: 24px;
    }

    .hero-title em {
      font-style: italic;
      color: var(--gold-light);
    }

    .hero-meta {
      display: flex;
      gap: 32px;
      flex-wrap: wrap;
    }

    .hero-meta-item {
      font-family: 'DM Mono', monospace;
      font-size: 10px;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--muted);
    }

    .hero-meta-item span {
      display: block;
      color: var(--white);
      margin-top: 4px;
      font-size: 11px;
    }

    /* ── Content area ── */
    .content {
      padding: 72px 72px 96px;
      max-width: 780px;
    }

    /* ── Intro block ── */
    .intro-block {
      border-left: 2px solid var(--gold);
      padding: 24px 28px;
      background: var(--accent-bg);
      margin-bottom: 56px;
    }

    .intro-block p {
      font-size: 17px;
      font-style: italic;
      color: var(--muted);
      line-height: 1.8;
    }

    /* ── Sections ── */
    .section {
      margin-bottom: 56px;
      animation: fadeUp 0.4s ease both;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(12px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .section-header {
      display: flex;
      align-items: baseline;
      gap: 16px;
      margin-bottom: 20px;
      padding-bottom: 12px;
      border-bottom: 1px solid var(--rule);
    }

    .section-num {
      font-family: 'DM Mono', monospace;
      font-size: 11px;
      color: var(--gold);
      letter-spacing: 0.1em;
      flex-shrink: 0;
    }

    .section-title {
      font-family: 'Cormorant Garamond', serif;
      font-size: 24px;
      font-weight: 600;
      color: var(--ink);
      line-height: 1.2;
    }

    .section-body {
      font-size: 17px;
      color: #2a2520;
      line-height: 1.85;
    }

    .section-body p {
      margin-bottom: 16px;
    }

    .section-body p:last-child {
      margin-bottom: 0;
    }

    .section-body strong {
      font-weight: 600;
      color: var(--ink);
    }

    /* ── Highlight box ── */
    .highlight-box {
      background: var(--ink);
      color: var(--white);
      padding: 24px 28px;
      margin: 24px 0;
    }

    .highlight-box p {
      font-size: 15px;
      line-height: 1.7;
      color: #c8bfad;
      margin-bottom: 0 !important;
    }

    .highlight-box strong {
      color: var(--gold-light) !important;
    }

    /* ── List ── */
    .styled-list {
      list-style: none;
      margin: 16px 0;
    }

    .styled-list li {
      display: flex;
      gap: 12px;
      font-size: 16px;
      color: #2a2520;
      line-height: 1.7;
      margin-bottom: 10px;
      padding-bottom: 10px;
      border-bottom: 1px solid var(--rule);
    }

    .styled-list li:last-child {
      border-bottom: none;
      margin-bottom: 0;
      padding-bottom: 0;
    }

    .styled-list li::before {
      content: '—';
      color: var(--gold);
      font-family: 'DM Mono', monospace;
      flex-shrink: 0;
      margin-top: 1px;
    }

    /* ── Tag row ── */
    .tag-row {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin: 16px 0;
    }

    .tag {
      font-family: 'DM Mono', monospace;
      font-size: 10px;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      padding: 5px 12px;
      border: 1px solid var(--rule);
      color: var(--muted);
      background: var(--white);
    }

    /* ── Contact block ── */
    .contact-block {
      background: var(--accent-bg);
      border: 1px solid var(--rule);
      padding: 32px 36px;
      margin-top: 32px;
    }

    .contact-block h3 {
      font-family: 'Cormorant Garamond', serif;
      font-size: 20px;
      font-weight: 600;
      margin-bottom: 16px;
    }

    .contact-line {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 10px;
      font-size: 15px;
    }

    .contact-label {
      font-family: 'DM Mono', monospace;
      font-size: 9px;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--gold);
      width: 64px;
      flex-shrink: 0;
    }

    .contact-value {
      color: var(--ink);
      font-weight: 400;
    }

    /* ── Footer ── */
    .page-footer {
      border-top: 1px solid var(--rule);
      padding: 32px 72px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 16px;
    }

    .footer-brand {
      font-family: 'Cormorant Garamond', serif;
      font-size: 18px;
      font-weight: 600;
      color: var(--ink);
    }

    .footer-meta {
      font-family: 'DM Mono', monospace;
      font-size: 9px;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--muted);
      text-align: right;
    }

    /* ── Responsive ── */
    @media (max-width: 900px) {
      .sidebar {
        display: none;
      }
      .main {
        margin-left: 0;
      }
      .hero {
        padding: 48px 32px 40px;
      }
      .content {
        padding: 48px 32px 64px;
      }
      .page-footer {
        padding: 24px 32px;
      }
    }

    @media (max-width: 560px) {
      .hero {
        padding: 40px 20px 32px;
      }
      .content {
        padding: 40px 20px 56px;
      }
      .page-footer {
        padding: 20px;
        flex-direction: column;
        align-items: flex-start;
      }
      .footer-meta {
        text-align: left;
      }
    }
  </style>



<!-- ── Main ── -->
<main class="main">

  <!-- Hero -->
  <header class="hero">
    <p class="hero-eyebrow">Document officiel</p>
    <h1 class="hero-title">Conditions Générales d'Utilisation du <em>Bot WhatsApp</em> Eyalocar</h1>
    <div class="hero-meta">
      <div class="hero-meta-item">
        Plateforme
        <span>WhatsApp (Meta)</span>
      </div>
      <div class="hero-meta-item">
Version {{ $version }}
      </div>
      <div class="hero-meta-item">
        Territoire
        <span>République du Bénin</span>
      </div>
      <div class="hero-meta-item">

        Entrée en vigueur : {{ $lastUpdated }}
      </div>
    </div>
  </header>

  <!-- Content -->
  <div class="content">

    <div class="intro-block">
      <p>En envoyant votre premier message à notre bot WhatsApp, vous reconnaissez avoir lu, compris et accepté sans réserve l'intégralité des présentes Conditions Générales d'Utilisation. Si vous n'acceptez pas ces conditions, veuillez cesser d'utiliser ce service immédiatement.</p>
    </div>

    <!-- 01 -->
    <section class="section" id="s1">
      <div class="section-header">
        <span class="section-num">01</span>
        <h2 class="section-title">Objet du service</h2>
      </div>
      <div class="section-body">
        <p>Les présentes Conditions Générales d'Utilisation (ci-après « CGU ») régissent l'accès et l'utilisation du bot WhatsApp mis à disposition par <strong>Eyalocar</strong>, société spécialisée dans la location de véhicules au Bénin (ci-après « Eyalocar », « nous » ou « la Société »).</p>
        <p>Ce bot conversationnel automatisé est accessible via l'application <strong>WhatsApp</strong>, propriété de Meta Platforms, Inc. Il permet aux utilisateurs d'effectuer des demandes de location de véhicules, de chauffeurs, de prise en charge, de gestion de flotte et de livraison, sans nécessiter d'application mobile supplémentaire.</p>
        <p>Le bot opère selon un système de navigation exclusivement numérique (touches 1 à 9) et met en relation l'utilisateur avec les équipes Eyalocar pour finaliser toute réservation ou demande.</p>
      </div>
    </section>

    <!-- 02 -->
    <section class="section" id="s2">
      <div class="section-header">
        <span class="section-num">02</span>
        <h2 class="section-title">Fonctionnalités disponibles</h2>
      </div>
      <div class="section-body">
        <p>Le bot WhatsApp Eyalocar propose les services suivants :</p>
        <ul class="styled-list">
          <li><strong>Location de véhicules</strong> — Réservation de berlines, SUV, 4×4, pick-ups, bus et mini-bus selon le budget et la durée souhaités.</li>
          <li><strong>Mise en location</strong> — Redirection des propriétaires souhaitant proposer leur véhicule sur la plateforme Eyalocar.</li>
          <li><strong>Service chauffeur</strong> — Demande d'un chauffeur professionnel selon le type de permis et l'âge requis.</li>
          <li><strong>Partenariat chauffeur</strong> — Orientation des candidats souhaitant devenir chauffeur partenaire Eyalocar.</li>
          <li><strong>Gestion de flotte</strong> — Rappels d'assurance, visites techniques et renouvellement de pièces pour entreprises.</li>
          <li><strong>Prise en charge</strong> — Transport depuis l'aéroport ou tout autre lieu, pour particuliers et entreprises.</li>
          <li><strong>Livraison</strong> — Redirection vers la plateforme pour les demandes de livraison.</li>
          <li><strong>Agent humain</strong> — Mise en contact immédiate avec un conseiller Eyalocar (disponible à tout moment via la touche 0).</li>
        </ul>

        <div class="highlight-box">
          <p><strong>Important :</strong> Le bot est un outil d'orientation et de collecte de demandes. Il ne constitue pas une confirmation définitive de réservation. Toute demande est soumise à validation par les équipes Eyalocar, qui vous contacteront sous 24 heures maximum.</p>
        </div>
      </div>
    </section>

    <!-- 03 -->
    <section class="section" id="s3">
      <div class="section-header">
        <span class="section-num">03</span>
        <h2 class="section-title">Conditions d'éligibilité</h2>
      </div>
      <div class="section-body">
        <p>Pour utiliser le bot WhatsApp Eyalocar, vous devez :</p>
        <ul class="styled-list">
          <li>Être titulaire d'un compte WhatsApp actif et personnel, conformément aux <strong>Conditions d'utilisation de WhatsApp / Meta</strong>.</li>
          <li>Avoir au moins <strong>18 ans révolus</strong> ou, si vous êtes mineur, agir sous la supervision et avec l'autorisation expresse d'un représentant légal.</li>
          <li>Disposer d'un numéro de téléphone valide, de préférence béninois ou international reconnu.</li>
          <li>Utiliser le bot uniquement à des fins légales et conformément aux présentes CGU.</li>
        </ul>
        <p>En interagissant avec le bot, vous déclarez remplir l'ensemble de ces conditions et vous engagez à fournir des informations exactes, complètes et à jour.</p>
      </div>
    </section>

    <!-- 04 -->
    <section class="section" id="s4">
      <div class="section-header">
        <span class="section-num">04</span>
        <h2 class="section-title">Protection des données personnelles</h2>
      </div>
      <div class="section-body">
        <p>La collecte et le traitement de vos données personnelles sont réalisés dans le strict respect de la législation applicable en République du Bénin, notamment les dispositions relatives à la protection des données personnelles, ainsi que du <strong>Règlement Général sur la Protection des Données (RGPD)</strong> pour les interactions impliquant des ressortissants européens.</p>

        <p><strong>Données collectées :</strong></p>
        <ul class="styled-list">
          <li>Numéro de téléphone WhatsApp (collecté automatiquement lors de la première interaction).</li>
          <li>Nom d'affichage WhatsApp (nom de profil, si disponible).</li>
          <li>Adresse email (collectée lors de certaines demandes de services).</li>
          <li>Informations relatives à la demande : type de véhicule, durée, budget, type de permis, localisation de prise en charge, type de client.</li>
          <li>Historique des échanges avec le bot à des fins de traitement de la demande et d'amélioration du service.</li>
        </ul>

        <p><strong>Finalités du traitement :</strong></p>
        <ul class="styled-list">
          <li>Traitement et suivi de vos demandes de services Eyalocar.</li>
          <li>Création et gestion de votre compte utilisateur sur la plateforme Eyalocar.</li>
          <li>Envoi de confirmations et de communications liées à votre demande.</li>
          <li>Amélioration de l'expérience utilisateur et du service bot.</li>
          <li>Conformité aux obligations légales et réglementaires.</li>
        </ul>

        <p><strong>Conservation des données :</strong> Vos données sont conservées pendant la durée nécessaire à l'exécution du service, puis pendant la période légale applicable. Vous disposez d'un droit d'accès, de rectification, de suppression et de portabilité de vos données. Pour exercer ces droits, contactez-nous à l'adresse indiquée à la section 12.</p>

        <div class="highlight-box">
          <p><strong>Note sur Meta :</strong> Vos échanges transitent par l'infrastructure de WhatsApp (Meta Platforms, Inc.). Eyalocar n'a pas de contrôle sur les données traitées directement par Meta. Nous vous invitons à consulter la <strong>Politique de confidentialité de WhatsApp</strong> disponible sur <strong>whatsapp.com</strong> pour comprendre les pratiques de Meta en matière de données.</p>
        </div>
      </div>
    </section>

    <!-- 05 -->
    <section class="section" id="s5">
      <div class="section-header">
        <span class="section-num">05</span>
        <h2 class="section-title">Collecte et sécurité des informations</h2>
      </div>
      <div class="section-body">
        <p>Eyalocar met en œuvre des mesures techniques et organisationnelles appropriées pour sécuriser vos données personnelles contre tout accès non autorisé, divulgation, altération ou destruction. Ces mesures comprennent notamment :</p>
        <ul class="styled-list">
          <li>Pseudonymisation des numéros de téléphone dans les journaux système (seuls les 4 derniers chiffres sont visibles).</li>
          <li>Chiffrement des échanges entre le bot et les serveurs Eyalocar.</li>
          <li>Accès restreint aux données par le personnel habilité uniquement.</li>
          <li>Système de codes de confirmation à usage unique pour la vérification d'email (valable 10 minutes, 3 tentatives maximum).</li>
        </ul>
        <p>Vos données ne sont jamais vendues à des tiers. Elles peuvent être partagées uniquement avec des prestataires techniques impliqués dans la fourniture du service, sous réserve d'engagements contractuels de confidentialité.</p>
      </div>
    </section>

    <!-- 06 -->
    <section class="section" id="s6">
      <div class="section-header">
        <span class="section-num">06</span>
        <h2 class="section-title">Utilisation acceptable</h2>
      </div>
      <div class="section-body">
        <p>L'utilisation du bot WhatsApp Eyalocar est strictement réservée à des fins légitimes et personnelles ou professionnelles. Il est expressément interdit de :</p>
        <ul class="styled-list">
          <li>Fournir des informations fausses, trompeuses ou frauduleuses lors des interactions avec le bot.</li>
          <li>Tenter de contourner, perturber ou compromettre le fonctionnement normal du bot ou des systèmes sous-jacents.</li>
          <li>Utiliser le service à des fins illicites, contraires à l'ordre public ou aux bonnes mœurs.</li>
          <li>Envoyer des messages en masse, du spam ou tout contenu automatisé non autorisé.</li>
          <li>Usurper l'identité d'un tiers ou se faire passer pour un représentant d'Eyalocar.</li>
          <li>Collecter ou extraire des données relatives à d'autres utilisateurs du service.</li>
        </ul>

        <div class="tag-row">
          <span class="tag">Usage personnel</span>
          <span class="tag">Usage professionnel</span>
          <span class="tag">Majorité requise</span>
          <span class="tag">Informations exactes</span>
          <span class="tag">Bonne foi</span>
        </div>

        <p>Tout manquement à ces règles pourra entraîner la suspension immédiate de votre accès au service et, le cas échéant, des poursuites judiciaires conformément aux lois en vigueur en République du Bénin.</p>
      </div>
    </section>

    <!-- 07 -->
    <section class="section" id="s7">
      <div class="section-header">
        <span class="section-num">07</span>
        <h2 class="section-title">Responsabilités et limitations</h2>
      </div>
      <div class="section-body">
        <p><strong>Responsabilité d'Eyalocar :</strong> Eyalocar s'engage à mettre tout en œuvre pour assurer le bon fonctionnement du bot et la qualité du traitement de vos demandes. Toutefois, Eyalocar ne saurait être tenu responsable :</p>
        <ul class="styled-list">
          <li>Des interruptions temporaires du service dues à des opérations de maintenance, des pannes techniques ou des défaillances de l'infrastructure WhatsApp / Meta.</li>
          <li>Des délais de traitement des demandes imputables à des circonstances indépendantes de notre volonté.</li>
          <li>Des pertes de données résultant d'une mauvaise utilisation du service par l'utilisateur.</li>
          <li>De toute indisponibilité du service liée aux conditions générales d'utilisation de WhatsApp ou aux décisions de Meta Platforms, Inc.</li>
        </ul>

        <p><strong>Responsabilité de l'utilisateur :</strong> L'utilisateur est seul responsable de l'exactitude des informations transmises, de la sécurité de son compte WhatsApp, et du respect des présentes CGU. Toute demande soumise via le bot engage la responsabilité de l'utilisateur.</p>

        <div class="highlight-box">
          <p><strong>Limites horaires :</strong> Le bot peut être soumis à des limites de traitement en cas de volume élevé de messages. Des délais de réponse peuvent survenir aux heures de pointe (12h–14h). En cas de limitation, un message informatif vous sera envoyé automatiquement.</p>
        </div>
      </div>
    </section>

    <!-- 08 -->
    <section class="section" id="s8">
      <div class="section-header">
        <span class="section-num">08</span>
        <h2 class="section-title">Propriété intellectuelle</h2>
      </div>
      <div class="section-body">
        <p>L'ensemble des éléments constitutifs du bot WhatsApp Eyalocar — y compris les algorithmes, les flux conversationnels, les textes, les identifiants et la logique de traitement — est la propriété exclusive d'Eyalocar et est protégé par les lois relatives à la propriété intellectuelle applicables en République du Bénin et à l'international.</p>
        <p>Toute reproduction, représentation, modification, adaptation ou exploitation de ces éléments, sous quelque forme et à quelque titre que ce soit, sans autorisation préalable et écrite d'Eyalocar, est strictement interdite et constituerait une contrefaçon sanctionnée par les textes en vigueur.</p>
        <p>La marque <strong>Eyalocar</strong>, le logo et les éléments distinctifs associés sont des marques déposées. Leur utilisation non autorisée est interdite.</p>
      </div>
    </section>

    <!-- 09 -->
    <section class="section" id="s9">
      <div class="section-header">
        <span class="section-num">09</span>
        <h2 class="section-title">Conformité aux règles Meta / WhatsApp</h2>
      </div>
      <div class="section-body">
        <p>Le bot WhatsApp Eyalocar est développé et opéré dans le strict respect des politiques de Meta Platforms, Inc., notamment :</p>
        <ul class="styled-list">
          <li>Les <strong>WhatsApp Business Platform Terms of Service</strong> — régissant l'usage de l'API WhatsApp Business.</li>
          <li>Les <strong>WhatsApp Commerce Policy</strong> — définissant les produits et services commercialisables via WhatsApp.</li>
          <li>Les <strong>Meta Platform Terms</strong> et les <strong>Developer Policies</strong> applicables.</li>
          <li>La politique de messagerie responsable de WhatsApp, incluant les fenêtres de conversation de 24 heures.</li>
        </ul>
        <p>En cas de modification des politiques Meta affectant le fonctionnement du bot, Eyalocar s'engage à adapter son service dans les meilleurs délais. L'utilisation du service implique également votre acceptation des Conditions d'Utilisation et de la Politique de Confidentialité de WhatsApp et Meta.</p>

        <div class="highlight-box">
          <p><strong>Fenêtre de 24 heures :</strong> Conformément aux règles WhatsApp, le bot peut uniquement vous répondre dans les 24 heures suivant votre dernier message. Après ce délai, votre conversation sera réinitialisée et vous devrez envoyer un nouveau message pour relancer la discussion.</p>
        </div>
      </div>
    </section>

    <!-- 10 -->
    <section class="section" id="s10">
      <div class="section-header">
        <span class="section-num">10</span>
        <h2 class="section-title">Modifications des CGU</h2>
      </div>
      <div class="section-body">
        <p>Eyalocar se réserve le droit de modifier les présentes CGU à tout moment, notamment pour se conformer à l'évolution des réglementations en vigueur, aux modifications des politiques Meta / WhatsApp, ou à l'évolution du service.</p>
        <p>En cas de modification substantielle, Eyalocar s'efforcera d'informer les utilisateurs actifs par message WhatsApp ou par email dans un délai raisonnable avant l'entrée en vigueur des nouvelles conditions.</p>
        <p>La poursuite de l'utilisation du bot après l'entrée en vigueur de modifications vaut acceptation des nouvelles CGU. Il vous appartient de consulter régulièrement la version en vigueur des présentes conditions, accessible sur notre site web.</p>
      </div>
    </section>

    <!-- 11 -->
    <section class="section" id="s11">
      <div class="section-header">
        <span class="section-num">11</span>
        <h2 class="section-title">Droit applicable et règlement des litiges</h2>
      </div>
      <div class="section-body">
        <p>Les présentes CGU sont régies et interprétées conformément au droit de la <strong>République du Bénin</strong>. En cas de litige relatif à l'interprétation, à l'exécution ou à la résiliation des présentes conditions, les parties s'engagent à rechercher une solution amiable dans un délai de trente (30) jours à compter de la notification du litige.</p>
        <p>À défaut de règlement amiable, tout litige sera soumis à la compétence exclusive des tribunaux compétents de <strong>Cotonou, Bénin</strong>, nonobstant pluralité de défendeurs ou appel en garantie.</p>
      </div>
    </section>

    <!-- 12 -->
    <section class="section" id="s12">
      <div class="section-header">
        <span class="section-num">12</span>
        <h2 class="section-title">Contact et réclamations</h2>
      </div>
      <div class="section-body">
        <p>Pour toute question relative aux présentes CGU, à la protection de vos données personnelles ou à l'exercice de vos droits, vous pouvez nous contacter par les moyens suivants :</p>

        <div class="contact-block">
          <h3>Eyalocar — Service Clientèle</h3>
          <div class="contact-line">
            <span class="contact-label">WhatsApp</span>
            <span class="contact-value">Tapez <strong>0</strong> dans le bot pour joindre un agent humain</span>
          </div>
          <div class="contact-line">
            <span class="contact-label">Email</span>
            <span class="contact-value">contact@eyalocar.com</span>
<a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
          </div>
          <div class="contact-line">
            <span class="contact-label">Site web</span>
            <span class="contact-value">www.eyalocar.com</span>
          </div>
          <div class="contact-line">
            <span class="contact-label">Adresse</span>
            <span class="contact-value">Cotonou, République du Bénin</span>
          </div>
       
        </div>

        <p style="margin-top: 24px; font-size: 15px; color: var(--muted); font-style: italic;">Toute réclamation doit être adressée par écrit (email ou courrier) et sera traitée dans un délai maximal de 15 jours ouvrés à compter de sa réception.</p>
      </div>
    </section>

  </div><!-- /content -->


</main>

</body>
</html>

@endsection
