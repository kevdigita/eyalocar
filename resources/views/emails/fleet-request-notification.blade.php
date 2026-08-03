<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #FF9800; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
        .info-row { margin: 10px 0; padding: 10px; background: white; border-left: 4px solid #FF9800; }
        .label { font-weight: bold; color: #555; }
        .footer { text-align: center; margin-top: 20px; color: #777; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>📋 Nouvelle Demande de Gestion de Flotte WhatsApp</h2>
        </div>

        <div class="content">
            <p>Une nouvelle demande de gestion de flotte a été reçue via WhatsApp.</p>

            <div class="info-row">
                <span class="label">📞 Téléphone :</span> {{ $request->phone_number }}
            </div>

            <div class="info-row">
                <span class="label">📧 Email :</span> {{ $request->email ?? 'Non fourni' }}
            </div>

            <div class="info-row">
                <span class="label">🔖 Type de demande :</span>
                @if($request->request_type === 'insurance_reminder')
                    Rappel assurance / visite technique
                @elseif($request->request_type === 'parts_renewal')
                    Renouvellement des pièces
                @else
                    {{ $request->request_type }}
                @endif
            </div>

            @if($request->notes)
            <div class="info-row">
                <span class="label">📝 Notes :</span><br>
                {{ $request->notes }}
            </div>
            @endif

            <div class="info-row">
                <span class="label">📧 Client :</span>
                {{ $request->user->firstname ?? 'Client' }} {{ $request->user->lastname ?? 'WhatsApp' }}
            </div>

            <div class="info-row">
                <span class="label">🕒 Reçu le :</span> {{ $request->created_at->format('d/m/Y à H:i') }}
            </div>

            <p style="margin-top: 20px;">
                <a href="{{ config('app.url') }}/admin/requests/fleet/{{ $request->id }}"
                   style="background: #FF9800; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;">
                    Voir la demande complète
                </a>
            </p>
        </div>

        <div class="footer">
            <p>Eyalocar - Système automatisé WhatsApp</p>
        </div>
    </div>
</body>
</html>
