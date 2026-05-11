<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Entree extends Model
{
    protected $fillable = ['article_id', 'fournisseur_id', 'quantite', 'prix_unitaire', 'bon_commande', 'numero_marche', 'motif', 'date_reception', 'user_id'];
    
    protected $casts = [
        'date_reception' => 'date',
        'prix_unitaire' => 'decimal:2',
    ];
    
    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
    
    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class);
    }
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}