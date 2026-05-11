<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Categorie;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class CategorieController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('admin'),
        ];
    }
    
    public function index()
    {
        $categories = Categorie::withCount('articles')->get();
        return view('categories.index', compact('categories'));
    }
    
    public function store(Request $request)
    {
        $request->validate(['nom' => 'required|string|max:150|unique:categories']);
        Categorie::create($request->all());
        return redirect()->route('categories.index')->with('success', 'Catégorie ajoutée');
    }
    
    public function update(Request $request, $id)
    {
        $categorie = Categorie::findOrFail($id);
        $request->validate(['nom' => 'required|string|max:150|unique:categories,nom,'.$id]);
        $categorie->update($request->all());
        return redirect()->route('categories.index')->with('success', 'Catégorie modifiée');
    }
    
    public function destroy($id)
    {
        $categorie = Categorie::findOrFail($id);
        $categorie->delete();
        return redirect()->route('categories.index')->with('success', 'Catégorie supprimée');
    }
}