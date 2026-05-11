<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sortie;
use App\Models\Article;
use App\Models\Division;
use App\Models\Categorie;
use Illuminate\Support\Facades\Auth;

class SortieController extends Controller
{
    /**
     * Afficher la liste des sorties avec filtres
     */
    public function index(Request $request)
    {
        $query = Sortie::with(['article.categorie', 'division']);
        
        // Filtre par date début
        if ($request->filled('date_debut')) {
            $query->whereDate('date_sortie', '>=', $request->date_debut);
        }
        
        // Filtre par date fin
        if ($request->filled('date_fin')) {
            $query->whereDate('date_sortie', '<=', $request->date_fin);
        }
        
        // Filtre par catégorie
        if ($request->filled('categorie_id')) {
            $query->whereHas('article', function($q) use ($request) {
                $q->where('categorie_id', $request->categorie_id);
            });
        }
        
        // Filtre par article
        if ($request->filled('article_id')) {
            $query->where('article_id', $request->article_id);
        }
        
        // Filtre par division
        if ($request->filled('division_id')) {
            $query->where('division_id', $request->division_id);
        }
        
        // Filtre par référence (recherche partielle)
        if ($request->filled('reference')) {
            $query->where('reference', 'like', '%' . $request->reference . '%');
        }
        
        $sorties = $query->latest('date_sortie')->get();
        $articles = Article::all();
        $divisions = Division::all();
        $categories = Categorie::all();
        
        return view('sorties.index', compact('sorties', 'articles', 'divisions', 'categories'));
    }
    
    /**
     * Récupérer les données d'une sortie pour modification (AJAX)
     */
    public function editData($id)
    {
        $sortie = Sortie::findOrFail($id);
        return response()->json($sortie);
    }
    
    /**
     * Enregistrer une nouvelle sortie
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'article_id' => 'required|exists:articles,id',
            'division_id' => 'required|exists:divisions,id',
            'quantite' => 'required|integer|min:1',
            'date_sortie' => 'required|date',
        ]);
        
        // Récupérer l'article
        $article = Article::findOrFail($request->article_id);
        
        // Vérifier le stock
        if ($article->quantite < $request->quantite) {
            return redirect()->back()->with('error', 'Stock insuffisant. Stock actuel: ' . $article->quantite)->withInput();
        }
        
        // Diminuer le stock
        $article->decrement('quantite', $request->quantite);
        
        // Créer la sortie
        Sortie::create([
            'article_id' => $request->article_id,
            'division_id' => $request->division_id,
            'quantite' => $request->quantite,
            'motif' => $request->motif,
            'date_sortie' => $request->date_sortie,
            'reference' => $request->reference,
            'user_id' => Auth::id(),
        ]);
        
        return redirect()->route('sorties.index')->with('success', 'Sortie ajoutée avec succès. Stock mis à jour.');
    }
    
    /**
     * Mettre à jour une sortie
     */
    public function update(Request $request, $id)
    {
        $sortie = Sortie::findOrFail($id);
        
        // Validation
        $request->validate([
            'article_id' => 'required|exists:articles,id',
            'division_id' => 'required|exists:divisions,id',
            'quantite' => 'required|integer|min:1',
            'date_sortie' => 'required|date',
        ]);
        
        $oldArticle = Article::findOrFail($sortie->article_id);
        $newArticle = Article::findOrFail($request->article_id);
        
        // Vérifier le stock pour le nouvel article si différent
        if ($sortie->article_id != $request->article_id) {
            if ($newArticle->quantite < $request->quantite) {
                return redirect()->back()->with('error', 'Stock insuffisant pour le nouvel article. Stock actuel: ' . $newArticle->quantite)->withInput();
            }
            // Restaurer l'ancien stock
            $oldArticle->increment('quantite', $sortie->quantite);
            // Déduire du nouveau stock
            $newArticle->decrement('quantite', $request->quantite);
        } else {
            // Même article, ajuster la différence
            $diff = $request->quantite - $sortie->quantite;
            if ($diff > 0) {
                // Si on ajoute de la quantité, vérifier le stock
                if ($newArticle->quantite < $diff) {
                    return redirect()->back()->with('error', 'Stock insuffisant. Stock actuel: ' . $newArticle->quantite)->withInput();
                }
                $newArticle->decrement('quantite', $diff);
            } elseif ($diff < 0) {
                // Si on réduit la quantité, restituer au stock
                $newArticle->increment('quantite', abs($diff));
            }
        }
        
        // Mettre à jour la sortie
        $sortie->update([
            'article_id' => $request->article_id,
            'division_id' => $request->division_id,
            'quantite' => $request->quantite,
            'motif' => $request->motif,
            'date_sortie' => $request->date_sortie,
            'reference' => $request->reference,
        ]);
        
        return redirect()->route('sorties.index')->with('success', 'Sortie modifiée avec succès. Stock mis à jour.');
    }
    
    /**
     * Supprimer une sortie
     */
    public function destroy($id)
    {
        $sortie = Sortie::findOrFail($id);
        $article = Article::findOrFail($sortie->article_id);
        
        // Restituer le stock
        $article->increment('quantite', $sortie->quantite);
        
        $sortie->delete();
        
        return redirect()->route('sorties.index')->with('success', 'Sortie supprimée avec succès. Stock rétabli.');
    }
}