<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\Article;

class SlackNotificationService
{
    protected $webhookUrl;
    
    public function __construct()
    {
        $this->webhookUrl = env('SLACK_WEBHOOK_URL');
    }
    
    /**
     * إرسال إشعار عند وصول مخزون منخفض
     */
    public function sendLowStockAlert(Article $article)
    {
        if (!$this->webhookUrl) {
            return false;
        }
        
        $level = $article->quantite == 0 ? 'URGENT - ÉPUISÉ' : 'ATTENTION - Stock faible';
        $color = $article->quantite == 0 ? '#ef4444' : '#f59e0b';
        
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
        
        return $this->send($message);
    }
    
    /**
     * إرسال تقرير يومي
     */
    public function sendDailyReport($stats)
    {
        if (!$this->webhookUrl) {
            return false;
        }
        
        $message = [
            'text' => "*📊 RAPPORT QUOTIDIEN - AREP Stock* 📊\n> Date: " . now()->format('d/m/Y'),
            'attachments' => [
                [
                    'color' => '#006633',
                    'fields' => [
                        ['title' => 'Articles en stock', 'value' => $stats['total_articles'], 'short' => true],
                        ['title' => 'Entrées aujourd\'hui', 'value' => $stats['entrees_jour'], 'short' => true],
                        ['title' => 'Sorties aujourd\'hui', 'value' => $stats['sorties_jour'], 'short' => true],
                        ['title' => 'Stock faible', 'value' => $stats['stock_faible'], 'short' => true],
                        ['title' => 'Alertes critiques', 'value' => $stats['alertes_critiques'], 'short' => true],
                    ],
                    'footer' => 'AREP Stock - Système de gestion',
                ],
            ],
        ];
        
        return $this->send($message);
    }
    
    /**
     * إرسال إشعار عند إضافة منتج جديد
     */
    public function sendNewProductAlert(Article $article)
    {
        if (!$this->webhookUrl) {
            return false;
        }
        
        $message = [
            'text' => "*🆕 Nouveau produit ajouté*",
            'attachments' => [
                [
                    'color' => '#10b981',
                    'fields' => [
                        ['title' => 'Article', 'value' => $article->nom, 'short' => true],
                        ['title' => 'Catégorie', 'value' => $article->categorie->nom, 'short' => true],
                        ['title' => 'Quantité initiale', 'value' => $article->quantite, 'short' => true],
                        ['title' => 'Stock minimum', 'value' => $article->stock_min, 'short' => true],
                    ],
                    'footer' => 'AREP Stock - Ajout effectué par ' . auth()->user()->name,
                ],
            ],
        ];
        
        return $this->send($message);
    }
    
    /**
     * إرسال رسالة مخصصة
     */
    private function send($message)
    {
        try {
            $response = Http::post($this->webhookUrl, $message);
            return $response->successful();
        } catch (\Exception $e) {
            \Log::error('Slack notification failed: ' . $e->getMessage());
            return false;
        }
    }
}