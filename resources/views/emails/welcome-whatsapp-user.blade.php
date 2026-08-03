<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; background: #f4f4f4; }
        .container { max-width: 600px; margin: 20px auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 40px 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 28px; }
        .content { padding: 40px 30px; }
        .credentials-box { background: #f8f9fa; border-left: 4px solid #667eea; padding: 20px; margin: 20px 0; border-radius: 5px; }
        .credential-item { margin: 15px 0; }
        .credential-label { font-weight: bold; color: #555; display: block; margin-bottom: 5px; }
        .credential-value { font-size: 18px; color: #667eea; font-family: 'Courier New', monospace; background: white; padding: 10px; border-radius: 3px; display: inline-block; }
        .btn { display: inline-block; background: #667eea; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; font-weight: bold; }
        .btn:hover { background: #5568d3; }
        .warning-box { background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0; border-radius: 5px; }
        .features { margin: 30px 0; }
        .feature-item { padding: 10px 0; border-bottom: 1px solid #eee; }
        .feature-item:last-child { border-bottom: none; }
        .footer { background: #f8f9fa; padding: 20px; text-align: center; color: #777; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Bienvenue chez Eyalocar !</h1>
            <p>Votre compte a été créé avec succès</p>
        </div>

        <div class="content">
            <p>Bonjour <strong>{{ $user->firstname }}</strong>,</p>

            <p>Nous sommes ravis de vous compter parmi nos clients ! Votre compte Eyalocar est maintenant actif.</p>

            <div class="credentials-box">
                <h3 style="margin-top: 0; color: #667eea;">🔐 Vos identifiants de connexion</h3>

                <div class="credential-item">
                    <span class="credential-label">📧 Adresse email :</span>
                    <span class="credential-value">{{ $credentials['email'] }}</span>
                </div>

                <div class="credential-item">
                    <span class="credential-label">🔑 Mot de passe :</span>
                    <span class="credential-value">{{ $credentials['password'] }}</span>
                </div>
            </div>

            <div class="warning-box">
                <strong>⚠️ Important :</strong>
                <ul style="margin: 10px 0;">
                    <li>Conservez ces identifiants en lieu sûr</li>
                    <li>Ne partagez jamais votre mot de passe</li>
                    <li>Nous vous recommandons de changer votre mot de passe après la première connexion</li>
                </ul>
            </div>

            <div style="text-align: center;">
                <a href="{{ config('app.url') }}/login" class="btn">
                    🚀 Se connecter maintenant
                </a>
            </div>

            <div class="features">
                <h3 style="color: #667eea;">💡 Que pouvez-vous faire avec votre compte ?</h3>

                <div class="feature-item">
                    ✅ Consulter et gérer vos réservations
                </div>
                <div class="feature-item">
                    ✅ Suivre l'état de vos demandes
                </div>
                <div class="feature-item">
                    ✅ Modifier vos informations personnelles
                </div>
                <div class="feature-item">
                    ✅ Accéder à l'historique de vos locations
                </div>
                <div class="feature-item">
                    ✅ Bénéficier d'offres exclusives
                </div>
            </div>

            <p><strong>Mot de passe oublié ?</strong></p>
            <p>Pas de panique ! Vous pouvez le réinitialiser à tout moment sur :
                <a href="{{ config('app.url') }}/forgot-password">{{ config('app.url') }}/forgot-password</a>
            </p>

            <p>Besoin d'aide ? Notre équipe est à votre disposition :</p>
            <ul>
                <li>📧 Email : <a href="mailto:{{ config('mail.admin_email') }}">{{ config('mail.admin_email') }}</a></li>
                <li>📱 WhatsApp : Répondez directement à ce message</li>
            </ul>
        </div>

        <div class="footer">
            <p><strong>Eyalocar</strong> - Votre partenaire location de véhicules au Bénin</p>
            <p style="font-size: 12px; color: #999;">
                Cet email a été généré automatiquement, merci de ne pas y répondre.<br>
                Pour toute question, contactez-nous via les canaux mentionnés ci-dessus.
            </p>
        </div>
    </div>
</body>
</html>
