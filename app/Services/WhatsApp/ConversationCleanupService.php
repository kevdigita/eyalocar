<?php

namespace App\Services\WhatsApp;

use App\Models\WhatsAppConversation;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ConversationCleanupService
{
    /**
     * Nettoie les conversations expirées
     *
     * @param int $timeoutMinutes Délai d'inactivité en minutes (défaut: 24h)
     * @param bool $dryRun Mode simulation (ne supprime pas réellement)
     * @return array Statistiques du nettoyage
     */
    public function cleanupExpiredConversations(int $timeoutMinutes = null, bool $dryRun = false): array
    {
        $timeoutMinutes = $timeoutMinutes ?? config('ultramsg.conversation_timeout', 1440);
        $expirationDate = now()->subMinutes($timeoutMinutes);

        Log::channel('whatsapp')->info('Starting conversation cleanup', [
            'timeout_minutes' => $timeoutMinutes,
            'expiration_date' => $expirationDate->toDateTimeString(),
            'dry_run' => $dryRun,
        ]);

        // Trouver les conversations expirées
        $expiredConversations = WhatsAppConversation::where('is_active', true)
            ->where('last_interaction_at', '<', $expirationDate)
            ->get();

        $stats = [
            'total_found' => $expiredConversations->count(),
            'archived' => 0,
            'deleted_messages' => 0,
            'errors' => 0,
            'conversations' => [],
        ];

        if ($expiredConversations->isEmpty()) {
            Log::channel('whatsapp')->info('No expired conversations found');
            return $stats;
        }

        foreach ($expiredConversations as $conversation) {
            try {
                $messageCount = $conversation->messages()->count();

                $conversationData = [
                    'id' => $conversation->id,
                    'phone' => $conversation->phone_number,
                    'inactive_since' => $conversation->last_interaction_at->toDateTimeString(),
                    'messages_count' => $messageCount,
                    'state' => $conversation->state->value,
                ];

                if (!$dryRun) {
                    // Archiver la conversation (désactiver au lieu de supprimer)
                    $conversation->update([
                        'is_active' => false,
                        'context' => null, // Vider le contexte pour économiser l'espace
                    ]);

                    // Option 1 : Supprimer les messages anciens
                    // $deletedMessages = $conversation->messages()->delete();

                    // Option 2 : Garder les messages pour historique (recommandé)
                    $deletedMessages = 0;

                    $stats['archived']++;
                    $stats['deleted_messages'] += $deletedMessages;

                    Log::channel('whatsapp')->info('Conversation archived', $conversationData);
                } else {
                    Log::channel('whatsapp')->info('Conversation would be archived (dry run)', $conversationData);
                }

                $stats['conversations'][] = $conversationData;

            } catch (\Exception $e) {
                $stats['errors']++;

                Log::channel('whatsapp')->error('Error cleaning conversation', [
                    'conversation_id' => $conversation->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
            }
        }

        Log::channel('whatsapp')->info('Conversation cleanup completed', [
            'stats' => $stats,
            'dry_run' => $dryRun,
        ]);

        return $stats;
    }

    /**
     * Supprime définitivement les anciennes conversations archivées
     *
     * @param int $daysOld Âge minimum en jours pour suppression (défaut: 90 jours)
     * @param bool $dryRun Mode simulation
     * @return array Statistiques
     */
    public function deleteOldArchivedConversations(int $daysOld = 90, bool $dryRun = false): array
    {
        $cutoffDate = now()->subDays($daysOld);

        Log::channel('whatsapp')->info('Starting old conversations deletion', [
            'days_old' => $daysOld,
            'cutoff_date' => $cutoffDate->toDateTimeString(),
            'dry_run' => $dryRun,
        ]);

        $oldConversations = WhatsAppConversation::where('is_active', false)
            ->where('last_interaction_at', '<', $cutoffDate)
            ->get();

        $stats = [
            'total_found' => $oldConversations->count(),
            'deleted_conversations' => 0,
            'deleted_messages' => 0,
            'errors' => 0,
        ];

        if ($oldConversations->isEmpty()) {
            Log::channel('whatsapp')->info('No old archived conversations found');
            return $stats;
        }

        foreach ($oldConversations as $conversation) {
            try {
                $messageCount = $conversation->messages()->count();

                if (!$dryRun) {
                    // Supprimer les messages en cascade (grâce à onDelete('cascade'))
                    $conversation->delete();

                    $stats['deleted_conversations']++;
                    $stats['deleted_messages'] += $messageCount;

                    Log::channel('whatsapp')->info('Old conversation deleted', [
                        'id' => $conversation->id,
                        'phone' => $conversation->phone_number,
                        'messages_deleted' => $messageCount,
                    ]);
                } else {
                    Log::channel('whatsapp')->info('Old conversation would be deleted (dry run)', [
                        'id' => $conversation->id,
                        'phone' => $conversation->phone_number,
                        'messages_count' => $messageCount,
                    ]);
                }

            } catch (\Exception $e) {
                $stats['errors']++;

                Log::channel('whatsapp')->error('Error deleting old conversation', [
                    'conversation_id' => $conversation->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        Log::info('Old conversations deletion completed', $stats);

        return $stats;
    }

    /**
     * Réactive une conversation archivée
     *
     * @param string $phoneNumber
     * @return WhatsAppConversation|null
     */
    public function reactivateConversation(string $phoneNumber): ?WhatsAppConversation
    {
        $conversation = WhatsAppConversation::where('phone_number', $phoneNumber)
            ->where('is_active', false)
            ->first();

        if (!$conversation) {
            return null;
        }

        $conversation->update([
            'is_active' => true,
            'state' => 'initial',
            'context' => [],
            'last_interaction_at' => now(),
        ]);

        Log::channel('whatsapp')->info('Conversation reactivated', [
            'conversation_id' => $conversation->id,
            'phone' => $phoneNumber,
        ]);

        return $conversation;
    }

    /**
     * Obtient des statistiques sur les conversations
     *
     * @return array
     */
    public function getConversationStats(): array
    {
        return [
            'total_conversations' => WhatsAppConversation::count(),
            'active_conversations' => WhatsAppConversation::where('is_active', true)->count(),
            'archived_conversations' => WhatsAppConversation::where('is_active', false)->count(),
            'total_messages' => DB::table('whatsapp_messages')->count(),
            'conversations_by_state' => WhatsAppConversation::where('is_active', true)
                ->select('state', DB::raw('count(*) as count'))
                ->groupBy('state')
                ->pluck('count', 'state')
                ->toArray(),
            'recent_activity' => [
                'last_hour' => WhatsAppConversation::where('last_interaction_at', '>=', now()->subHour())->count(),
                'last_24h' => WhatsAppConversation::where('last_interaction_at', '>=', now()->subDay())->count(),
                'last_week' => WhatsAppConversation::where('last_interaction_at', '>=', now()->subWeek())->count(),
            ],
        ];
    }
}
