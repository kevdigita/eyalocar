<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Eyalocar — Site en maintenance</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet" />
<style>
  :root {
    --green: #1b4d22;
    --green-light: #2a6634;
    --green-pale: #e8f0e9;
    --orange: #f5a623;
    --orange-dark: #d4881a;
    --white: #ffffff;
    --off: #f7f9f7;
    --muted: #6b8070;
    --text: #1a2b1d;
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--off);
    color: var(--text);
    min-height: 100vh;
    overflow-x: hidden;
  }

  /* ── Grille décorative fond ── */
  body::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image:
      linear-gradient(var(--green-pale) 1px, transparent 1px),
      linear-gradient(90deg, var(--green-pale) 1px, transparent 1px);
    background-size: 48px 48px;
    opacity: 0.5;
    z-index: 0;
  }

  /* ── Cercles décoratifs ── */
  .deco-circle {
    position: fixed;
    border-radius: 50%;
    z-index: 0;
    pointer-events: none;
  }
  .deco-1 {
    width: 520px; height: 520px;
    background: var(--green);
    opacity: 0.06;
    top: -140px; right: -140px;
  }
  .deco-2 {
    width: 320px; height: 320px;
    background: var(--orange);
    opacity: 0.07;
    bottom: -80px; left: -80px;
  }
  .deco-3 {
    width: 180px; height: 180px;
    background: var(--green);
    opacity: 0.05;
    bottom: 120px; right: 60px;
  }

  /* ── Bande supérieure ── */
  .topbar {
    position: relative;
    z-index: 10;
    background: var(--green);
    padding: 16px 40px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .topbar-logo {
    display: flex;
    align-items: center;
    gap: 14px;
    text-decoration: none;
  }

  .logo-icon {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
  }

  .brand-name {
    font-family: 'Syne', sans-serif;
    font-weight: 800;
    font-size: 22px;
    color: var(--white);
    letter-spacing: -0.5px;
  }
  .brand-name span { color: var(--orange); }

  .topbar-badge {
    font-size: 12px;
    font-weight: 500;
    color: var(--green);
    background: var(--orange);
    border-radius: 100px;
    padding: 5px 14px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    font-family: 'DM Sans', sans-serif;
  }

  /* ── Contenu central ── */
  .stage {
    position: relative;
    z-index: 5;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: calc(100vh - 76px);
    padding: 60px 24px;
    text-align: center;
  }

  /* ── Logo animé ── */
  .logo-wrap {
    position: relative;
    width: 120px;
    height: 120px;
    margin: 0 auto 40px;
  }

  .logo-wrap svg {
    width: 120px;
    height: 120px;
    animation: spin-slow 16s linear infinite;
    transform-origin: center;
  }

  .logo-center {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .logo-center svg {
    width: 40px;
    height: 40px;
    animation: none;
  }

  @keyframes spin-slow {
    from { transform: rotate(0deg); }
    to   { transform: rotate(360deg); }
  }

  /* ── Titre ── */
  .headline {
    font-family: 'Syne', sans-serif;
    font-weight: 800;
    font-size: clamp(36px, 6vw, 72px);
    line-height: 1.05;
    color: var(--green);
    letter-spacing: -2px;
    max-width: 700px;
    margin-bottom: 20px;
  }

  .headline em {
    font-style: normal;
    color: var(--orange);
  }

  /* ── Sous-titre ── */
  .subtitle {
    font-size: 17px;
    font-weight: 400;
    color: var(--muted);
    max-width: 480px;
    line-height: 1.7;
    margin-bottom: 48px;
  }

  /* ── Séparateur décoratif ── */
  .separator {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 0 auto 48px;
    width: 200px;
  }
  .separator-line {
    flex: 1;
    height: 1px;
    background: var(--green);
    opacity: 0.2;
  }
  .separator-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--orange);
  }

  /* ── Carte de statut ── */
  .status-card {
    background: var(--white);
    border: 1px solid rgba(27,77,34,0.12);
    border-radius: 20px;
    padding: 32px 40px;
    max-width: 520px;
    width: 100%;
    margin: 0 auto 40px;
  }

  .status-row {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 0;
    border-bottom: 1px solid rgba(27,77,34,0.07);
  }
  .status-row:last-child { border-bottom: none; }

  .status-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .status-icon.green { background: var(--green-pale); }
  .status-icon.orange { background: #fef4e2; }

  .status-text {
    text-align: left;
    flex: 1;
  }
  .status-label {
    font-size: 13px;
    color: var(--muted);
    margin-bottom: 2px;
  }
  .status-value {
    font-size: 15px;
    font-weight: 500;
    color: var(--text);
  }

  .status-pill {
    font-size: 11px;
    font-weight: 500;
    padding: 4px 10px;
    border-radius: 100px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .status-pill.active { background: #e8f0e9; color: var(--green); }
  .status-pill.soon   { background: #fef4e2; color: var(--orange-dark); }

  /* ── Barre de progression ── */
  .progress-wrap {
    margin: 10px 0 0;
    width: 100%;
  }
  .progress-track {
    width: 100%;
    height: 6px;
    background: var(--green-pale);
    border-radius: 100px;
    overflow: hidden;
  }
  .progress-bar {
    height: 100%;
    width: 0%;
    background: var(--orange);
    border-radius: 100px;
    animation: fill-bar 2.5s ease-out 0.5s forwards;
  }
  @keyframes fill-bar {
    to { width: 72%; }
  }
  .progress-labels {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: var(--muted);
    margin-top: 6px;
  }

  /* ── Contact ── */
  .contact-row {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-bottom: 14px;
    font-size: 14px;
    color: var(--muted);
  }
  .contact-row a {
    color: var(--green);
    font-weight: 500;
    text-decoration: none;
    border-bottom: 1px solid rgba(27,77,34,0.25);
    transition: border-color 0.2s;
  }
  .contact-row a:hover { border-color: var(--green); }

  /* ── Bouton retour ── */
  .btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--green);
    color: var(--white);
    font-family: 'DM Sans', sans-serif;
    font-size: 15px;
    font-weight: 500;
    padding: 14px 28px;
    border-radius: 12px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: background 0.2s, transform 0.15s;
    margin-top: 8px;
  }
  .btn:hover { background: var(--green-light); transform: translateY(-1px); }
  .btn:active { transform: translateY(0); }
  .btn svg { width: 16px; height: 16px; }

  /* ── Footer ── */
  .footer {
    position: relative;
    z-index: 5;
    text-align: center;
    padding: 20px;
    font-size: 12px;
    color: var(--muted);
    border-top: 1px solid rgba(27,77,34,0.08);
  }

  /* ── Pulsation point de statut ── */
  .pulse-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: var(--orange);
    display: inline-block;
    animation: pulse 1.8s ease-in-out infinite;
    margin-right: 6px;
  }
  @keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50%       { opacity: 0.4; transform: scale(0.7); }
  }

  /* ── Reveal animation au chargement ── */
  .reveal {
    opacity: 0;
    transform: translateY(24px);
    animation: reveal 0.7s ease forwards;
  }
  .reveal-2 { animation-delay: 0.15s; }
  .reveal-3 { animation-delay: 0.28s; }
  .reveal-4 { animation-delay: 0.40s; }
  .reveal-5 { animation-delay: 0.52s; }
  @keyframes reveal {
    to { opacity: 1; transform: translateY(0); }
  }

  @media (max-width: 600px) {
    .topbar { padding: 14px 20px; }
    .status-card { padding: 24px 20px; }
    .headline { letter-spacing: -1px; }
  }
</style>
</head>
<body>

<div class="deco-circle deco-1"></div>
<div class="deco-circle deco-2"></div>
<div class="deco-circle deco-3"></div>

<!-- Topbar -->
<header class="topbar">
  <a href="https://eyalocar.com" class="topbar-logo">
    <!-- Logo SVG reconstitué depuis l'image -->
    <svg class="logo-icon" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
      <!-- Arc supérieur -->
      <path d="M28 18 A36 36 0 0 1 72 18 L62 30 A22 22 0 0 0 38 30 Z" fill="white"/>
      <!-- Arc gauche -->
      <path d="M14 72 A36 36 0 0 1 14 38 L26 46 A22 22 0 0 0 26 64 Z" fill="white"/>
      <!-- Arc droit -->
      <path d="M86 38 A36 36 0 0 1 86 72 L74 64 A22 22 0 0 0 74 46 Z" fill="white"/>
      <!-- Bas gauche -->
      <path d="M26 64 A36 36 0 0 0 38 80 L32 92 A50 50 0 0 1 14 72 Z" fill="white"/>
      <!-- Bas droit -->
      <path d="M74 64 A36 36 0 0 1 62 80 L68 92 A50 50 0 0 0 86 72 Z" fill="white"/>
      <!-- Y orange -->
      <path d="M50 62 L50 75 M50 62 L40 50 M50 62 L60 50" stroke="#f5a623" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <span class="brand-name">eyalo<span>car</span></span>
  </a>
  <span class="topbar-badge">Maintenance</span>
</header>

<!-- Contenu principal -->
<main class="stage">

  <!-- Logo animé -->
  <div class="logo-wrap reveal">
    <!-- Anneau tournant -->
    <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M34 14 A54 54 0 0 1 86 14 L76 30 A36 36 0 0 0 44 30 Z" fill="#1b4d22"/>
      <path d="M14 86 A54 54 0 0 1 14 44 L30 52 A36 36 0 0 0 30 78 Z" fill="#1b4d22"/>
      <path d="M106 44 A54 54 0 0 1 106 86 L90 78 A36 36 0 0 0 90 52 Z" fill="#1b4d22"/>
      <path d="M30 78 A54 54 0 0 0 44 96 L36 110 A72 72 0 0 1 14 86 Z" fill="#1b4d22"/>
      <path d="M90 78 A54 54 0 0 1 76 96 L84 110 A72 72 0 0 0 106 86 Z" fill="#1b4d22"/>
    </svg>
    <!-- Y fixe au centre -->
    <div class="logo-center">
      <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M20 24 L20 34 M20 24 L10 12 M20 24 L30 12"
              stroke="#f5a623" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </div>
  </div>

  <h1 class="headline reveal reveal-2">Nous revenons<br />très <em>bientôt.</em></h1>

  <p class="subtitle reveal reveal-3">
    Notre équipe travaille activement pour améliorer votre expérience sur <strong>eyalocar.com</strong>.
    Merci de votre patience.
  </p>

  <div class="separator reveal reveal-3">
    <div class="separator-line"></div>
    <div class="separator-dot"></div>
    <div class="separator-line"></div>
  </div>

  <!-- Carte de statut -->
  <div class="status-card reveal reveal-4">

    <!-- Statut actuel -->
    <div class="status-row">
      <div class="status-icon orange">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#f5a623" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
      </div>
      <div class="status-text">
        <div class="status-label">Statut actuel</div>
        <div class="status-value"><span class="pulse-dot"></span>Maintenance en cours</div>
      </div>
      <span class="status-pill soon">En cours</span>
    </div>

    <!-- Durée estimée -->
    <div class="status-row">
      <div class="status-icon green">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#1b4d22" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
        </svg>
      </div>
      <div class="status-text">
        <div class="status-label">Retour prévu</div>
        <div class="status-value">Indeterminée</div>
      </div>
    </div>


  </div>

  <!-- Contact -->
  <div class="reveal reveal-5">
    <div class="contact-row">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>
      </svg>
      Des questions ? <a href="mailto:contact@eyalocar.com">contact@eyalocar.com</a>
    </div>
    <div style="text-align:center;">
      <a href="https://eyalocar.com" class="btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.51"/>
        </svg>
        Réessayer plus tard
      </a>
    </div>
  </div>

</main>

<footer class="footer">
  &copy; 2025 Eyalocar — Tous droits réservés &nbsp;·&nbsp; eyalocar.com
</footer>

</body>
</html>
