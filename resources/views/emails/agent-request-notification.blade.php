<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #F44336; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
        .info-row { margin: 10px 0; padding: 10px; background: white; border-left: 4px solid #F44336; }
        .label { font-weight: bold; color: #555; }
        .urgent { background: #ffebee; padding: 15px; border: 2px solid #F44336; border-radius: 5px; margin: 20px 0; }
        .footer { text-align: center; margin-top: 20px; color: #777; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>🚨 URGENT - Demande d'Agent WhatsApp</h2>
        </div>

        <div class="content">
            <div class="urgent">
                <strong>⚠️ ATTENTION :</strong> Un client demande à parler à un agent humain immédiatement.
            </div>

            <p>Un client a demandé une assistance personnalisée via WhatsApp.</p>

            <div class="info-row">
                <span class="label">📞 Téléphone :</span> {{ $conversation->phone_number }}
            </div>

            <div class="info-row">
                <span class="label">🔄 État de la conversation :</span> {{ $conversation->state->value }}
            </div>

            @if($conversation->context)
            <div class="info-row">
                <span class="label">📝 Contexte :</span><br>
                <pre style="background: #f5f5f5; padding: 10px; border-radius: 3px; font-size: 12px;">{{ json_encode($conversation->context, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
            </div>
            @endif

            <div class="info-row">
                <span class="label">💬 Dernières interactions :</span>
                @php
                    $messages = $conversation->messages()->orderBy('created_at', 'desc')->limit(5)->get();
                @endphp
                @foreach($messages as $message)
                    <div style="margin: 5px 0; padding: 5px; background: {{ $message->direction === 'inbound' ? '#e3f2fd' : '#f1f8e9' }}; border-radius: 3px;">
                        <small><strong>{{ $message->direction === 'inbound' ? '👤 Client' : '🤖 Bot' }}</strong> - {{ $message->created_at->format('H:i') }}</small><br>
                        {{ Str::limit($message->message, 100) }}
                    </div>
                @endforeach
            </div>

            <div class="info-row">
                <span class="label">🕒 Demande reçue le :</span> {{ $conversation->last_interaction_at->format('d/m/Y à H:i:s') }}
            </div>

            <p style="margin-top: 20px; text-align: center;">
                <a href="https://web.whatsapp.com/send?phone={{ $conversation->phone_number }}"
                   style="background: #25D366; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block; font-weight: bold;">
                    💬 Répondre sur WhatsApp
                </a>
            </p>
        </div>

        <div class="footer">
            <p>Eyalocar - Système automatisé WhatsApp</p>
            <p style="color: #F44336; font-weight: bold;">Cette demande nécessite une réponse prioritaire</p>
        </div>
    </div>
</body>
</html>
