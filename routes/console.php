<?php

use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Article;
use App\Models\Entree;
use App\Models\Sortie;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
*/

// ============================================
// SCHEDULING - TÂCHES PLANIFIÉES
// ============================================

// 1. Envoyer les alertes stock à Slack tous les jours à 09h00
Schedule::command('slack:alert')->dailyAt('09:00');

// 2. Envoyer les alertes stock à Slack tous les jours à 14h00
Schedule::command('slack:alert')->dailyAt('14:00');

// 3. Exporter les données pour Power BI toutes les heures
Schedule::call(function () {
    try {
        $url = env('APP_URL', 'http://localhost:8000') . '/powerbi/export-all';
        $response = Http::timeout(30)->get($url);
        
        if ($response->successful()) {
            Log::info('✅ Export Power BI réussi à ' . now());
        } else {
            Log::warning('⚠️ Export Power BI échoué: ' . $response->status());
        }
    } catch (\Exception $e) {
        Log::error('❌ Erreur export Power BI: ' . $e->getMessage());
    }
})->hourly();

// 4. Envoyer un rapport hebdomadaire (tous les lundis à 08h00)
Schedule::call(function () {
    $totalArticles = Article::count();
    $stockFaible = Article::whereRaw('quantite <= stock_min')->count();
    $rupture = Article::where('quantite', 0)->count();
    $totalStock = Article::sum('quantite');
    $entreesSemaine = Entree::whereDate('created_at', '>=', now()->subDays(7))->count();
    $sortiesSemaine = Sortie::whereDate('created_at', '>=', now()->subDays(7))->count();
    
    $message = "📊 *RAPPORT HEBDOMADAIRE - AREP Stock*\n";
    $message .= "> 📅 Période: " . now()->subDays(7)->format('d/m/Y') . " - " . now()->format('d/m/Y') . "\n";
    $message .= "> 📦 Articles: {$totalArticles}\n";
    $message .= "> 📊 Stock total: {$totalStock} unités\n";
    $message .= "> ⚠️ Stock faible: {$stockFaible}\n";
    $message .= "> ❌ Rupture: {$rupture}\n";
    $message .= "> 📥 Entrées: {$entreesSemaine}\n";
    $message .= "> 📤 Sorties: {$sortiesSemaine}";
    
    $webhookUrl = env('SLACK_WEBHOOK_URL');
    if ($webhookUrl) {
        Http::post($webhookUrl, ['text' => $message]);
    }
})->weekly()->mondays()->at('08:00');

// 5. Vérification urgente toutes les 30 minutes
Schedule::call(function () {
    $critical = Article::where('quantite', 0)->count();
    $lowStock = Article::whereRaw('quantite <= stock_min')->count();
    
    if ($critical > 3 || $lowStock > 10) {
        $webhookUrl = env('SLACK_WEBHOOK_URL');
        if ($webhookUrl) {
            $message = "🚨 *URGENCE AREP Stock* 🚨\n";
            $message .= "> ❌ Rupture totale: {$critical} article(s)\n";
            $message .= "> ⚠️ Stock faible: {$lowStock} article(s)\n";
            $message .= "> 🔴 Action requise immédiatement!";
            Http::post($webhookUrl, ['text' => $message]);
        }
    }
})->everyThirtyMinutes();

// 6. Nettoyer les logs tous les jours à minuit
Schedule::command('log:clear')->dailyAt('00:00');

// ============================================
// COMMANDES PERSONNALISÉES
// ============================================

// Commande: php artisan slack:alert
Artisan::command('slack:alert', function () {
    $lowStock = Article::whereRaw('quantite <= stock_min')->with('categorie')->get();
    
    if ($lowStock->isEmpty()) {
        $this->info('✅ Aucun stock faible détecté.');
        return 0;
    }
    
    $this->info('🔍 ' . $lowStock->count() . ' article(s) en stock faible détecté(s).');
    
    $fields = [];
    foreach ($lowStock as $article) {
        $status = $article->quantite == 0 ? 'ÉPUISÉ' : 'Stock: ' . $article->quantite;
        $fields[] = [
            'title' => $article->nom,
            'value' => "{$status} / Min: {$article->stock_min}",
            'short' => true,
        ];
        $this->line("   ⚠️ " . $article->nom . " - " . $status);
    }
    
    $webhookUrl = env('SLACK_WEBHOOK_URL');
    if ($webhookUrl) {
        $message = [
            'text' => "*⚠️ ALERTE STOCK AREP - " . $lowStock->count() . " article(s)* ⚠️",
            'attachments' => [
                [
                    'color' => '#f59e0b',
                    'fields' => $fields,
                    'footer' => 'AREP Stock - Dakhla Oued Ed-Dahab',
                    'ts' => time(),
                ],
            ],
        ];
        
        try {
            Http::post($webhookUrl, $message);
            $this->info('✅ Notification Slack envoyée.');
        } catch (\Exception $e) {
            $this->error('❌ Erreur: ' . $e->getMessage());
        }
    } else {
        $this->warn('⚠️ Slack webhook non configuré');
    }
    
    return 0;
})->purpose('Vérifier les stocks faibles et envoyer notification Slack');

// Commande: php artisan stock:report
Artisan::command('stock:report', function () {
    $this->info('==========================================');
    $this->info('     RAPPORT DE STOCK - AREP');
    $this->info('==========================================');
    $this->newLine();
    
    $totalArticles = Article::count();
    $totalStock = Article::sum('quantite');
    $stockFaible = Article::whereRaw('quantite <= stock_min')->count();
    $rupture = Article::where('quantite', 0)->count();
    
    $this->line("📦 Articles total: {$totalArticles}");
    $this->line("📊 Unités en stock: {$totalStock}");
    $this->line("⚠️ Stock faible: {$stockFaible}");
    $this->line("❌ Rupture de stock: {$rupture}");
    $this->newLine();
    
    $this->info('--- Détail des articles en stock faible ---');
    $lowStock = Article::with('categorie')->whereRaw('quantite <= stock_min')->get();
    
    if ($lowStock->isNotEmpty()) {
        $this->table(
            ['ID', 'Article', 'Catégorie', 'Quantité', 'Stock Min'],
            $lowStock->map(fn($a) => [$a->id, $a->nom, $a->categorie->nom, $a->quantite, $a->stock_min])
        );
    } else {
        $this->line('✅ Aucun article en stock faible');
    }
    
    $this->newLine();
    $this->info('📈 Statistiques du mois:');
    
    $entreesMois = Entree::whereMonth('date_reception', now()->month)->sum('quantite');
    $sortiesMois = Sortie::whereMonth('date_sortie', now()->month)->sum('quantite');
    
    $this->line("📥 Entrées: {$entreesMois} unités");
    $this->line("📤 Sorties: {$sortiesMois} unités");
    $this->line("📊 Solde: " . ($entreesMois - $sortiesMois) . " unités");
    
})->purpose('Afficher un rapport détaillé du stock');

// Commande: php artisan log:clear
Artisan::command('log:clear', function () {
    $logFile = storage_path('logs/laravel.log');
    if (file_exists($logFile)) {
        file_put_contents($logFile, '');
        $this->info('✅ Logs nettoyés.');
    } else {
        $this->info('ℹ️ Aucun fichier de log trouvé.');
    }
})->purpose('Nettoyer le fichier de logs');

// Commande: php artisan test:slack
Artisan::command('test:slack', function () {
    $webhookUrl = env('SLACK_WEBHOOK_URL');
    
    if (!$webhookUrl) {
        $this->error('❌ SLACK_WEBHOOK_URL non configuré');
        return 1;
    }
    
    $this->info('📨 Test d\'envoi à Slack...');
    
    try {
        $response = Http::post($webhookUrl, [
            'text' => "✅ *Test AREP Stock* : Connexion réussie!",
            'attachments' => [[
                'color' => '#10b981',
                'fields' => [
                    ['title' => 'Application', 'value' => 'AREP Stock', 'short' => true],
                    ['title' => 'Statut', 'value' => '✅ Connecté', 'short' => true],
                    ['title' => 'Date', 'value' => now()->format('d/m/Y H:i:s'), 'short' => false],
                ],
            ]]
        ]);
        
        if ($response->successful()) {
            $this->info('✅ Message envoyé avec succès à Slack!');
        } else {
            $this->error('❌ Erreur: ' . $response->status());
        }
    } catch (\Exception $e) {
        $this->error('❌ Erreur: ' . $e->getMessage());
    }
    
    return 0;
})->purpose('Tester la connexion à Slack');

// ============================================
// FIN DES TÂCHES PLANIFIÉES
// ============================================