@extends('layouts.app')
@section('title', 'Entrées')
@section('title-page', 'Gestion des entrées')
@section('content')

@if(session('success'))
    <div style="background: #d1fae5; padding: 10px; border-radius: 8px; margin-bottom: 15px; color: #065f46;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background: #fee2e2; padding: 10px; border-radius: 8px; margin-bottom: 15px; color: #dc2626;">
        {{ session('error') }}
    </div>
@endif

<!-- Formulaire d'ajout compact -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-header">
        <i class="fas fa-plus-circle"></i>
        <span class="card-title">Nouvelle entrée</span>
    </div>
    <div class="card-body" style="padding: 15px;">
        <form method="POST" action="{{ route('entrees.store') }}">
            @csrf
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px;">
                <div>
                    <label style="font-size: 11px; font-weight: 600;">Article</label>
                    <select name="article_id" class="form-control" style="font-size: 12px; padding: 6px;" required>
                        <option value="">-- Sélectionner --</option>
                        @foreach($articles as $a)
                        <option value="{{ $a->id }}">{{ $a->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size: 11px; font-weight: 600;">Fournisseur</label>
                    <select name="fournisseur_id" class="form-control" style="font-size: 12px; padding: 6px;" required>
                        <option value="">-- Sélectionner --</option>
                        @foreach($fournisseurs as $f)
                        <option value="{{ $f->id }}">{{ $f->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size: 11px; font-weight: 600;">Qté</label>
                    <input type="number" name="quantite" class="form-control" style="font-size: 12px; padding: 6px;" required min="1">
                </div>
                <div>
                    <label style="font-size: 11px; font-weight: 600;">Prix (MAD)</label>
                    <input type="number" name="prix_unitaire" class="form-control" style="font-size: 12px; padding: 6px;" step="0.01">
                </div>
                <div>
                    <label style="font-size: 11px; font-weight: 600;">Date</label>
                    <input type="date" name="date_reception" class="form-control" style="font-size: 12px; padding: 6px;" value="{{ date('Y-m-d') }}" required>
                </div>
                <div>
                    <label style="font-size: 11px; font-weight: 600;">N° Bon / Marché</label>
                    <input type="text" name="bon_commande" class="form-control" style="font-size: 12px; padding: 6px;" placeholder="N° commande">
                </div>
            </div>
            <div style="margin-top: 10px;">
                <label style="font-size: 11px; font-weight: 600;">Motif</label>
                <textarea name="motif" class="form-control" style="font-size: 12px; padding: 6px;" rows="2"></textarea>
            </div>
            <div style="margin-top: 12px;">
                <button type="submit" class="btn btn-primary btn-sm" style="background: #0A1C3A;">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Filtres améliorés -->
<div style="background: white; border-radius: 10px; padding: 12px 15px; margin-bottom: 20px;">
    <form method="GET" action="{{ route('entrees.index') }}" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-end;">
        <div style="min-width: 110px;">
            <label style="font-size: 10px; font-weight: 600;">Date début</label>
            <input type="date" name="date_debut" class="form-control" style="font-size: 12px; padding: 5px;" value="{{ request('date_debut') }}">
        </div>
        <div style="min-width: 110px;">
            <label style="font-size: 10px; font-weight: 600;">Date fin</label>
            <input type="date" name="date_fin" class="form-control" style="font-size: 12px; padding: 5px;" value="{{ request('date_fin') }}">
        </div>
        <div style="min-width: 130px;">
            <label style="font-size: 10px; font-weight: 600;">Catégorie</label>
            <select name="categorie_id" class="form-control" style="font-size: 12px; padding: 5px;">
                <option value="">Toutes</option>
                @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ request('categorie_id') == $c->id ? 'selected' : '' }}>{{ $c->nom }}</option>
                @endforeach
            </select>
        </div>
        <div style="min-width: 130px;">
            <label style="font-size: 10px; font-weight: 600;">Article</label>
            <select name="article_id" class="form-control" style="font-size: 12px; padding: 5px;">
                <option value="">Tous</option>
                @foreach($articles as $a)
                <option value="{{ $a->id }}" {{ request('article_id') == $a->id ? 'selected' : '' }}>{{ $a->nom }}</option>
                @endforeach
            </select>
        </div>
        <div style="min-width: 130px;">
            <label style="font-size: 10px; font-weight: 600;">Fournisseur</label>
            <select name="fournisseur_id" class="form-control" style="font-size: 12px; padding: 5px;">
                <option value="">Tous</option>
                @foreach($fournisseurs as $f)
                <option value="{{ $f->id }}" {{ request('fournisseur_id') == $f->id ? 'selected' : '' }}>{{ $f->nom }}</option>
                @endforeach
            </select>
        </div>
        <div style="min-width: 140px;">
            <label style="font-size: 10px; font-weight: 600;">N° Bon / Marché</label>
            <input type="text" name="bon_commande" class="form-control" style="font-size: 12px; padding: 5px;" placeholder="Rechercher..." value="{{ request('bon_commande') }}">
        </div>
        <div>
            <button type="submit" class="btn btn-primary btn-sm" style="background: #0A1C3A; padding: 6px 12px;">
                <i class="fas fa-search"></i> Filtrer
            </button>
            <a href="{{ route('entrees.index') }}" class="btn btn-secondary btn-sm" style="background: #6c757d; padding: 6px 12px; color: white; text-decoration: none;">
                <i class="fas fa-times"></i> Reset
            </a>
        </div>
    </form>
</div>

<!-- Liste des entrées -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-list"></i>
        <span class="card-title">Liste des entrées</span>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="{{ route('export.entrees') }}" class="btn btn-outline btn-sm" style="background: transparent; border: 1px solid #0A1C3A; color: #0A1C3A; padding: 5px 12px; border-radius: 4px; text-decoration: none; font-size: 12px;">
                <i class="fas fa-file-pdf"></i> Exporter PDF
            </a>
            <span style="font-size: 11px; color: #64748b;">Total: {{ $entrees->count() }} entrées</span>
        </div>
    </div>
    <div class="table-wrapper" style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; font-size: 12px;">
            <thead>
                <tr style="background: #0A1C3A;">
                    <th style="padding: 8px 10px; text-align: left; color: white; font-weight: 600; font-size: 12px;">Article</th>
                    <th style="padding: 8px 10px; text-align: left; color: white; font-weight: 600; font-size: 12px;">Catégorie</th>
                    <th style="padding: 8px 10px; text-align: left; color: white; font-weight: 600; font-size: 12px;">Fournisseur</th>
                    <th style="padding: 8px 10px; text-align: center; color: white; font-weight: 600; font-size: 12px;">Qté</th>
                    <th style="padding: 8px 10px; text-align: right; color: white; font-weight: 600; font-size: 12px;">Prix</th>
                    <th style="padding: 8px 10px; text-align: center; color: white; font-weight: 600; font-size: 12px;">Date</th>
                    <th style="padding: 8px 10px; text-align: left; color: white; font-weight: 600; font-size: 12px;">N° Bon/Marché</th>
                    <th style="padding: 8px 10px; text-align: left; color: white; font-weight: 600; font-size: 12px;">Motif</th>
                    <th style="padding: 8px 10px; text-align: center; color: white; font-weight: 600; font-size: 12px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($entrees as $e)
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 8px 10px;"><strong>{{ $e->article->nom ?? '-' }}</strong></td>
                    <td style="padding: 8px 10px;">{{ $e->article->categorie->nom ?? '-' }}</td>
                    <td style="padding: 8px 10px;">{{ $e->fournisseur->nom ?? '-' }}</td>
                    <td style="padding: 8px 10px; text-align: center;">{{ $e->quantite }}</td>
                    <td style="padding: 8px 10px; text-align: right;">{{ number_format($e->prix_unitaire, 2) }} MAD</td>
                    <td style="padding: 8px 10px; text-align: center;">{{ \Carbon\Carbon::parse($e->date_reception)->format('d/m/Y') }}</td>
                    <td style="padding: 8px 10px;">
                        @if($e->bon_commande)
                            <span class="badge badge-info" style="font-size: 10px;">{{ $e->bon_commande }}</span>
                        @else
                            <span style="color: #94a3b8;">-</span>
                        @endif
                    </td>
                    <td style="padding: 8px 10px; max-width: 150px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        {{ $e->motif ?? '-' }}
                    </td>
                    <td style="padding: 8px 10px; text-align: center;">
                        <div style="display: flex; gap: 5px; justify-content: center;">
                            <button onclick="editEntree({{ $e->id }})" style="background: #3b82f6; color: white; border: none; padding: 4px 8px; border-radius: 4px; cursor: pointer; font-size: 11px;">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form method="POST" action="{{ route('entrees.destroy', $e->id) }}" style="display:inline" onsubmit="return confirm('Supprimer ?')">
                                @csrf @method('DELETE')
                                <button type="submit" style="background: #ef4444; color: white; border: none; padding: 4px 8px; border-radius: 4px; cursor: pointer; font-size: 11px;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="padding: 30px; text-align: center; color: #64748b;">
                        <i class="fas fa-inbox" style="font-size: 36px;"></i>
                        <p>Aucune entrée trouvée</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Modifier Entrée -->
<div id="modal-edit-entree" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 10px; width: 500px; max-width: 90%;">
        <form id="editEntreeForm" method="POST">
            @csrf
            @method('PUT')
            <div style="padding: 15px; border-bottom: 1px solid #ddd; display: flex; justify-content: space-between;">
                <h3 style="margin: 0;"><i class="fas fa-edit"></i> Modifier entrée</h3>
                <span onclick="closeModal('modal-edit-entree')" style="font-size: 24px; cursor: pointer;">&times;</span>
            </div>
            <div style="padding: 20px;">
                <input type="hidden" name="entree_id" id="edit_entree_id">
                <div style="margin-bottom: 12px;">
                    <label style="font-weight: 600; font-size: 12px;">Article</label>
                    <select name="article_id" id="edit_entree_article" class="form-control" style="width: 100%; padding: 6px; font-size: 12px;" required>
                        @foreach($articles as $a)
                        <option value="{{ $a->id }}">{{ $a->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="margin-bottom: 12px;">
                    <label style="font-weight: 600; font-size: 12px;">Fournisseur</label>
                    <select name="fournisseur_id" id="edit_entree_fournisseur" class="form-control" style="width: 100%; padding: 6px; font-size: 12px;" required>
                        @foreach($fournisseurs as $f)
                        <option value="{{ $f->id }}">{{ $f->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display: flex; gap: 10px;">
                    <div style="flex: 1;">
                        <label style="font-weight: 600; font-size: 12px;">Quantité</label>
                        <input type="number" name="quantite" id="edit_entree_qty" class="form-control" style="width: 100%; padding: 6px; font-size: 12px;" required>
                    </div>
                    <div style="flex: 1;">
                        <label style="font-weight: 600; font-size: 12px;">Prix unitaire</label>
                        <input type="number" name="prix_unitaire" id="edit_entree_prix" class="form-control" style="width: 100%; padding: 6px; font-size: 12px;" step="0.01">
                    </div>
                </div>
                <div style="display: flex; gap: 10px; margin-top: 12px;">
                    <div style="flex: 1;">
                        <label style="font-weight: 600; font-size: 12px;">Date réception</label>
                        <input type="date" name="date_reception" id="edit_entree_date" class="form-control" style="width: 100%; padding: 6px; font-size: 12px;" required>
                    </div>
                    <div style="flex: 1;">
                        <label style="font-weight: 600; font-size: 12px;">N° Bon / Marché</label>
                        <input type="text" name="bon_commande" id="edit_entree_bon" class="form-control" style="width: 100%; padding: 6px; font-size: 12px;">
                    </div>
                </div>
                <div style="margin-top: 12px;">
                    <label style="font-weight: 600; font-size: 12px;">Motif</label>
                    <textarea name="motif" id="edit_entree_motif" class="form-control" style="width: 100%; padding: 6px; font-size: 12px;" rows="2"></textarea>
                </div>
            </div>
            <div style="padding: 15px; border-top: 1px solid #ddd; display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeModal('modal-edit-entree')" style="background: #6c757d; color: white; border: none; padding: 6px 15px; border-radius: 5px; cursor: pointer;">Annuler</button>
                <button type="submit" style="background: #0A1C3A; color: white; border: none; padding: 6px 15px; border-radius: 5px; cursor: pointer;">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>

<script>
function editEntree(id) {
    fetch(`/entrees/${id}/edit-data`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_entree_id').value = data.id;
            document.getElementById('edit_entree_article').value = data.article_id;
            document.getElementById('edit_entree_fournisseur').value = data.fournisseur_id;
            document.getElementById('edit_entree_qty').value = data.quantite;
            document.getElementById('edit_entree_prix').value = data.prix_unitaire;
            document.getElementById('edit_entree_date').value = data.date_reception;
            document.getElementById('edit_entree_bon').value = data.bon_commande || '';
            document.getElementById('edit_entree_motif').value = data.motif || '';
            document.getElementById('editEntreeForm').action = `/entrees/${id}`;
            document.getElementById('modal-edit-entree').style.display = 'flex';
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Impossible de charger les données de l\'entrée');
        });
}
function closeModal(id) {
    document.getElementById(id).style.display = 'none';
}
</script>

@endsection