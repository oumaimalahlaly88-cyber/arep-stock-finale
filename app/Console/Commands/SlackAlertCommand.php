<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Article;

class SlackAlertCommand extends Command
{
    protected $signature = 'slack:alert';
    protected $description = 'Envoyer les alertes à Slack';

    public function handle()
    {
        $alertes = Article::whereRaw('quantite <= stock_min')->get();
        
        if ($alertes->isEmpty()) {
            $this->info('✅ Aucune alerte');
            return 0;
        }
        
        $message = "🚨 *ALERTE STOCK* 🚨\n";
        foreach ($alertes as $a) {
            $emoji = $a->quantite == 0 ? '❌' : '⚠️';
            $niveau = $a->quantite == 0 ? 'ÉPUISÉ' : 'Stock faible';
            $message .= "{$emoji} {$a->nom}: {$niveau} ({$a->quantite})\n";
        }
        
        Http::post(env('SLACK_WEBHOOK_URL'), ['text' => $message]);
        $this->info('✅ Alertes envoyées');
        return 0;
    }
}