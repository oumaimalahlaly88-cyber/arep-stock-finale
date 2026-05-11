<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sortie extends Model
{
    protected $fillable = ['article_id', 'division_id', 'quantite', 'motif', 'date_sortie', 'reference', 'user_id'];
    
    protected $casts = [
        'date_sortie' => 'date',
    ];
    
    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
    
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}