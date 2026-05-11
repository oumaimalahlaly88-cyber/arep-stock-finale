@extends('layouts.app')
@section('title', 'Catalogue')
@section('title-page', 'Catalogue des articles')
@section('content')

@if(session('success'))
    <div style="background: #d1fae5; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; color: #065f46; border-left: 4px solid #10b981;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div>
        <p style="margin: 0; color: #64748b; font-size: 13px;">{{ $articles->count() }} article(s) trouvé(s)</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('export.articles') }}" class="btn btn-outline" style="background: transparent; border: 1px solid #0A1C3A; color: #0A1C3A; padding: 6px 14px; border-radius: 6px; text-decoration: none; font-size: 13px;">
            <i class="fas fa-file-pdf"></i> Exporter PDF
        </a>
        <button class="btn btn-primary" onclick="openModal('modal-add-article')" style="background: #0A1C3A; color: white; border: none; padding: 6px 14px; border-radius: 6px; cursor: pointer; font-size: 13px;">
            <i class="fas fa-plus"></i> Ajouter un article
        </button>
    </div>
</div>

<div class="card" style="background: white; border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
    <div class="table-wrapper" style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
            <thead>
                <tr style="background: #0A1C3A; color: white;">
                    <th style="padding: 10px 12px; text-align: left; font-weight: 600; font-size: 12px;">ID</th>
                    <th style="padding: 10px 12px; text-align: left; font-weight: 600; font-size: 12px;">Nom</th>
                    <th style="padding: 10px 12px; text-align: left; font-weight: 600; font-size: 12px;">Catégorie</th>
                    <th style="padding: 10px 12px; text-align: left; font-weight: 600; font-size: 12px;">Quantité</th>
                    <th style="padding: 10px 12px; text-align: left; font-weight: 600; font-size: 12px;">Stock min</th>
                    <th style="padding: 10px 12px; text-align: left; font-weight: 600; font-size: 12px;">Unité</th>
                    <th style="padding: 10px 12px; text-align: left; font-weight: 600; font-size: 12px;">N° Bon/Marché</th>
                    <th style="padding: 10px 12px; text-align: center; font-weight: 600; font-size: 12px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($articles as $a)
                @php
                    $badgeClass = $a->quantite == 0 ? 'badge-danger' : ($a->quantite <= $a->stock_min ? 'badge-warning' : 'badge-success');
                    $badgeText = $a->quantite == 0 ? 'ÉPUISÉ' : ($a->quantite <= $a->stock_min ? 'Faible' : 'OK');
                @endphp
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 10px 12px; color: #475569;">{{ $a->id }}</td>
                    <td style="padding: 10px 12px; font-weight: 600; color: #1e293b;">{{ $a->nom }}</td>
                    <td style="padding: 10px 12px;">
                        <span style="background: rgba(10,28,58,0.1); color: #0A1C3A; padding: 3px 8px; border-radius: 15px; font-size: 11px;">{{ $a->categorie->nom ?? '-' }}</span>
                    </td>
                    <td style="padding: 10px 12px;">
                        <strong>{{ $a->quantite }}</strong>
                        <span style="margin-left: 6px; font-size: 10px; padding: 2px 6px; border-radius: 12px; background: {{ $badgeClass == 'badge-success' ? '#d1fae5' : ($badgeClass == 'badge-warning' ? '#fef3c7' : '#fee2e2') }}; color: {{ $badgeClass == 'badge-success' ? '#059669' : ($badgeClass == 'badge-warning' ? '#d97706' : '#dc2626') }};">
                            {{ $badgeText }}
                        </span>
                    </td>
                    <td style="padding: 10px 12px;">{{ $a->stock_min }}</td>
                    <td style="padding: 10px 12px;">{{ $a->unite }}</td>
                    <td style="padding: 10px 12px; color: #64748b;">-</td>
                    <td style="padding: 10px 12px; text-align: center;">
                        <div style="display: flex; gap: 8px; justify-content: center;">
                            <button onclick="editArticle({{ $a->id }}, '{{ $a->nom }}', {{ $a->quantite }}, {{ $a->stock_min }}, {{ $a->categorie_id }}, '{{ $a->unite }}')" style="background: #3b82f6; color: white; border: none; width: 30px; height: 30px; border-radius: 6px; cursor: pointer;">
                                <i class="fas fa-edit" style="font-size: 13px;"></i>
                            </button>
                            <button onclick="deleteArticle({{ $a->id }}, '{{ $a->nom }}', {{ $a->quantite }})" style="background: #ef4444; color: white; border: none; width: 30px; height: 30px; border-radius: 6px; cursor: pointer;">
                                <i class="fas fa-trash" style="font-size: 13px;"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL AJOUTER ARTICLE -->
<div id="modal-add-article" class="modal-backdrop" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: none; align-items: center; justify-content: center; z-index: 1000;">
    <div style="background: white; border-radius: 12px; width: 500px; max-width: 90%;">
        <form method="POST" action="{{ route('articles.store') }}">
            @csrf
            <div style="padding: 15px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-weight: 700; font-size: 16px; color: #0A1C3A;"><i class="fas fa-plus-circle"></i> Ajouter un article</span>
                <button type="button" onclick="closeModal('modal-add-article')" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #94a3b8;">&times;</button>
            </div>
            <div style="padding: 20px;">
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 13px;">Désignation *</label>
                    <input type="text" name="nom" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 13px;" required>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                    <div>
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 13px;">Quantité</label>
                        <input type="number" name="quantite" class="form-control" value="0" style="width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 13px;">Stock minimum</label>
                        <input type="number" name="stock_min" class="form-control" value="5" style="width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;">
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 13px;">Catégorie *</label>
                        <select name="categorie_id" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;" required>
                            @foreach($categories as $c)
                            <option value="{{ $c->id }}">{{ $c->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 13px;">Unité</label>
                        <select name="unite" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;">
                            <option>Pièce</option>
                            <option>Lot</option>
                            <option>Boite</option>
                            <option>Kg</option>
                            <option>Litre</option>
                            <option>Rame</option>
                            <option>Paquet</option>
                            <option>Bloc</option>
                        </select>
                    </div>
                </div>
            </div>
            <div style="padding: 15px 20px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeModal('modal-add-article')" style="padding: 8px 16px; background: #e2e8f0; border: none; border-radius: 6px; cursor: pointer; font-size: 13px;">Annuler</button>
                <button type="submit" style="padding: 8px 16px; background: #0A1C3A; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 13px;">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL MODIFIER ARTICLE -->
<div id="modal-edit-article" class="modal-backdrop" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: none; align-items: center; justify-content: center; z-index: 1000;">
    <div style="background: white; border-radius: 12px; width: 500px; max-width: 90%;">
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div style="padding: 15px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-weight: 700; font-size: 16px; color: #0A1C3A;"><i class="fas fa-edit"></i> Modifier l'article</span>
                <button type="button" onclick="closeModal('modal-edit-article')" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #94a3b8;">&times;</button>
            </div>
            <div style="padding: 20px;">
                <input type="hidden" id="edit_id" name="article_id">
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 13px;">Désignation *</label>
                    <input type="text" name="nom" id="edit_nom" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;" required>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                    <div>
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 13px;">Quantité</label>
                        <input type="number" name="quantite" id="edit_qty" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 13px;">Stock minimum</label>
                        <input type="number" name="stock_min" id="edit_min" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;">
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 13px;">Catégorie *</label>
                        <select name="categorie_id" id="edit_cat" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;" required>
                            @foreach($categories as $c)
                            <option value="{{ $c->id }}">{{ $c->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 13px;">Unité</label>
                        <select name="unite" id="edit_unite" class="form-control" style="width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;">
                            <option>Pièce</option>
                            <option>Lot</option>
                            <option>Boite</option>
                            <option>Kg</option>
                            <option>Litre</option>
                            <option>Rame</option>
                            <option>Paquet</option>
                            <option>Bloc</option>
                        </select>
                    </div>
                </div>
            </div>
            <div style="padding: 15px 20px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeModal('modal-edit-article')" style="padding: 8px 16px; background: #e2e8f0; border: none; border-radius: 6px; cursor: pointer;">Annuler</button>
                <button type="submit" style="padding: 8px 16px; background: #0A1C3A; color: white; border: none; border-radius: 6px; cursor: pointer;">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL SUPPRIMER ARTICLE -->
<div id="modal-delete-article" class="modal-backdrop" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: none; align-items: center; justify-content: center; z-index: 1000;">
    <div style="background: white; border-radius: 12px; width: 400px; max-width: 90%; text-align: center;">
        <div style="padding: 20px; border-bottom: 1px solid #e2e8f0;">
            <div style="font-size: 48px; margin-bottom: 10px;">⚠️</div>
            <div style="font-weight: 700; font-size: 18px; color: #dc2626;">Confirmer la suppression</div>
            <div style="font-size: 13px; color: #64748b; margin-top: 5px;">Êtes-vous sûr de vouloir supprimer cet article ?</div>
        </div>
        <div style="padding: 20px;">
            <div style="background: #f8fafc; padding: 15px; border-radius: 8px; text-align: left; margin-bottom: 20px;">
                <div style="margin-bottom: 8px;">
                    <strong>Nom:</strong> <span id="delete_article_nom"></span>
                </div>
                <div>
                    <strong>Quantité:</strong> <span id="delete_article_qty"></span>
                </div>
            </div>
            <div style="display: flex; gap: 10px; justify-content: center;">
                <button onclick="closeModal('modal-delete-article')" style="padding: 8px 20px; background: #e2e8f0; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">
                    Annuler
                </button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="padding: 8px 20px; background: #dc2626; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).style.display = 'flex';
    }
    
    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
    }
    
    function editArticle(id, nom, qty, min, catId, unite) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_nom').value = nom;
        document.getElementById('edit_qty').value = qty;
        document.getElementById('edit_min').value = min;
        document.getElementById('edit_cat').value = catId;
        document.getElementById('edit_unite').value = unite;
        document.getElementById('editForm').action = '/articles/' + id;
        openModal('modal-edit-article');
    }
    
    function deleteArticle(id, nom, qty) {
        document.getElementById('delete_article_nom').innerText = nom;
        document.getElementById('delete_article_qty').innerText = qty;
        document.getElementById('deleteForm').action = '/articles/' + id;
        openModal('modal-delete-article');
    }
</script>

<style>
    .badge-success { background: rgba(16,185,129,0.1); color: #059669; }
    .badge-danger { background: rgba(239,68,68,0.1); color: #dc2626; }
    .badge-warning { background: rgba(245,158,11,0.1); color: #d97706; }
</style>

@endsection