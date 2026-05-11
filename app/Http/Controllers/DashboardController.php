<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Categorie;
use App\Models\Entree;
use App\Models\Sortie;
use App\Models\Fournisseur;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques de base
        $totalArticles = Article::count();
        $totalStock = Article::sum('quantite');
        $stockFaible = Article::whereRaw('quantite <= stock_min')->count();
        $totalEntrees = Entree::count();
        $totalSorties = Sortie::count();
        $totalFournisseurs = Fournisseur::count();
        
        // Dernières entrées et sorties
        $recentEntrees = Entree::with('article')->latest()->take(5)->get();
        $recentSorties = Sortie::with('article')->latest()->take(5)->get();
        
        // Alertes stock
        $alertArticles = Article::with('categorie')
            ->whereRaw('quantite <= stock_min')
            ->orderBy('quantite', 'asc')
            ->get();
        
        // Catégories avec nombre d'articles
        $categories = Categorie::withCount('articles')->get();
        
        // ============================================
        // DONNÉES POUR LES GRAPHIQUES CHART.JS
        // DERNIÈRE SEMAINE (7 JOURS)
        // ============================================
        
        // Graphique 1: Entrées / Sorties des 7 derniers jours
        $chartLabels = [];
        $chartEntrees = [];
        $chartSorties = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $chartLabels[] = $date->format('d/m');
            
            $chartEntrees[] = Entree::whereDate('date_reception', $date->toDateString())->sum('quantite');
            $chartSorties[] = Sortie::whereDate('date_sortie', $date->toDateString())->sum('quantite');
        }
        
        // Graphique 2: Stock par catégorie (Camembert)
        $chartCategoriesLabels = [];
        $chartCategoriesValues = [];
        
        foreach ($categories as $cat) {
            $chartCategoriesLabels[] = $cat->nom;
            $chartCategoriesValues[] = $cat->articles->sum('quantite');
        }
        
        return view('dashboard', compact(
            'totalArticles', 
            'totalStock', 
            'stockFaible', 
            'totalEntrees', 
            'totalSorties', 
            'totalFournisseurs',
            'recentEntrees', 
            'recentSorties', 
            'alertArticles', 
            'categories',
            'chartLabels',
            'chartEntrees',
            'chartSorties',
            'chartCategoriesLabels',
            'chartCategoriesValues'
        ));
    }
}