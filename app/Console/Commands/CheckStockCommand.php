<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\Article;
use App\Services\SlackService;

class CheckStockCommand extends Command
{
    protected $signature = 'stock:check';
    protected $description = 'Vérifie les stocks faibles et envoie notification Slack';
    
    public function handle()
    {
        $lowStock = Article::whereRaw('quantite <= stock_min')->get();
        
        if ($lowStock->isNotEmpty()) {
            $slackService = new SlackService();
            $slackService->sendBulkStockAlert($lowStock);
            $this->info('Notification Slack envoyée pour ' . $lowStock->count() . ' articles.');
        } else {
            $this->info('Aucun stock faible détecté.');
        }
        
        return 0;
    }
}