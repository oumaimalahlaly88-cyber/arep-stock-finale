@extends('layouts.app')
@section('title', 'Utilisateurs')
@section('title-page', 'Gestion des utilisateurs')
@section('content')

@if(session('success'))
    <div style="background: #d1fae5; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; color: #065f46; border-left: 4px solid #10b981;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background: #fee2e2; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; color: #dc2626; border-left: 4px solid #ef4444;">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
@endif

<div style="display: flex; justify-content: flex-end; margin-bottom: 20px;">
    <button onclick="openModal('modal-add-user')" style="background: #0A1C3A; color: white; border: none; padding: 8px 16px; border-radius: 8px; cursor: pointer;">
        <i class="fas fa-plus"></i> Ajouter un utilisateur
    </button>
</div>

<div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #0A1C3A; color: white;">
                    <th style="padding: 12px 15px; text-align: left; font-weight: 600; font-size: 13px;">ID</th>
                    <th style="padding: 12px 15px; text-align: left; font-weight: 600; font-size: 13px;">Nom</th>
                    <th style="padding: 12px 15px; text-align: left; font-weight: 600; font-size: 13px;">Email</th>
                    <th style="padding: 12px 15px; text-align: left; font-weight: 600; font-size: 13px;">Rôle</th>
                    <th style="padding: 12px 15px; text-align: left; font-weight: 600; font-size: 13px;">Statut</th>
                    <th style="padding: 12px 15px; text-align: center; font-weight: 600; font-size: 13px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 12px 15px; color: #475569;">{{ $u->id }}</td>
                    <td style="padding: 12px 15px; font-weight: 600; color: #1e293b;">
                        {{ $u->name }}
                        @if($u->id == auth()->id())
                            <span style="background: #e2e8f0; color: #475569; padding: 2px 8px; border-radius: 12px; font-size: 10px; margin-left: 8px;">(Vous)</span>
                        @endif
                    </td>
                    <td style="padding: 12px 15px; color: #475569;">{{ $u->email }}</td>
                    <td style="padding: 12px 15px;">
                        @if($u->role == 'Admin')
                            <span style="background: #fef3c7; color: #d97706; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600;">
                                <i class="fas fa-shield-alt"></i> Admin
                            </span>
                        @else
                            <span style="background: #dbeafe; color: #2563eb; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600;">
                                <i class="fas fa-user"></i> Utilisateur
                            </span>
                        @endif
                    </td>
                    <td style="padding: 12px 15px;">
                        @if($u->statut == 'Actif')
                            <span style="background: #d1fae5; color: #059669; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600;">
                                <i class="fas fa-check-circle"></i> Actif
                            </span>
                        @else
                            <span style="background: #fee2e2; color: #dc2626; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600;">
                                <i class="fas fa-clock"></i> En attente
                            </span>
                        @endif
                    </td>
                    <td style="padding: 12px 15px; text-align: center;">
                        @if($u->id != auth()->id())
                            <div style="display: flex; gap: 8px; justify-content: center;">
                                <a href="{{ route('users.toggle', $u->id) }}" 
                                   style="background: {{ $u->statut == 'Actif' ? '#ef4444' : '#10b981' }}; 
                                          color: white; 
                                          border: none; 
                                          padding: 5px 12px; 
                                          border-radius: 6px; 
                                          cursor: pointer; 
                                          text-decoration: none; 
                                          font-size: 12px;
                                          display: inline-flex;
                                          align-items: center;
                                          gap: 5px;">
                                    <i class="fas {{ $u->statut == 'Actif' ? 'fa-ban' : 'fa-check' }}"></i>
                                    {{ $u->statut == 'Actif' ? 'Désactiver' : 'Activer' }}
                                </a>
                                <form method="POST" action="{{ route('users.destroy', $u->id) }}" style="display:inline" onsubmit="return confirm('Supprimer définitivement cet utilisateur ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: #ef4444; color: white; border: none; padding: 5px 12px; border-radius: 6px; cursor: pointer; font-size: 12px; display: inline-flex; align-items: center; gap: 5px;">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </form>
                            </div>
                        @else
                            <span style="color: #94a3b8; font-size: 12px;">Action impossible</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="padding: 40px; text-align: center; color: #64748b;">
                        <i class="fas fa-users" style="font-size: 48px; margin-bottom: 10px; display: block;"></i>
                        Aucun utilisateur trouvé
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL AJOUTER UTILISATEUR -->
<div id="modal-add-user" class="modal-backdrop" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: none; align-items: center; justify-content: center; z-index: 1000;">
    <div style="background: white; border-radius: 12px; width: 450px; max-width: 90%;">
        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            <div style="padding: 15px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-weight: 700; font-size: 16px; color: #0A1C3A;">
                    <i class="fas fa-user-plus"></i> Ajouter un utilisateur
                </span>
                <button type="button" onclick="closeModal('modal-add-user')" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #94a3b8;">&times;</button>
            </div>
            <div style="padding: 20px;">
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 13px;">Nom complet *</label>
                    <input type="text" name="name" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;" required>
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 13px;">Email *</label>
                    <input type="email" name="email" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;" required>
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 13px;">Rôle</label>
                    <select name="role" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;">
                        <option value="Utilisateur">Utilisateur</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 13px;">Mot de passe *</label>
                    <input type="password" name="password" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;" required>
                </div>
            </div>
            <div style="padding: 15px 20px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeModal('modal-add-user')" style="padding: 8px 16px; background: #e2e8f0; border: none; border-radius: 6px; cursor: pointer; font-size: 13px;">Annuler</button>
                <button type="submit" style="padding: 8px 16px; background: #0A1C3A; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 13px;">Créer</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).style.display = 'flex';
    }
    
    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
    }
    
    // Fermer la modal en cliquant sur le backdrop
    document.querySelectorAll('.modal-backdrop').forEach(modal => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });
    });
</script>

@endsection