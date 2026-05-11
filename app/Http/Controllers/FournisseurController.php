<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Fournisseur;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class FournisseurController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('admin'),
        ];
    }
    
    public function index()
    {
        $fournisseurs = Fournisseur::all();
        return view('fournisseurs.index', compact('fournisseurs'));
    }
    
    public function store(Request $request)
    {
        $request->validate(['nom' => 'required|string|max:200']);
        
        Fournisseur::create($request->all());
        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur ajouté');
    }
    
    public function update(Request $request, $id)
    {
        $fournisseur = Fournisseur::findOrFail($id);
        $request->validate(['nom' => 'required|string|max:200']);
        $fournisseur->update($request->all());
        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur modifié');
    }
    
    public function destroy($id)
    {
        $fournisseur = Fournisseur::findOrFail($id);
        $fournisseur->delete();
        return redirect()->route('fournisseurs.index')->with('success', 'Fournisseur supprimé');
    }
}