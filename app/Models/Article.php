<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Services\SlackService;

class Article extends Model
{
    protected $fillable = ['nom', 'quantite', 'stock_min', 'unite', 'categorie_id'];
    
    protected $casts = [
        'quantite' => 'integer',
        'stock_min' => 'integer',
    ];
    
    /**
     * Relation avec la catégorie
     */
    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }
    
    /**
     * Relation avec les entrées
     */
    public function entrees(): HasMany
    {
        return $this->hasMany(Entree::class);
    }
    
    /**
     * Relation avec les sorties
     */
    public function sorties(): HasMany
    {
        return $this->hasMany(Sortie::class);
    }
    
    /**
     * Vérifie si le stock est faible (<= stock minimum)
     */
    public function hasStockFaible(): bool
    {
        return $this->quantite <= $this->stock_min;
    }
    
    /**
     * Retourne le niveau de stock (Épuisé, Faible, OK)
     */
    public function niveauStock(): string
    {
        if ($this->quantite == 0) {
            return 'Épuisé';
        }
        if ($this->quantite <= $this->stock_min) {
            return 'Faible';
        }
        return 'OK';
    }
    
    /**
     * Retourne la couleur du badge selon le niveau de stock
     */
    public function niveauStockColor(): string
    {
        if ($this->quantite == 0) {
            return 'danger';
        }
        if ($this->quantite <= $this->stock_min) {
            return 'warning';
        }
        return 'success';
    }
    
    /**
     * Hook: événements du modèle
     * Envoie une notification Slack quand le stock devient faible
     */
    protected static function booted()
    {
        // Après la création d'un article
        static::created(function ($article) {
            if ($article->hasStockFaible()) {
                $slackService = new SlackService();
                $slackService->sendStockAlert($article);
            }
        });
        
        // Après la mise à jour d'un article (quantité modifiée)
        static::updated(function ($article) {
            // Vérifier si la quantité a changé et si le stock est devenu faible
            if ($article->wasChanged('quantite') && $article->hasStockFaible()) {
                $slackService = new SlackService();
                $slackService->sendStockAlert($article);
            }
        });
        
        // Après la suppression d'un article
        static::deleted(function ($article) {
            // Optionnel: envoyer une notification pour informer qu'un article a été supprimé
            // $slackService = new SlackService();
            // $slackService->sendArticleDeletedAlert($article);
        });
    }
    
    /**
     * Scope: récupérer les articles en stock faible
     */
    public function scopeStockFaible($query)
    {
        return $query->whereRaw('quantite <= stock_min');
    }
    
    /**
     * Scope: récupérer les articles en rupture de stock
     */
    public function scopeRuptureStock($query)
    {
        return $query->where('quantite', 0);
    }
    
    /**
     * Scope: récupérer les articles avec stock suffisant
     */
    public function scopeStockSuffisant($query)
    {
        return $query->whereRaw('quantite > stock_min');
    }
    
    /**
     * Calcule le pourcentage de stock (par rapport à 10x le stock minimum)
     */
    public function pourcentageStock(): int
    {
        $max = max($this->stock_min * 10, 1);
        return min(100, round(($this->quantite / $max) * 100));
    }
}