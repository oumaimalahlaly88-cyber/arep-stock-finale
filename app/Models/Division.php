<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Division extends Model
{
    protected $fillable = ['nom'];
    
    public function sorties(): HasMany
    {
        return $this->hasMany(Sortie::class);
    }
}