<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #4CAF50; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
        .info-row { margin: 10px 0; padding: 10px; background: white; border-left: 4px solid #4CAF50; }
        .label { font-weight: bold; color: #555; }
        .footer { text-align: center; margin-top: 20px; color: #777; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>🚗 Nouvelle Demande de Véhicule WhatsApp</h2>
        </div>

        <div class="content">
            <p>Une nouvelle demande de réservation de véhicule a été reçue via WhatsApp.</p>

            <div class="info-row">
                <span class="label">📞 Téléphone :</span> {{ $request->phone_number }}
            </div>

            <div class="info-row">
                <span class="label">📁 Catégorie :</span> {{ $request->category->category_name ?? 'Non spécifié' }}
            </div>

            <div class="info-row">
                <span class="label">📅 Durée :</span> {{ $request->rental_days }} jour(s)
            </div>

            <div class="info-row">
                <span class="label">💰 Budget/jour :</span> {{ number_format($request->budget, 0, ',', ' ') }} FCFA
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
                @if($request->user->email)
                    ({{ $request->user->email }})
                @endif
            </div>

            <div class="info-row">
                <span class="label">🕒 Reçu le :</span> {{ $request->created_at->format('d/m/Y à H:i') }}
            </div>

            <p style="margin-top: 20px;">
                <a href="{{ config('app.url') }}/admin/requests/cars/{{ $request->id }}"
                   style="background: #4CAF50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;">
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
