<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fournisseur extends Model
{
    protected $fillable = ['nom', 'telephone', 'adresse', 'email'];
    
    public function entrees(): HasMany
    {
        return $this->hasMany(Entree::class);
    }
}