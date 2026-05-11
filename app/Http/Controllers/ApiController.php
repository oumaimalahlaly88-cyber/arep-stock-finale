<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Article;
use App\Models\Entree;
use App\Models\Sortie;

class ApiController extends Controller
{
    // ===================== POWER BI EXPORT =====================
    public function getDataForPowerBI()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'stats' => $this->getStats(),
                'articles' => $this->getArticles(),
                'entrees' => $this->getEntrees(),
                'sorties' => $this->getSorties(),
                'alerts' => $this->getAlerts()
            ],
            'exported_at' => now()->format('Y-m-d H:i:s')
        ]);
    }
    
    // ===================== WEBHOOK =====================
    public function webhook(Request $request)
    {
        // Vérification de la clé API
        if ($request->input('api_key') !== env('WEBHOOK_API_KEY', 'arep_webhook_2025')) {
            return response()->json(['error' => 'Clé API invalide'], 401);
        }
        
        $type = $request->input('type'); // 'entree' ou 'sortie'
        $article_id = $request->input('article_id');
        $quantite = $request->input('quantite');
        
        $article = Article::find($article_id);
        if (!$article) {
            return response()->json(['error' => 'Article non trouvé'], 404);
        }
        
        if ($type === 'entree') {
            $article->increment('quantite', $quantite);
            Entree::create([
                'article_id' => $article_id,
                'fournisseur_id' => $request->input('fournisseur_id', 1),
                'quantite' => $quantite,
                'prix_unitaire' => $request->input('prix_unitaire', 0),
                'bon_commande' => $request->input('bon_commande'),
                'motif' => $request->input('motif'),
                'date_reception' => $request->input('date_reception', date('Y-m-d')),
                'user_id' => 1,
            ]);
            $message = "📥 *ENTRÉE*: {$article->nom} +{$quantite} unités";
        } 
        elseif ($type === 'sortie') {
            if ($article->quantite < $quantite) {
                return response()->json(['error' => 'Stock insuffisant'], 400);
            }
            $article->decrement('quantite', $quantite);
            Sortie::create([
                'article_id' => $article_id,
                'division_id' => $request->input('division_id', 1),
                'quantite' => $quantite,
                'motif' => $request->input('motif'),
                'date_sortie' => $request->input('date_sortie', date('Y-m-d')),
                'reference' => $request->input('reference'),
                'user_id' => 1,
            ]);
            $message = "📤 *SORTIE*: {$article->nom} -{$quantite} unités";
        }
        else {
            return response()->json(['error' => 'Type invalide. Utilisez "entree" ou "sortie"'], 400);
        }
        
        // Envoyer à Slack
        $this->sendToSlack($message);
        
        return response()->json([
            'success' => true,
            'message' => $message,
            'article' => $article->nom,
            'nouveau_stock' => $article->quantite
        ]);
    }
    
    // ===================== SLACK NOTIFICATION =====================
    public function sendAlertToSlack(Request $request)
    {
        if ($request->input('api_key') !== env('WEBHOOK_API_KEY', 'arep_webhook_2025')) {
            return response()->json(['error' => 'Clé API invalide'], 401);
        }
        
        $alertes = Article::whereRaw('quantite <= stock_min')->get();
        
        if ($alertes->isEmpty()) {
            return response()->json(['message' => 'Aucune alerte', 'success' => true]);
        }
        
        $message = "🚨 *ALERTE STOCK AREP* 🚨\n\n";
        foreach ($alertes as $a) {
            $emoji = $a->quantite == 0 ? '❌' : '⚠️';
            $niveau = $a->quantite == 0 ? 'ÉPUISÉ' : 'Stock faible';
            $message .= "{$emoji} *{$a->nom}* : {$niveau} ({$a->quantite} restants)\n";
        }
        
        $this->sendToSlack($message);
        
        return response()->json([
            'success' => true,
            'message' => 'Alertes envoyées à Slack',
            'total_alertes' => $alertes->count()
        ]);
    }
    
    // ===================== DONNÉES POUR POWER BI =====================
    private function getStats()
    {
        return [
            'total_articles' => Article::count(),
            'total_stock' => Article::sum('quantite'),
            'stock_faible' => Article::whereRaw('quantite <= stock_min')->count(),
            'rupture' => Article::where('quantite', 0)->count(),
            'total_entrees' => Entree::count(),
            'total_sorties' => Sortie::count(),
        ];
    }
    
    private function getArticles()
    {
        return Article::with('categorie')->get()->map(fn($a) => [
            'id' => $a->id,
            'nom' => $a->nom,
            'quantite' => $a->quantite,
            'stock_min' => $a->stock_min,
            'categorie' => $a->categorie->nom ?? '-'
        ]);
    }
    
    private function getEntrees()
    {
        return Entree::with(['article', 'fournisseur'])->latest()->take(200)->get()->map(fn($e) => [
            'date' => $e->date_reception,
            'article' => $e->article->nom,
            'fournisseur' => $e->fournisseur->nom,
            'quantite' => $e->quantite,
            'bon_commande' => $e->bon_commande ?? '-'
        ]);
    }
    
    private function getSorties()
    {
        return Sortie::with(['article', 'division'])->latest()->take(200)->get()->map(fn($s) => [
            'date' => $s->date_sortie,
            'article' => $s->article->nom,
            'division' => $s->division->nom,
            'quantite' => $s->quantite,
            'reference' => $s->reference ?? '-'
        ]);
    }
    
    private function getAlerts()
    {
        return Article::whereRaw('quantite <= stock_min')->get()->map(fn($a) => [
            'article' => $a->nom,
            'quantite' => $a->quantite,
            'stock_min' => $a->stock_min,
            'urgence' => $a->quantite == 0 ? 'CRITIQUE' : 'ATTENTION'
        ]);
    }
    
    private function sendToSlack($message)
    {
        $webhookUrl = env('SLACK_WEBHOOK_URL');
        if ($webhookUrl && $webhookUrl !== 'https://hooks.slack.com/services/T00000000/B00000000/XXXXXXXXXXXXXXXXXXXXXXXX') {
            Http::post($webhookUrl, [
                'text' => $message,
                'username' => 'AREP Stock Bot',
                'icon_emoji' => ':package:'
            ]);
        }
    }
}