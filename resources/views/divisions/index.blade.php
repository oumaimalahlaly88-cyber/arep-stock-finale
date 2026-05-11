@extends('layouts.app')
@section('title', 'Divisions')
@section('title-page', 'Gestion des divisions')
@section('content')

@if(session('success'))
    <div style="background: #d1fae5; padding: 12px; border-radius: 8px; margin-bottom: 20px; color: #065f46;">
        {{ session('success') }}
    </div>
@endif

<div style="background: white; border-radius: 12px; margin-bottom: 20px;">
    <div style="padding: 15px; border-bottom: 1px solid #e2e8f0;">
        <span style="font-weight: 700;"><i class="fas fa-plus-circle"></i> Ajouter une division</span>
    </div>
    <div style="padding: 20px;">
        <form method="POST" action="{{ route('divisions.store') }}" style="display: flex; gap: 15px; align-items: flex-end;">
            @csrf
            <div style="flex: 1;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Nom de la division *</label>
                <input type="text" name="nom" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;" required>
            </div>
            <button type="submit" style="background: #0A1C3A; color: white; border: none; padding: 8px 20px; border-radius: 6px; cursor: pointer;">
                <i class="fas fa-plus"></i> Ajouter
            </button>
        </form>
    </div>
</div>

<div style="background: white; border-radius: 12px;">
    <div style="padding: 15px; border-bottom: 1px solid #e2e8f0;">
        <span style="font-weight: 700;"><i class="fas fa-list"></i> Liste des divisions</span>
    </div>
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #0A1C3A;">
                    <th style="padding: 12px 15px; text-align: left; color: white; font-weight: 600;">ID</th>
                    <th style="padding: 12px 15px; text-align: left; color: white; font-weight: 600;">Nom</th>
                    <th style="padding: 12px 15px; text-align: left; color: white; font-weight: 600;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($divisions as $d)
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 12px 15px;">{{ $d->id }}</td>
                    <td style="padding: 12px 15px;"><strong>{{ $d->nom }}</strong></td>
                    <td style="padding: 12px 15px;">
                        <button onclick="editDivision({{ $d->id }}, '{{ $d->nom }}')" style="background: #3b82f6; color: white; border: none; padding: 4px 12px; border-radius: 4px; cursor: pointer; margin-right: 5px;">
                            <i class="fas fa-edit"></i> Modifier
                        </button>
                        <form method="POST" action="{{ route('divisions.destroy', $d->id) }}" style="display:inline" onsubmit="return confirm('Supprimer cette division ?')">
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
                    <td colspan="3" style="padding: 40px; text-align: center; color: #64748b;">
                        <i class="fas fa-sitemap" style="font-size: 48px;"></i>
                        <p>Aucune division trouvée</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Modifier Division -->
<div id="modal-edit-division" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: none; align-items: center; justify-content: center; z-index: 1000;">
    <div style="background: white; border-radius: 12px; width: 400px; max-width: 90%;">
        <form id="editDivisionForm" method="POST">
            @csrf
            @method('PUT')
            <div style="padding: 15px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between;">
                <span style="font-weight: 700;">Modifier division</span>
                <button type="button" onclick="closeModalEditDivision()" style="background: none; border: none; font-size: 20px; cursor: pointer;">&times;</button>
            </div>
            <div style="padding: 20px;">
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">Nom *</label>
                    <input type="text" name="nom" id="edit_division_nom" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;" required>
                </div>
            </div>
            <div style="padding: 15px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeModalEditDivision()" style="padding: 8px 16px; background: #e2e8f0; border: none; border-radius: 6px; cursor: pointer;">Annuler</button>
                <button type="submit" style="padding: 8px 16px; background: #1e3a5f; color: white; border: none; border-radius: 6px; cursor: pointer;">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>

<script>
    let editDivisionId = null;
    
    function editDivision(id, nom) {
        editDivisionId = id;
        document.getElementById('edit_division_nom').value = nom;
        document.getElementById('editDivisionForm').action = "{{ url('divisions') }}/" + id;
        document.getElementById('modal-edit-division').style.display = 'flex';
    }
    
    function closeModalEditDivision() {
        document.getElementById('modal-edit-division').style.display = 'none';
        editDivisionId = null;
    }
</script>

@endsection