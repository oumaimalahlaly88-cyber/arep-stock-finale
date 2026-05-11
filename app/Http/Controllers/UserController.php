<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('admin'),
        ];
    }

    // Afficher la liste des utilisateurs
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    // Créer un utilisateur (par Admin)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:4',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 'Utilisateur',
            'statut' => 'Actif', // Actif par défaut quand créé par Admin
        ]);

        return redirect()->route('users.index')->with('success', 'Utilisateur créé avec succès');
    }

    // Activer/Désactiver un utilisateur (Toggle)
    public function toggle($id)
    {
        $user = User::findOrFail($id);

        // Empêcher de modifier son propre compte
        if ($user->id == auth()->id()) {
            return redirect()->route('users.index')->with('error', 'Vous ne pouvez pas modifier votre propre statut');
        }

        // Inverser le statut
        $user->statut = $user->statut === 'Actif' ? 'Inactif' : 'Actif';
        $user->save();

        $message = $user->statut === 'Actif' ? 'Utilisateur activé avec succès' : 'Utilisateur désactivé avec succès';
        return redirect()->route('users.index')->with('success', $message);
    }

    // Supprimer un utilisateur
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Empêcher de supprimer son propre compte
        if ($user->id == auth()->id()) {
            return redirect()->route('users.index')->with('error', 'Vous ne pouvez pas supprimer votre propre compte');
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'Utilisateur supprimé avec succès');
    }
}