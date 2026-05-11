<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Entree;
use App\Models\Article;
use App\Models\Fournisseur;
use App\Models\Categorie;
use Illuminate\Support\Facades\Auth;

class EntreeController extends Controller
{
    /**
     * Afficher la liste des entrées avec filtres
     */
    public function index(Request $request)
    {
        $query = Entree::with(['article.categorie', 'fournisseur']);
        
        // Filtre par date début
        if ($request->filled('date_debut')) {
            $query->whereDate('date_reception', '>=', $request->date_debut);
        }
        
        // Filtre par date fin
        if ($request->filled('date_fin')) {
            $query->whereDate('date_reception', '<=', $request->date_fin);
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
        
        // Filtre par fournisseur
        if ($request->filled('fournisseur_id')) {
            $query->where('fournisseur_id', $request->fournisseur_id);
        }
        
        // Filtre par bon commande (recherche partielle)
        if ($request->filled('bon_commande')) {
            $query->where('bon_commande', 'like', '%' . $request->bon_commande . '%');
        }
        
        $entrees = $query->latest('date_reception')->get();
        $articles = Article::all();
        $fournisseurs = Fournisseur::all();
        $categories = Categorie::all();
        
        return view('entrees.index', compact('entrees', 'articles', 'fournisseurs', 'categories'));
    }
    
    /**
     * Récupérer les données d'une entrée pour modification (AJAX)
     */
    public function editData($id)
    {
        $entree = Entree::findOrFail($id);
        return response()->json($entree);
    }
    
    /**
     * Enregistrer une nouvelle entrée
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'article_id' => 'required|exists:articles,id',
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'quantite' => 'required|integer|min:1',
            'date_reception' => 'required|date',
        ]);
        
        // Récupérer l'article
        $article = Article::findOrFail($request->article_id);
        
        // Augmenter le stock
        $article->increment('quantite', $request->quantite);
        
        // Créer l'entrée
        Entree::create([
            'article_id' => $request->article_id,
            'fournisseur_id' => $request->fournisseur_id,
            'quantite' => $request->quantite,
            'prix_unitaire' => $request->prix_unitaire ?? 0,
            'bon_commande' => $request->bon_commande,
            'motif' => $request->motif,
            'date_reception' => $request->date_reception,
            'user_id' => Auth::id(),
        ]);
        
        return redirect()->route('entrees.index')->with('success', 'Entrée ajoutée avec succès. Stock mis à jour.');
    }
    
    /**
     * Mettre à jour une entrée
     */
    public function update(Request $request, $id)
    {
        $entree = Entree::findOrFail($id);
        
        // Validation
        $request->validate([
            'article_id' => 'required|exists:articles,id',
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'quantite' => 'required|integer|min:1',
            'date_reception' => 'required|date',
        ]);
        
        $oldArticle = Article::findOrFail($entree->article_id);
        $newArticle = Article::findOrFail($request->article_id);
        
        // Ajuster les stocks
        if ($entree->article_id != $request->article_id) {
            // Si l'article change
            $oldArticle->decrement('quantite', $entree->quantite);
            $newArticle->increment('quantite', $request->quantite);
        } else {
            // Si le même article, ajuster la différence
            $diff = $request->quantite - $entree->quantite;
            if ($diff != 0) {
                $newArticle->increment('quantite', $diff);
            }
        }
        
        // Mettre à jour l'entrée
        $entree->update([
            'article_id' => $request->article_id,
            'fournisseur_id' => $request->fournisseur_id,
            'quantite' => $request->quantite,
            'prix_unitaire' => $request->prix_unitaire ?? 0,
            'bon_commande' => $request->bon_commande,
            'motif' => $request->motif,
            'date_reception' => $request->date_reception,
        ]);
        
        return redirect()->route('entrees.index')->with('success', 'Entrée modifiée avec succès. Stock mis à jour.');
    }
    
    /**
     * Supprimer une entrée
     */
    public function destroy($id)
    {
        $entree = Entree::findOrFail($id);
        $article = Article::findOrFail($entree->article_id);
        
        // Diminuer le stock
        $article->decrement('quantite', $entree->quantite);
        
        $entree->delete();
        
        return redirect()->route('entrees.index')->with('success', 'Entrée supprimée avec succès. Stock mis à jour.');
    }
}