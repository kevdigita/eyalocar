<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #607D8B; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
        .stats-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        .stats-table th { background: #607D8B; color: white; padding: 10px; text-align: left; }
        .stats-table td { padding: 10px; border-bottom: 1px solid #ddd; }
        .stats-table tr:nth-child(even) { background: white; }
        .footer { text-align: center; margin-top: 20px; color: #777; font-size: 12px; }
        .success { color: #4CAF50; font-weight: bold; }
        .warning { color: #FF9800; font-weight: bold; }
        .error { color: #F44336; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>🧹 Rapport de Nettoyage WhatsApp</h2>
            <p>{{ now()->format('d/m/Y à H:i') }}</p>
        </div>

        <div class="content">
            <h3>📦 Archivage des conversations expirées</h3>
            <table class="stats-table">
                <tr>
                    <th>Métrique</th>
                    <th>Valeur</th>
                </tr>
                <tr>
                    <td>Conversations trouvées</td>
                    <td>{{ $archive_stats['total_found'] }}</td>
                </tr>
                <tr>
                    <td>Conversations archivées</td>
                    <td class="success">{{ $archive_stats['archived'] }}</td>
                </tr>
                <tr>
                    <td>Messages supprimés</td>
                    <td>{{ $archive_stats['deleted_messages'] }}</td>
                </tr>
                @if($archive_stats['errors'] > 0)
                <tr>
                    <td>Erreurs</td>
                    <td class="error">{{ $archive_stats['errors'] }}</td>
                </tr>
                @endif
            </table>

            @if($delete_stats)
            <h3>🗑️ Suppression des anciennes conversations</h3>
            <table class="stats-table">
                <tr>
                    <th>Métrique</th>
                    <th>Valeur</th>
                </tr>
                <tr>
                    <td>Anciennes conversations trouvées</td>
                    <td>{{ $delete_stats['total_found'] }}</td>
                </tr>
                <tr>
                    <td>Conversations supprimées</td>
                    <td class="success">{{ $delete_stats['deleted_conversations'] }}</td>
                </tr>
                <tr>
                    <td>Messages supprimés</td>
                    <td>{{ $delete_stats['deleted_messages'] }}</td>
                </tr>
                @if($delete_stats['errors'] > 0)
                <tr>
                    <td>Erreurs</td>
                    <td class="error">{{ $delete_stats['errors'] }}</td>
                </tr>
                @endif
            </table>
            @endif

            @if(!empty($archive_stats['conversations']))
            <h3>📋 Détails des conversations archivées</h3>
            <table class="stats-table">
                <tr>
                    <th>ID</th>
                    <th>Téléphone</th>
                    <th>Messages</th>
                    <th>Inactif depuis</th>
                </tr>
                @foreach($archive_stats['conversations'] as $conv)
                <tr>
                    <td>{{ $conv['id'] }}</td>
                    <td>{{ $conv['phone'] }}</td>
                    <td>{{ $conv['messages_count'] }}</td>
                    <td>{{ \Carbon\Carbon::parse($conv['inactive_since'])->format('d/m/Y H:i') }}</td>
                </tr>
                @endforeach
            </table>
            @endif
        </div>

        <div class="footer">
            <p>Eyalocar - Système automatisé WhatsApp</p>
            <p>Nettoyage automatique quotidien</p>
        </div>
    </div>
</body>
</html>
