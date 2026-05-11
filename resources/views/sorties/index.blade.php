@extends('layouts.app')
@section('title', 'Sorties')
@section('title-page', 'Gestion des sorties')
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
        <i class="fas fa-minus-circle"></i>
        <span class="card-title">Nouvelle sortie</span>
    </div>
    <div class="card-body" style="padding: 15px;">
        <form method="POST" action="{{ route('sorties.store') }}">
            @csrf
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px;">
                <div>
                    <label style="font-size: 11px; font-weight: 600;">Article</label>
                    <select name="article_id" id="article_select" class="form-control" style="font-size: 12px; padding: 6px;" required>
                        <option value="">-- Sélectionner --</option>
                        @foreach($articles as $a)
                        <option value="{{ $a->id }}" data-stock="{{ $a->quantite }}">{{ $a->nom }} (Stock: {{ $a->quantite }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size: 11px; font-weight: 600;">Division</label>
                    <select name="division_id" class="form-control" style="font-size: 12px; padding: 6px;" required>
                        <option value="">-- Sélectionner --</option>
                        @foreach($divisions as $d)
                        <option value="{{ $d->id }}">{{ $d->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size: 11px; font-weight: 600;">Qté</label>
                    <input type="number" name="quantite" id="quantite" class="form-control" style="font-size: 12px; padding: 6px;" required min="1">
                </div>
                <div>
                    <label style="font-size: 11px; font-weight: 600;">Date</label>
                    <input type="date" name="date_sortie" class="form-control" style="font-size: 12px; padding: 6px;" value="{{ date('Y-m-d') }}" required>
                </div>
                <div>
                    <label style="font-size: 11px; font-weight: 600;">Référence</label>
                    <input type="text" name="reference" class="form-control" style="font-size: 12px; padding: 6px;" placeholder="N° référence">
                </div>
            </div>
            <div style="margin-top: 10px;">
                <label style="font-size: 11px; font-weight: 600;">Motif</label>
                <textarea name="motif" class="form-control" style="font-size: 12px; padding: 6px;" rows="2"></textarea>
            </div>
            <div id="stock_alert" style="margin-top: 8px; color: #dc2626; font-size: 11px;"></div>
            <div style="margin-top: 12px;">
                <button type="submit" id="submit_btn" class="btn btn-primary btn-sm" style="background: #0A1C3A;">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Filtres améliorés -->
<div style="background: white; border-radius: 10px; padding: 12px 15px; margin-bottom: 20px;">
    <form method="GET" action="{{ route('sorties.index') }}" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-end;">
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
            <label style="font-size: 10px; font-weight: 600;">Division</label>
            <select name="division_id" class="form-control" style="font-size: 12px; padding: 5px;">
                <option value="">Toutes</option>
                @foreach($divisions as $d)
                <option value="{{ $d->id }}" {{ request('division_id') == $d->id ? 'selected' : '' }}>{{ $d->nom }}</option>
                @endforeach
            </select>
        </div>
        <div style="min-width: 140px;">
            <label style="font-size: 10px; font-weight: 600;">N° Référence</label>
            <input type="text" name="reference" class="form-control" style="font-size: 12px; padding: 5px;" placeholder="Rechercher..." value="{{ request('reference') }}">
        </div>
        <div>
            <button type="submit" class="btn btn-primary btn-sm" style="background: #0A1C3A; padding: 6px 12px;">
                <i class="fas fa-search"></i> Filtrer
            </button>
            <a href="{{ route('sorties.index') }}" class="btn btn-secondary btn-sm" style="background: #6c757d; padding: 6px 12px; color: white; text-decoration: none;">
                <i class="fas fa-times"></i> Reset
            </a>
        </div>
    </form>
</div>

<!-- Liste des sorties -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-list"></i>
        <span class="card-title">Liste des sorties</span>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="{{ route('export.sorties') }}" class="btn btn-outline btn-sm" style="background: transparent; border: 1px solid #0A1C3A; color: #0A1C3A; padding: 5px 12px; border-radius: 4px; text-decoration: none; font-size: 12px;">
                <i class="fas fa-file-pdf"></i> Exporter PDF
            </a>
            <span style="font-size: 11px; color: #64748b;">Total: {{ $sorties->count() }} sorties</span>
        </div>
    </div>
    <div class="table-wrapper" style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; font-size: 12px;">
            <thead>
                <tr style="background: #0A1C3A;">
                    <th style="padding: 8px 10px; text-align: left; color: white; font-weight: 600; font-size: 12px;">Article</th>
                    <th style="padding: 8px 10px; text-align: left; color: white; font-weight: 600; font-size: 12px;">Catégorie</th>
                    <th style="padding: 8px 10px; text-align: left; color: white; font-weight: 600; font-size: 12px;">Division</th>
                    <th style="padding: 8px 10px; text-align: center; color: white; font-weight: 600; font-size: 12px;">Qté</th>
                    <th style="padding: 8px 10px; text-align: center; color: white; font-weight: 600; font-size: 12px;">Date</th>
                    <th style="padding: 8px 10px; text-align: left; color: white; font-weight: 600; font-size: 12px;">N° Référence</th>
                    <th style="padding: 8px 10px; text-align: left; color: white; font-weight: 600; font-size: 12px;">Motif</th>
                    <th style="padding: 8px 10px; text-align: center; color: white; font-weight: 600; font-size: 12px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sorties as $s)
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 8px 10px;"><strong>{{ $s->article->nom ?? '-' }}</strong></td>
                    <td style="padding: 8px 10px;">{{ $s->article->categorie->nom ?? '-' }}</td>
                    <td style="padding: 8px 10px;">{{ $s->division->nom ?? '-' }}</td>
                    <td style="padding: 8px 10px; text-align: center;">{{ $s->quantite }}</td>
                    <td style="padding: 8px 10px; text-align: center;">{{ \Carbon\Carbon::parse($s->date_sortie)->format('d/m/Y') }}</td>
                    <td style="padding: 8px 10px;">
                        @if($s->reference)
                            <span class="badge badge-info" style="font-size: 10px;">{{ $s->reference }}</span>
                        @else
                            <span style="color: #94a3b8;">-</span>
                        @endif
                    </td>
                    <td style="padding: 8px 10px; max-width: 150px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        {{ $s->motif ?? '-' }}
                    </td>
                    <td style="padding: 8px 10px; text-align: center;">
                        <div style="display: flex; gap: 5px; justify-content: center;">
                            <button onclick="editSortie({{ $s->id }})" style="background: #3b82f6; color: white; border: none; padding: 4px 8px; border-radius: 4px; cursor: pointer; font-size: 11px;">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form method="POST" action="{{ route('sorties.destroy', $s->id) }}" style="display:inline" onsubmit="return confirm('Supprimer ?')">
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
                    <td colspan="8" style="padding: 30px; text-align: center; color: #64748b;">
                        <i class="fas fa-inbox" style="font-size: 36px;"></i>
                        <p>Aucune sortie trouvée</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Modifier Sortie -->
<div id="modal-edit-sortie" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 10px; width: 500px; max-width: 90%;">
        <form id="editSortieForm" method="POST">
            @csrf
            @method('PUT')
            <div style="padding: 15px; border-bottom: 1px solid #ddd; display: flex; justify-content: space-between;">
                <h3 style="margin: 0;"><i class="fas fa-edit"></i> Modifier sortie</h3>
                <span onclick="closeModal('modal-edit-sortie')" style="font-size: 24px; cursor: pointer;">&times;</span>
            </div>
            <div style="padding: 20px;">
                <input type="hidden" name="sortie_id" id="edit_sortie_id">
                <div style="margin-bottom: 12px;">
                    <label style="font-weight: 600; font-size: 12px;">Article</label>
                    <select name="article_id" id="edit_sortie_article" class="form-control" style="width: 100%; padding: 6px; font-size: 12px;" required>
                        @foreach($articles as $a)
                        <option value="{{ $a->id }}">{{ $a->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="margin-bottom: 12px;">
                    <label style="font-weight: 600; font-size: 12px;">Division</label>
                    <select name="division_id" id="edit_sortie_division" class="form-control" style="width: 100%; padding: 6px; font-size: 12px;" required>
                        @foreach($divisions as $d)
                        <option value="{{ $d->id }}">{{ $d->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display: flex; gap: 10px;">
                    <div style="flex: 1;">
                        <label style="font-weight: 600; font-size: 12px;">Quantité</label>
                        <input type="number" name="quantite" id="edit_sortie_qty" class="form-control" style="width: 100%; padding: 6px; font-size: 12px;" required>
                    </div>
                    <div style="flex: 1;">
                        <label style="font-weight: 600; font-size: 12px;">Date sortie</label>
                        <input type="date" name="date_sortie" id="edit_sortie_date" class="form-control" style="width: 100%; padding: 6px; font-size: 12px;" required>
                    </div>
                </div>
                <div style="margin-top: 12px;">
                    <label style="font-weight: 600; font-size: 12px;">Référence</label>
                    <input type="text" name="reference" id="edit_sortie_ref" class="form-control" style="width: 100%; padding: 6px; font-size: 12px;">
                </div>
                <div style="margin-top: 12px;">
                    <label style="font-weight: 600; font-size: 12px;">Motif</label>
                    <textarea name="motif" id="edit_sortie_motif" class="form-control" style="width: 100%; padding: 6px; font-size: 12px;" rows="2"></textarea>
                </div>
            </div>
            <div style="padding: 15px; border-top: 1px solid #ddd; display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeModal('modal-edit-sortie')" style="background: #6c757d; color: white; border: none; padding: 6px 15px; border-radius: 5px; cursor: pointer;">Annuler</button>
                <button type="submit" style="background: #0A1C3A; color: white; border: none; padding: 6px 15px; border-radius: 5px; cursor: pointer;">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>

<script>
function editSortie(id) {
    fetch(`/sorties/${id}/edit-data`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_sortie_id').value = data.id;
            document.getElementById('edit_sortie_article').value = data.article_id;
            document.getElementById('edit_sortie_division').value = data.division_id;
            document.getElementById('edit_sortie_qty').value = data.quantite;
            document.getElementById('edit_sortie_date').value = data.date_sortie;
            document.getElementById('edit_sortie_ref').value = data.reference || '';
            document.getElementById('edit_sortie_motif').value = data.motif || '';
            document.getElementById('editSortieForm').action = `/sorties/${id}`;
            document.getElementById('modal-edit-sortie').style.display = 'flex';
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Impossible de charger les données de la sortie');
        });
}
function closeModal(id) {
    document.getElementById(id).style.display = 'none';
}

// Vérification stock pour les sorties
const articleSelect = document.getElementById('article_select');
const quantiteInput = document.getElementById('quantite');
const stockAlert = document.getElementById('stock_alert');
const submitBtn = document.getElementById('submit_btn');

function checkStock() {
    const selectedOption = articleSelect.options[articleSelect.selectedIndex];
    const stock = selectedOption ? parseInt(selectedOption.dataset.stock) : 0;
    const quantite = parseInt(quantiteInput.value) || 0;
    
    if (quantite > stock && stock > 0) {
        stockAlert.innerHTML = '⚠️ Quantité dépasse le stock disponible (' + stock + ')';
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.5';
    } else if (stock === 0) {
        stockAlert.innerHTML = '❌ Stock insuffisant pour cet article';
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.5';
    } else {
        stockAlert.innerHTML = '';
        submitBtn.disabled = false;
        submitBtn.style.opacity = '1';
    }
}

if(articleSelect) articleSelect.addEventListener('change', checkStock);
if(quantiteInput) quantiteInput.addEventListener('input', checkStock);
</script>

@endsection