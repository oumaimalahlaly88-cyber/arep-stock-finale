<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Division;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class DivisionController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('admin'),
        ];
    }
    
    public function index()
    {
        $divisions = Division::all();
        return view('divisions.index', compact('divisions'));
    }
    
    public function store(Request $request)
    {
        $request->validate(['nom' => 'required|string|max:150|unique:divisions']);
        Division::create($request->all());
        return redirect()->route('divisions.index')->with('success', 'Division ajoutée');
    }
    
    public function update(Request $request, $id)
    {
        $division = Division::findOrFail($id);
        $request->validate(['nom' => 'required|string|max:150|unique:divisions,nom,'.$id]);
        $division->update($request->all());
        return redirect()->route('divisions.index')->with('success', 'Division modifiée');
    }
    
    public function destroy($id)
    {
        $division = Division::findOrFail($id);
        $division->delete();
        return redirect()->route('divisions.index')->with('success', 'Division supprimée');
    }
}