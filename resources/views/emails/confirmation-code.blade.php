<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .container {
            background-color: #f9f9f9;
            border-radius: 10px;
            padding: 30px;
            border: 1px solid #e0e0e0;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #2c3e50;
            margin: 0;
        }
        .code-box {
            background-color: #fff;
            border: 2px dashed #4CAF50;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
            margin: 30px 0;
        }
        .code {
            font-size: 36px;
            font-weight: bold;
            color: #4CAF50;
            letter-spacing: 8px;
            font-family: 'Courier New', monospace;
        }
        .info {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #777;
            font-size: 14px;
        }
        .warning {
            color: #d32f2f;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔐 Code de Confirmation</h1>
            <p>Eyalocar - Location de véhicules</p>
        </div>

        <p>Bonjour <strong>{{ $userName }}</strong>,</p>

        <p>Nous avons reçu une demande pour associer ce compte email à un nouveau numéro WhatsApp.</p>

        <div class="code-box">
            <p style="margin: 0 0 10px 0; color: #666;">Votre code de confirmation :</p>
            <div class="code">{{ $code }}</div>
        </div>

        <div class="info">
            <p style="margin: 0;"><strong>⏱️ Important :</strong></p>
            <ul style="margin: 10px 0 0 0;">
                <li>Ce code est valide pendant <strong>10 minutes</strong></li>
                <li>Vous avez <strong>3 tentatives maximum</strong></li>
                <li>Saisissez ce code sur WhatsApp pour confirmer</li>
            </ul>
        </div>

        <p class="warning">⚠️ Si vous n'avez pas fait cette demande, ignorez cet email et votre compte restera sécurisé.</p>

        <p>Pour toute question, contactez-nous :</p>
        <ul>
            <li>📧 Email : <a href="mailto:support@eyalocar.com">support@eyalocar.com</a></li>
            <li>📱 WhatsApp : Tapez 0 dans le chat</li>
        </ul>

        <div class="footer">
            <p>Eyalocar - Votre partenaire location au Bénin</p>
            <p style="font-size: 12px; color: #999;">
                Cet email a été envoyé automatiquement, merci de ne pas y répondre.
            </p>
        </div>
    </div>
</body>
</html>
