<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    /**
     * Afficher la page des paramètres
     */
    public function index()
    {
        return view('settings.index');
    }
    
    /**
     * Mettre à jour le mot de passe
     */
    public function updatePassword(Request $request)
    {
        // Validation
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:4|confirmed',
        ]);
        
        $user = Auth::user();
        
        // Vérifier l'ancien mot de passe
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->with('password_error', 'Le mot de passe actuel est incorrect.');
        }
        
        // Vérifier si le nouveau mot de passe est différent de l'ancien
        if (Hash::check($request->new_password, $user->password)) {
            return redirect()->back()->with('password_error', 'Le nouveau mot de passe doit être différent de l\'ancien.');
        }
        
        // Mettre à jour le mot de passe
        $user->password = Hash::make($request->new_password);
        $user->save();
        
        return redirect()->back()->with('password_success', 'Votre mot de passe a été modifié avec succès.');
    }
}