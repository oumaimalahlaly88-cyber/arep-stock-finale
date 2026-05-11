<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Article;
use App\Models\Entree;
use App\Models\Sortie;

class StockResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'stats' => [
                'total_articles' => Article::count(),
                'total_stock' => Article::sum('quantite'),
                'stock_faible' => Article::whereRaw('quantite <= stock_min')->count(),
                'rupture' => Article::where('quantite', 0)->count(),
                'last_update' => now()->format('Y-m-d H:i:s')
            ],
            'articles' => Article::with('categorie')->get()->map(fn($a) => [
                'id' => $a->id,
                'nom' => $a->nom,
                'quantite' => $a->quantite,
                'stock_min' => $a->stock_min,
                'categorie' => $a->categorie->nom ?? '-'
            ]),
            'entrees' => Entree::with(['article', 'fournisseur'])->latest()->take(100)->get(),
            'sorties' => Sortie::with(['article', 'division'])->latest()->take(100)->get(),
        ];
    }
}