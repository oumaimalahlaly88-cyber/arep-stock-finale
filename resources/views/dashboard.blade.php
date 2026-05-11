@extends('layouts.app')
@section('title', 'Dashboard')
@section('title-page', 'Tableau de bord')
@section('content')

<!-- Statistiques -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value">{{ $totalArticles }}</div>
        <div class="stat-label">Articles</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $totalStock }}</div>
        <div class="stat-label">Unités en stock</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color: #f59e0b;">{{ $stockFaible }}</div>
        <div class="stat-label">Stock faible</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $totalEntrees }}</div>
        <div class="stat-label">Entrées</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $totalSorties }}</div>
        <div class="stat-label">Sorties</div>
    </div>
    <div class="stat-card">
        <div class="stat-value">{{ $totalFournisseurs }}</div>
        <div class="stat-label">Fournisseurs</div>
    </div>
</div>

<!-- Dernières entrées et sorties -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
    <div class="card">
        <div class="card-header">
            <i class="fas fa-arrow-down" style="color: #10b981;"></i>
            <span class="card-title">Dernières entrées</span>
        </div>
        <div class="card-body">
            @forelse($recentEntrees as $e)
            <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #e2e8f0;">
                <span><strong>{{ $e->article->nom ?? '-' }}</strong></span>
                <span style="color: #10b981;">+{{ $e->quantite }}</span>
                <span style="font-size: 12px; color: #64748b;">{{ \Carbon\Carbon::parse($e->date_reception)->format('d/m/Y') }}</span>
            </div>
            @empty
            <div style="text-align: center; color: #64748b;">Aucune entrée récente</div>
            @endforelse
            <div style="margin-top: 10px;">
                <a href="{{ route('entrees.index') }}" style="color: #1e3a5f;">Voir toutes →</a>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <i class="fas fa-arrow-up" style="color: #ef4444;"></i>
            <span class="card-title">Dernières sorties</span>
        </div>
        <div class="card-body">
            @forelse($recentSorties as $s)
            <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #e2e8f0;">
                <span><strong>{{ $s->article->nom ?? '-' }}</strong></span>
                <span style="color: #ef4444;">-{{ $s->quantite }}</span>
                <span style="font-size: 12px; color: #64748b;">{{ \Carbon\Carbon::parse($s->date_sortie)->format('d/m/Y') }}</span>
            </div>
            @empty
            <div style="text-align: center; color: #64748b;">Aucune sortie récente</div>
            @endforelse
            <div style="margin-top: 10px;">
                <a href="{{ route('sorties.index') }}" style="color: #1e3a5f;">Voir toutes →</a>
            </div>
        </div>
    </div>
</div>

<!-- Graphiques Chart.js -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
    <div class="card">
        <div class="card-header">
            <i class="fas fa-chart-line"></i>
            <span class="card-title">Entrées / Sorties (7 derniers jours)</span>
        </div>
        <div class="card-body">
            <canvas id="stockChart" style="height: 300px; width: 100%;"></canvas>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <i class="fas fa-chart-pie"></i>
            <span class="card-title">Stock par catégorie</span>
        </div>
        <div class="card-body">
            <canvas id="categoryChart" style="height: 300px; width: 100%;"></canvas>
        </div>
    </div>
</div>

<!-- Alertes stock -->
<div class="card">
    <div class="card-header" style="background: #fef3c7;">
        <i class="fas fa-exclamation-triangle" style="color: #f59e0b;"></i>
        <span class="card-title">Alertes stock faible</span>
        <span class="badge badge-warning">{{ $alertArticles->count() }}</span>
    </div>
    <div class="card-body">
        @forelse($alertArticles as $a)
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #e2e8f0;">
            <div>
                <strong>{{ $a->nom }}</strong>
                <span style="font-size: 11px; color: #64748b; margin-left: 10px;">{{ $a->categorie->nom ?? '-' }}</span>
            </div>
            <div>
                @if($a->quantite == 0)
                    <span class="badge badge-danger">ÉPUISÉ</span>
                @else
                    <span class="badge badge-warning">Stock: {{ $a->quantite }}</span>
                @endif
            </div>
        </div>
        @empty
        <div style="text-align: center; color: #64748b; padding: 20px;">
            <i class="fas fa-check-circle" style="color: #10b981; font-size: 24px;"></i>
            <p>Tous les stocks sont suffisants</p>
        </div>
        @endforelse
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Graphique 1: Entrées et Sorties (7 derniers jours)
    const ctx1 = document.getElementById('stockChart').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [
                {
                    label: 'Entrées',
                    data: @json($chartEntrees),
                    backgroundColor: 'rgba(16, 185, 129, 0.7)',
                    borderColor: '#10b981',
                    borderWidth: 1,
                    borderRadius: 4
                },
                {
                    label: 'Sorties',
                    data: @json($chartSorties),
                    backgroundColor: 'rgba(239, 68, 68, 0.7)',
                    borderColor: '#ef4444',
                    borderWidth: 1,
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { position: 'top' },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.raw + ' unités';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Quantité' }
                },
                x: {
                    title: { display: true, text: 'Date' },
                    ticks: { maxRotation: 45, minRotation: 45 }
                }
            }
        }
    });
    
    // Graphique 2: Stock par catégorie (Camembert)
    const ctx2 = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctx2, {
        type: 'pie',
        data: {
            labels: @json($chartCategoriesLabels),
            datasets: [{
                data: @json($chartCategoriesValues),
                backgroundColor: ['#1e3a5f', '#C8A951', '#3b82f6', '#f59e0b', '#8b5cf6', '#10b981', '#ef4444'],
                borderWidth: 0,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { position: 'right' },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.raw || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                            return `${label}: ${value} unités (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
});
</script>

@endsection