@extends('layouts.app')
@section('title', 'Fournisseurs')
@section('title-page', 'Gestion des fournisseurs')
@section('content')

@if(session('success'))
    <div style="background: #d1fae5; padding: 12px; border-radius: 8px; margin-bottom: 20px; color: #065f46;">
        {{ session('success') }}
    </div>
@endif

<div style="background: white; border-radius: 12px; margin-bottom: 20px;">
    <div style="padding: 15px; border-bottom: 1px solid #e2e8f0;">
        <span style="font-weight: 700;"><i class="fas fa-plus-circle"></i> Ajouter un fournisseur</span>
    </div>
    <div style="padding: 20px;">
        <form method="POST" action="{{ route('fournisseurs.store') }}" style="display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-end;">
            @csrf
            <div style="flex: 1; min-width: 150px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Nom *</label>
                <input type="text" name="nom" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;" required>
            </div>
            <div style="flex: 1; min-width: 120px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Téléphone</label>
                <input type="text" name="telephone" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
            </div>
            <div style="flex: 1; min-width: 150px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Adresse</label>
                <input type="text" name="adresse" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
            </div>
            <div style="flex: 1; min-width: 150px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Email</label>
                <input type="email" name="email" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
            </div>
            <button type="submit" style="background: #0A1C3A; color: white; border: none; padding: 8px 20px; border-radius: 6px; cursor: pointer;">
                <i class="fas fa-plus"></i> Ajouter
            </button>
        </form>
    </div>
</div>

<div style="background: white; border-radius: 12px;">
    <div style="padding: 15px; border-bottom: 1px solid #e2e8f0;">
        <span style="font-weight: 700;"><i class="fas fa-list"></i> Liste des fournisseurs</span>
    </div>
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #0A1C3A;">
                    <th style="padding: 12px 15px; text-align: left; color: white; font-weight: 600;">ID</th>
                    <th style="padding: 12px 15px; text-align: left; color: white; font-weight: 600;">Nom</th>
                    <th style="padding: 12px 15px; text-align: left; color: white; font-weight: 600;">Téléphone</th>
                    <th style="padding: 12px 15px; text-align: left; color: white; font-weight: 600;">Adresse</th>
                    <th style="padding: 12px 15px; text-align: left; color: white; font-weight: 600;">Email</th>
                    <th style="padding: 12px 15px; text-align: left; color: white; font-weight: 600;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($fournisseurs as $f)
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 12px 15px;">{{ $f->id }}</td>
                    <td style="padding: 12px 15px;"><strong>{{ $f->nom }}</strong></td>
                    <td style="padding: 12px 15px;">{{ $f->telephone ?? '-' }}</td>
                    <td style="padding: 12px 15px;">{{ $f->adresse ?? '-' }}</td>
                    <td style="padding: 12px 15px;">{{ $f->email ?? '-' }}</td>
                    <td style="padding: 12px 15px;">
                        <button onclick="editFournisseur({{ $f->id }}, '{{ $f->nom }}', '{{ $f->telephone }}', '{{ $f->adresse }}', '{{ $f->email }}')" style="background: #3b82f6; color: white; border: none; padding: 4px 12px; border-radius: 4px; cursor: pointer; margin-right: 5px;">
                            <i class="fas fa-edit"></i> Modifier
                        </button>
                        <form method="POST" action="{{ route('fournisseurs.destroy', $f->id) }}" style="display:inline" onsubmit="return confirm('Supprimer ce fournisseur ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: #ef4444; color: white; border: none; padding: 4px 12px; border-radius: 4px; cursor: pointer;">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="padding: 40px; text-align: center; color: #64748b;">
                        <i class="fas fa-truck" style="font-size: 48px;"></i>
                        <p>Aucun fournisseur trouvé</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Modifier Fournisseur -->
<div id="modal-edit-fournisseur" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: none; align-items: center; justify-content: center; z-index: 1000;">
    <div style="background: white; border-radius: 12px; width: 500px; max-width: 90%;">
        <form id="editFournisseurForm" method="POST">
            @csrf
            @method('PUT')
            <div style="padding: 15px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between;">
                <span style="font-weight: 700;">Modifier fournisseur</span>
                <button type="button" onclick="closeModalEditFournisseur()" style="background: none; border: none; font-size: 20px; cursor: pointer;">&times;</button>
            </div>
            <div style="padding: 20px;">
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Nom *</label>
                    <input type="text" name="nom" id="edit_fournisseur_nom" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;" required>
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Téléphone</label>
                    <input type="text" name="telephone" id="edit_fournisseur_tel" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Adresse</label>
                    <input type="text" name="adresse" id="edit_fournisseur_adr" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Email</label>
                    <input type="email" name="email" id="edit_fournisseur_email" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
                </div>
            </div>
            <div style="padding: 15px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeModalEditFournisseur()" style="padding: 8px 16px; background: #e2e8f0; border: none; border-radius: 6px; cursor: pointer;">Annuler</button>
                <button type="submit" style="padding: 8px 16px; background: #1e3a5f; color: white; border: none; border-radius: 6px; cursor: pointer;">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>

<script>
    let editFournisseurId = null;
    
    function editFournisseur(id, nom, tel, adr, email) {
        editFournisseurId = id;
        document.getElementById('edit_fournisseur_nom').value = nom;
        document.getElementById('edit_fournisseur_tel').value = tel || '';
        document.getElementById('edit_fournisseur_adr').value = adr || '';
        document.getElementById('edit_fournisseur_email').value = email || '';
        document.getElementById('editFournisseurForm').action = "{{ url('fournisseurs') }}/" + id;
        document.getElementById('modal-edit-fournisseur').style.display = 'flex';
    }
    
    function closeModalEditFournisseur() {
        document.getElementById('modal-edit-fournisseur').style.display = 'none';
        editFournisseurId = null;
    }
</script>

@endsection