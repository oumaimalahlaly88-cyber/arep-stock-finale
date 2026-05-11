@extends('layouts.app')
@section('title', 'Paramètres')
@section('title-page', 'Paramètres du compte')
@section('content')

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
    <!-- Changer le mot de passe -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-key" style="color: #2563EB;"></i>
            <span class="card-title">Changer le mot de passe</span>
        </div>
        <div class="card-body">
            @if(session('password_success'))
                <div style="background: #d1fae5; padding: 12px; border-radius: 8px; margin-bottom: 20px; color: #065f46;">
                    {{ session('password_success') }}
                </div>
            @endif
            @if(session('password_error'))
                <div style="background: #fee2e2; padding: 12px; border-radius: 8px; margin-bottom: 20px; color: #991b1b;">
                    {{ session('password_error') }}
                </div>
            @endif
            
            <form method="POST" action="{{ route('settings.update-password') }}">
                @csrf
                @method('PUT')
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Mot de passe actuel</label>
                    <div style="display: flex; align-items: center; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc;">
                        <i class="fas fa-lock" style="padding: 12px; color: #94a3b8;"></i>
                        <input type="password" name="current_password" class="form-control" style="border: none; background: transparent; padding: 12px 12px 12px 0;" required placeholder="••••••••">
                    </div>
                    @error('current_password')
                        <span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Nouveau mot de passe</label>
                    <div style="display: flex; align-items: center; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc;">
                        <i class="fas fa-key" style="padding: 12px; color: #94a3b8;"></i>
                        <input type="password" name="new_password" class="form-control" style="border: none; background: transparent; padding: 12px 12px 12px 0;" required placeholder="••••••••">
                    </div>
                    @error('new_password')
                        <span style="color: #ef4444; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Confirmer le nouveau mot de passe</label>
                    <div style="display: flex; align-items: center; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc;">
                        <i class="fas fa-check-circle" style="padding: 12px; color: #94a3b8;"></i>
                        <input type="password" name="new_password_confirmation" class="form-control" style="border: none; background: transparent; padding: 12px 12px 12px 0;" required placeholder="••••••••">
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary" style="background: #2563EB; width: 100%; padding: 12px;">
                    <i class="fas fa-save"></i> Changer le mot de passe
                </button>
            </form>
        </div>
    </div>
    
    <!-- Informations du compte -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-user-circle" style="color: #2563EB;"></i>
            <span class="card-title">Informations du compte</span>
        </div>
        <div class="card-body">
            <div style="margin-bottom: 15px; padding: 10px; background: #f8fafc; border-radius: 10px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                    <span style="color: #64748b;">Nom complet</span>
                    <span style="font-weight: 600;">{{ Auth::user()->name }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                    <span style="color: #64748b;">Email</span>
                    <span style="font-weight: 600;">{{ Auth::user()->email }}</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #64748b;">Rôle</span>
                    <span style="font-weight: 600;">
                        @if(Auth::user()->role == 'Admin')
                            <span style="background: #fef3c7; color: #d97706; padding: 3px 10px; border-radius: 20px;">Administrateur</span>
                        @else
                            <span style="background: #dbeafe; color: #2563eb; padding: 3px 10px; border-radius: 20px;">Utilisateur</span>
                        @endif
                    </span>
                </div>
            </div>
            
            <div style="padding: 10px; background: #f0fdf4; border-radius: 10px; border-left: 4px solid #10b981;">
                <div style="font-size: 12px; color: #065f46;">
                    <i class="fas fa-info-circle"></i> Dernière connexion : 
                    {{ Auth::user()->updated_at ? Auth::user()->updated_at->format('d/m/Y H:i') : 'Première connexion' }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Guide des mots de passe -->
<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <i class="fas fa-shield-alt" style="color: #2563EB;"></i>
        <span class="card-title">Conseils de sécurité</span>
    </div>
    <div class="card-body">
        <ul style="margin: 0; padding-left: 20px; color: #475569;">
            <li>Utilisez au moins 8 caractères</li>
            <li>Mélangez lettres majuscules, minuscules et chiffres</li>
            <li>Évitez les mots de passe trop simples (123456, password, etc.)</li>
            <li>Ne partagez jamais votre mot de passe avec d'autres personnes</li>
        </ul>
    </div>
</div>

@endsection