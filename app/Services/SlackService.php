<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;
use App\Models\Article;

class SlackService
{
    protected $webhookUrl;
    
    public function __construct()
    {
        $this->webhookUrl = env('SLACK_WEBHOOK_URL');
    }
    
    public function sendStockAlert(Article $article)
    {
        if (!$this->webhookUrl) {
            return false;
        }
        
        $level = $article->quantite == 0 ? 'URGENT - ÉPUISÉ' : 'ATTENTION - Stock faible';
        $color = $article->quantite == 0 ? 'danger' : 'warning';
        
        $message = [
            'text' => "*⚠️ ALERTE STOCK AREP* ⚠️\n> *Article:* {$article->nom}\n> *{$level}*",
            'attachments' => [
                [
                    'color' => $color,
                    'fields' => [
                        ['title' => 'Article', 'value' => $article->nom, 'short' => true],
                        ['title' => 'Quantité', 'value' => $article->quantite . ' ' . $article->unite, 'short' => true],
                        ['title' => 'Stock minimum', 'value' => $article->stock_min, 'short' => true],
                        ['title' => 'Catégorie', 'value' => $article->categorie->nom, 'short' => true],
                    ],
                    'footer' => 'AREP Stock - Dakhla Oued Ed-Dahab',
                    'ts' => time(),
                ],
            ],
        ];
        
        try {
            Http::post($this->webhookUrl, $message);
            return true;
        } catch (\Exception $e) {
            \Log::error('Slack notification failed: ' . $e->getMessage());
            return false;
        }
    }
    
    public function sendBulkStockAlert($articles)
    {
        if (!$this->webhookUrl || $articles->isEmpty()) {
            return false;
        }
        
        $fields = [];
        foreach ($articles as $article) {
            $fields[] = [
                'title' => $article->nom,
                'value' => "Quantité: {$article->quantite} / Stock min: {$article->stock_min}",
                'short' => true,
            ];
        }
        
        $message = [
            'text' => "*⚠️ ALERTE STOCK AREP - " . $articles->count() . " article(s) en stock faible* ⚠️",
            'attachments' => [
                [
                    'color' => 'warning',
                    'fields' => $fields,
                    'footer' => 'AREP Stock - Dakhla Oued Ed-Dahab',
                ],
            ],
        ];
        
        try {
            Http::post($this->webhookUrl, $message);
            return true;
        } catch (\Exception $e) {
            \Log::error('Slack notification failed: ' . $e->getMessage());
            return false;
        }
    }
}