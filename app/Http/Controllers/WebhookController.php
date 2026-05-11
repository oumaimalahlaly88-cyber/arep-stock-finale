<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Article;
use App\Models\Entree;
use App\Models\Sortie;

class WebhookController extends Controller
{
    // Webhook pour les entrées
    public function entreeWebhook(Request $request)
    {
        try {
            $data = $request->validate([
                'article_id' => 'required|exists:articles,id',
                'fournisseur_id' => 'required|exists:fournisseurs,id',
                'quantite' => 'required|integer|min:1',
                'prix_unitaire' => 'nullable|numeric',
                'bon_commande' => 'nullable|string',
                'motif' => 'nullable|string',
                'date_reception' => 'required|date',
                'api_key' => 'required|string'
            ]);
            
            if ($data['api_key'] !== env('WEBHOOK_API_KEY', 'arep_webhook_2025')) {
                return response()->json(['error' => 'Clé API invalide'], 401);
            }
            
            $article = Article::findOrFail($data['article_id']);
            $article->increment('quantite', $data['quantite']);
            
            $entree = Entree::create([
                'article_id' => $data['article_id'],
                'fournisseur_id' => $data['fournisseur_id'],
                'quantite' => $data['quantite'],
                'prix_unitaire' => $data['prix_unitaire'] ?? 0,
                'bon_commande' => $data['bon_commande'],
                'motif' => $data['motif'],
                'date_reception' => $data['date_reception'],
                'user_id' => 1,
            ]);
            
            $this->sendToSlack("📥 *Entrée*: {$article->nom} +{$data['quantite']}");
            $this->updatePowerBI();
            
            return response()->json(['success' => true, 'message' => 'Entrée enregistrée', 'data' => $entree]);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    // Webhook pour les sorties
    public function sortieWebhook(Request $request)
    {
        try {
            $data = $request->validate([
                'article_id' => 'required|exists:articles,id',
                'division_id' => 'required|exists:divisions,id',
                'quantite' => 'required|integer|min:1',
                'motif' => 'nullable|string',
                'date_sortie' => 'required|date',
                'reference' => 'nullable|string',
                'api_key' => 'required|string'
            ]);
            
            if ($data['api_key'] !== env('WEBHOOK_API_KEY', 'arep_webhook_2025')) {
                return response()->json(['error' => 'Clé API invalide'], 401);
            }
            
            $article = Article::findOrFail($data['article_id']);
            
            if ($article->quantite < $data['quantite']) {
                return response()->json(['error' => 'Stock insuffisant'], 400);
            }
            
            $article->decrement('quantite', $data['quantite']);
            
            $sortie = Sortie::create([
                'article_id' => $data['article_id'],
                'division_id' => $data['division_id'],
                'quantite' => $data['quantite'],
                'motif' => $data['motif'],
                'date_sortie' => $data['date_sortie'],
                'reference' => $data['reference'],
                'user_id' => 1,
            ]);
            
            $this->sendToSlack("📤 *Sortie*: {$article->nom} -{$data['quantite']}");
            $this->updatePowerBI();
            
            return response()->json(['success' => true, 'message' => 'Sortie enregistrée', 'data' => $sortie]);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    // Webhook pour les alertes
    public function alerteStockWebhook(Request $request)
    {
        $apiKey = $request->input('api_key');
        
        if ($apiKey !== env('WEBHOOK_API_KEY', 'arep_webhook_2025')) {
            return response()->json(['error' => 'Clé API invalide'], 401);
        }
        
        $alertes = Article::whereRaw('quantite <= stock_min')->with('categorie')->get()
            ->map(fn($a) => [
                'id' => $a->id,
                'nom' => $a->nom,
                'quantite' => $a->quantite,
                'stock_min' => $a->stock_min,
                'categorie' => $a->categorie->nom,
                'niveau' => $a->quantite == 0 ? 'ÉPUISÉ' : 'Stock faible'
            ]);
        
        return response()->json(['success' => true, 'total' => $alertes->count(), 'alertes' => $alertes]);
    }
    
    private function sendToSlack($message)
    {
        $webhookUrl = env('SLACK_WEBHOOK_URL');
        if ($webhookUrl) {
            Http::post($webhookUrl, ['text' => $message]);
        }
    }
    
    private function updatePowerBI()
    {
        try {
            $url = env('APP_URL', 'http://localhost:8000') . '/powerbi/export-all';
            Http::timeout(10)->get($url);
        } catch (\Exception $e) {
            Log::warning('Power BI update failed');
        }
    }
}