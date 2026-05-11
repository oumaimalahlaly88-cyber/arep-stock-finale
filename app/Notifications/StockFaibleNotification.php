<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\Article;

class StockFaibleNotification extends Notification
{
    use Queueable;
    
    protected $article;
    
    public function __construct(Article $article)
    {
        $this->article = $article;
    }
    
    public function via($notifiable)
    {
        return ['slack'];
    }
    
    public function toSlack($notifiable)
    {
        $level = $this->article->quantite == 0 ? 'URGENT' : 'ATTENTION';
        $color = $this->article->quantite == 0 ? '#ef4444' : '#f59e0b';
        
        return (new \Illuminate\Notifications\Messages\SlackMessage)
            ->error()
            ->content("⚠️ *ALERTE STOCK AREP* ⚠️")
            ->attachment(function ($attachment) use ($color) {
                $attachment->title($this->article->nom, url('/articles'))
                    ->fields([
                        'Niveau' => $this->article->quantite == 0 ? 'ÉPUISÉ' : 'Stock faible',
                        'Quantité restante' => $this->article->quantite . ' ' . $this->article->unite,
                        'Stock minimum' => $this->article->stock_min,
                        'Catégorie' => $this->article->categorie->nom,
                    ])
                    ->color($color);
            });
    }
}