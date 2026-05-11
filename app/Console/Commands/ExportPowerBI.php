<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Article;
use App\Models\Entree;
use App\Models\Sortie;
use App\Models\Categorie;
use App\Models\Fournisseur;
use Illuminate\Support\Facades\Storage;

class ExportPowerBI extends Command
{
    protected $signature = 'powerbi:export';
    protected $description = 'Exporter les données pour Power BI en JSON';

    public function handle()
    {
        $this->info('📊 Export des données pour Power BI...');

        $data = [
            'export_date' => now()->format('Y-m-d H:i:s'),
            'statistiques' => [
                'total_articles' => Article::count(),
                'total_stock' => Article::sum('quantite'),
                'stock_faible' => Article::whereRaw('quantite <= stock_min')->count(),
                'rupture_stock' => Article::where('quantite', 0)->count(),
                'total_entrees' => Entree::count(),
                'total_sorties' => Sortie::count(),
            ],
            'articles' => Article::with('categorie')->get()->map(fn($a) => [
                'id' => $a->id,
                'nom' => $a->nom,
                'quantite' => $a->quantite,
                'stock_min' => $a->stock_min,
                'unite' => $a->unite,
                'categorie' => $a->categorie->nom ?? 'Sans catégorie',
                'niveau_stock' => $a->quantite == 0 ? 'Épuisé' : ($a->quantite <= $a->stock_min ? 'Faible' : 'OK')
            ]),
            'entrees' => Entree::with(['article', 'fournisseur'])->latest()->take(500)->get()->map(fn($e) => [
                'date' => $e->date_reception,
                'article' => $e->article->nom ?? 'Inconnu',
                'fournisseur' => $e->fournisseur->nom ?? 'Inconnu',
                'quantite' => $e->quantite,
                'prix_unitaire' => $e->prix_unitaire,
                'montant' => $e->quantite * $e->prix_unitaire,
                'bon_commande' => $e->bon_commande ?? '-'
            ]),
            'sorties' => Sortie::with(['article', 'division'])->latest()->take(500)->get()->map(fn($s) => [
                'date' => $s->date_sortie,
                'article' => $s->article->nom ?? 'Inconnu',
                'division' => $s->division->nom ?? 'Inconnu',
                'quantite' => $s->quantite,
                'motif' => $s->motif ?? '-',
                'reference' => $s->reference ?? '-'
            ]),
            'alertes_stock' => Article::whereRaw('quantite <= stock_min')->with('categorie')->get()->map(fn($a) => [
                'article' => $a->nom,
                'categorie' => $a->categorie->nom ?? '-',
                'quantite' => $a->quantite,
                'stock_min' => $a->stock_min,
                'urgence' => $a->quantite == 0 ? 'CRITIQUE' : 'ATTENTION'
            ])
        ];

        // حفظ الملف كـ JSON
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $path = storage_path('app/public/powerbi_export.json');
        
        file_put_contents($path, $json);
        
        $this->info('✅ Export réussi !');
        $this->info("📁 Fichier: {$path}");
        $this->info("🌐 URL publique: " . url('storage/powerbi_export.json'));
        
        return Command::SUCCESS;
    }
}