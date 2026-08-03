<?php

namespace App\Console\Commands;

use App\Services\WhatsApp\ConversationCleanupService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class CleanupWhatsAppConversations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'whatsapp:cleanup-conversations
                            {--timeout= : Timeout en minutes (défaut: 1440)}
                            {--delete-old : Supprimer les conversations archivées > 90 jours}
                            {--days-old= : Âge minimum pour suppression (défaut: 90)}
                            {--dry-run : Simulation sans suppression réelle}
                            {--stats : Afficher seulement les statistiques}
                            {--notify : Envoyer notification email à l\'admin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Nettoie les conversations WhatsApp inactives';

    /**
     * Execute the console command.
     */
    public function handle(ConversationCleanupService $cleanupService): int
    {
        $this->info('🧹 Nettoyage des conversations WhatsApp');
        $this->newLine();

        // Mode statistiques uniquement
        if ($this->option('stats')) {
            $this->displayStats($cleanupService);
            return self::SUCCESS;
        }

        $dryRun = $this->option('dry-run');

        if ($dryRun) {
            $this->warn('⚠️  MODE SIMULATION - Aucune suppression réelle');
            $this->newLine();
        }

        // Archivage des conversations expirées
        $this->info('📦 Archivage des conversations expirées...');
        $timeout = (int) ($this->option('timeout') ?? config('ultramsg.conversation_timeout', 1440));

        $archiveStats = $cleanupService->cleanupExpiredConversations($timeout, $dryRun);

        $this->displayArchiveResults($archiveStats, $dryRun);

        // Suppression des anciennes conversations archivées (optionnel)
        if ($this->option('delete-old')) {
            $this->newLine();
            $this->info('🗑️  Suppression des anciennes conversations archivées...');

            $daysOld = (int) ($this->option('days-old') ?? 90);
            $deleteStats = $cleanupService->deleteOldArchivedConversations($daysOld, $dryRun);

            $this->displayDeleteResults($deleteStats, $dryRun);
        }

        // Notification email admin
        if ($this->option('notify') && !$dryRun) {
            $this->sendNotificationEmail($archiveStats, $deleteStats ?? null);
        }

        $this->newLine();
        $this->info('✅ Nettoyage terminé avec succès');

        return self::SUCCESS;
    }

    /**
     * Affiche les statistiques des conversations
     */
    private function displayStats(ConversationCleanupService $cleanupService): void
    {
        $stats = $cleanupService->getConversationStats();

        $this->info('📊 STATISTIQUES DES CONVERSATIONS');
        $this->newLine();

        $this->table(
            ['Métrique', 'Valeur'],
            [
                ['Total conversations', $stats['total_conversations']],
                ['Conversations actives', $stats['active_conversations']],
                ['Conversations archivées', $stats['archived_conversations']],
                ['Total messages', $stats['total_messages']],
            ]
        );

        $this->newLine();
        $this->info('📈 Activité récente');
        $this->table(
            ['Période', 'Conversations'],
            [
                ['Dernière heure', $stats['recent_activity']['last_hour']],
                ['Dernières 24h', $stats['recent_activity']['last_24h']],
                ['Dernière semaine', $stats['recent_activity']['last_week']],
            ]
        );

        if (!empty($stats['conversations_by_state'])) {
            $this->newLine();
            $this->info('🔄 Conversations par état');

            $stateData = [];
            foreach ($stats['conversations_by_state'] as $state => $count) {
                $stateData[] = [$state, $count];
            }

            $this->table(['État', 'Nombre'], $stateData);
        }
    }

    /**
     * Affiche les résultats d'archivage
     */
    private function displayArchiveResults(array $stats, bool $dryRun): void
    {
        $this->table(
            ['Métrique', 'Valeur'],
            [
                ['Conversations trouvées', $stats['total_found']],
                [$dryRun ? 'Seraient archivées' : 'Archivées', $stats['archived']],
                ['Messages supprimés', $stats['deleted_messages']],
                ['Erreurs', $stats['errors']],
            ]
        );

        if (!empty($stats['conversations']) && $this->output->isVerbose()) {
            $this->newLine();
            $this->info('📋 Détails des conversations :');

            foreach ($stats['conversations'] as $conv) {
                $this->line(sprintf(
                    '  • ID: %d | Téléphone: %s | Inactif depuis: %s | Messages: %d',
                    $conv['id'],
                    $conv['phone'],
                    $conv['inactive_since'],
                    $conv['messages_count']
                ));
            }
        }

        if ($stats['errors'] > 0) {
            $this->newLine();
            $this->warn("⚠️  {$stats['errors']} erreur(s) détectée(s). Consultez les logs.");
        }
    }

    /**
     * Affiche les résultats de suppression
     */
    private function displayDeleteResults(array $stats, bool $dryRun): void
    {
        $this->table(
            ['Métrique', 'Valeur'],
            [
                ['Anciennes conversations trouvées', $stats['total_found']],
                [$dryRun ? 'Seraient supprimées' : 'Supprimées', $stats['deleted_conversations']],
                ['Messages supprimés', $stats['deleted_messages']],
                ['Erreurs', $stats['errors']],
            ]
        );
    }

    /**
     * Envoie une notification email à l'admin
     */
    private function sendNotificationEmail(array $archiveStats, ?array $deleteStats): void
    {
        try {
            Mail::send('emails.cleanup-notification', [
                'archive_stats' => $archiveStats,
                'delete_stats' => $deleteStats,
            ], function ($message) {
                $message->to(config('mail.admin_email'))
                        ->subject('🧹 Rapport de nettoyage WhatsApp - ' . now()->format('d/m/Y'));
            });

            $this->info('📧 Notification envoyée à l\'administrateur');
        } catch (\Exception $e) {
            $this->error('❌ Erreur lors de l\'envoi de la notification: ' . $e->getMessage());
        }
    }
}
