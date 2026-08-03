<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class MetaApiTestCommand extends Command
{
    protected $signature   = 'meta:api-test';
    protected $description = 'Effectue les appels API obligatoires pour la soumission Meta';

    public function handle(): void
    {
        $token  = config('whatsapp.access_token');
        $wabaId = config('whatsapp.waba_id'); // à ajouter dans whatsapp.php
        $base   = 'https://graph.facebook.com/v20.0';

        $this->info('=== Appel 1 : GET /me ===');
        $r1 = Http::withToken($token)->get("{$base}/me");
        $this->line(json_encode($r1->json(), JSON_PRETTY_PRINT));
        $r1->successful()
            ? $this->info('✅ /me OK — App ID : ' . $r1->json('id'))
            : $this->error('❌ /me échoué');

        $this->newLine();

        $this->info('=== Appel 2 : GET /{waba-id} ===');
        $r2 = Http::withToken($token)->get("{$base}/{$wabaId}", [
            'fields' => 'id,name,currency,account_review_status,message_template_namespace',
        ]);
        $this->line(json_encode($r2->json(), JSON_PRETTY_PRINT));
        $r2->successful()
            ? $this->info('✅ WABA OK — Nom : ' . $r2->json('name'))
            : $this->error('❌ WABA échoué');
    }
}
