<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Article;

class SendSlackAlert extends Command
{
    protected $signature = 'slack:alert';
    protected $description = 'Envoyer les alertes stock à Slack';
    
    public function handle()
    {
        $alertes = Article::whereRaw('quantite <= stock_min')->get();
        
        if ($alertes->isEmpty()) {
            $this->info('Aucune alerte à envoyer');
            return 0;
        }
        
        $message = "🚨 *ALERTE STOCK AREP* 🚨\n\n";
        
        foreach ($alertes as $alerte) {
            $emoji = $alerte->quantite == 0 ? '❌' : '⚠️';
            $niveau = $alerte->quantite == 0 ? 'ÉPUISÉ' : 'Stock faible';
            $message .= "{$emoji} *{$alerte->nom}* : {$niveau} ({$alerte->quantite} unités)\n";
        }
        
        $webhookUrl = env('SLACK_WEBHOOK_URL');
        
        if ($webhookUrl) {
            Http::post($webhookUrl, ['text' => $message]);
            $this->info('Alertes envoyées à Slack');
        }
        
        return 0;
    }
}