<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Entree;
use App\Models\Sortie;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    // Export PDF - Catalogue des articles
    public function exportArticlesPDF()
    {
        $articles = Article::with('categorie')->get();
        $date = now()->format('d/m/Y H:i');
        
        $pdf = Pdf::loadView('exports.articles', compact('articles', 'date'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('catalogue_articles_' . now()->format('Y-m-d') . '.pdf');
    }
    
    // Export PDF - Entrées
    public function exportEntreesPDF(Request $request)
    {
        $entrees = Entree::with(['article', 'fournisseur'])
            ->when($request->date_debut, fn($q) => $q->whereDate('date_reception', '>=', $request->date_debut))
            ->when($request->date_fin, fn($q) => $q->whereDate('date_reception', '<=', $request->date_fin))
            ->latest()
            ->get();
        
        $date = now()->format('d/m/Y H:i');
        $titre = 'Liste des entrées';
        
        $pdf = Pdf::loadView('exports.entrees', compact('entrees', 'date', 'titre'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('entrees_' . now()->format('Y-m-d') . '.pdf');
    }
    
    // Export PDF - Sorties
    public function exportSortiesPDF(Request $request)
    {
        $sorties = Sortie::with(['article', 'division'])
            ->when($request->date_debut, fn($q) => $q->whereDate('date_sortie', '>=', $request->date_debut))
            ->when($request->date_fin, fn($q) => $q->whereDate('date_sortie', '<=', $request->date_fin))
            ->latest()
            ->get();
        
        $date = now()->format('d/m/Y H:i');
        $titre = 'Liste des sorties';
        
        $pdf = Pdf::loadView('exports.sorties', compact('sorties', 'date', 'titre'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('sorties_' . now()->format('Y-m-d') . '.pdf');
    }
}
