<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Categorie;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with('categorie')->get();
        $categories = Categorie::all();
        return view('articles.index', compact('articles', 'categories'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:200',
            'categorie_id' => 'required|exists:categories,id',
        ]);
        
        Article::create([
            'nom' => $request->nom,
            'categorie_id' => $request->categorie_id,
            'quantite' => $request->quantite ?? 0,
            'stock_min' => $request->stock_min ?? 5,
            'unite' => $request->unite ?? 'Pièce',
        ]);
        
        return redirect()->route('articles.index')->with('success', 'Article ajouté avec succès');
    }
    
    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);
        
        $request->validate([
            'nom' => 'required|string|max:200',
            'categorie_id' => 'required|exists:categories,id',
        ]);
        
        $article->update([
            'nom' => $request->nom,
            'categorie_id' => $request->categorie_id,
            'quantite' => $request->quantite ?? 0,
            'stock_min' => $request->stock_min ?? 5,
            'unite' => $request->unite ?? 'Pièce',
        ]);
        
        return redirect()->route('articles.index')->with('success', 'Article modifié avec succès');
    }
    
    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        $article->delete();
        
        return redirect()->route('articles.index')->with('success', 'Article supprimé avec succès');
    }
}