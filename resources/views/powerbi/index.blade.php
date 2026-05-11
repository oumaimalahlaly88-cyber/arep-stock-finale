@extends('layouts.app')
@section('title', 'Power BI Dashboard')
@section('title-page', 'Dashboard Power BI')
@section('content')

<div class="card">
    <div class="card-header">
        <i class="fas fa-chart-line"></i>
        <span class="card-title">Entrées / Sorties (12 mois)</span>
    </div>
    <div class="card-body">
        <div class="chart-container">
            <canvas id="yearlyChart" style="height: 400px; width: 100%;"></canvas>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-chart-pie"></i>
        <span class="card-title">Stock par catégorie</span>
    </div>
    <div class="card-body">
        <div class="chart-container">
            <canvas id="categoryChart" style="height: 400px; width: 100%;"></canvas>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-table"></i>
        <span class="card-title">Résumé des stocks</span>
    </div>
    <div class="card-body">
        <div class="table-wrapper" style="overflow-x: auto;">
            <table class="data-table" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #0A1C3A;">
                        <th style="padding: 10px; color: white;">ID</th>
                        <th style="padding: 10px; color: white;">Article</th>
                        <th style="padding: 10px; color: white;">Catégorie</th>
                        <th style="padding: 10px; color: white;">Quantité</th>
                        <th style="padding: 10px; color: white;">Stock min</th>
                        <th style="padding: 10px; color: white;">Statut</th>
                    </tr>
                </thead>
                <tbody id="stock-table-body">
                    <tr>
                        <td colspan="6" style="text-align: center;">Chargement des données...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Charger les données au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    chargerStatistiquesAnnuelles();
    chargerStatistiquesCategorie();
    chargerResumeStock();
});

// Fonction pour charger les statistiques annuelles
function chargerStatistiquesAnnuelles() {
    console.log('Chargement des statistiques annuelles...');
    
    fetch('/api/powerbi/yearly')
        .then(response => response.json())
        .then(data => {
            console.log('Données reçues:', data);
            
            const ctx = document.getElementById('yearlyChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [
                        {
                            label: 'Entrées',
                            data: data.entrees,
                            backgroundColor: 'rgba(16, 185, 129, 0.7)',
                            borderColor: '#10b981',
                            borderWidth: 1,
                            borderRadius: 4
                        },
                        {
                            label: 'Sorties',
                            data: data.sorties,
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
                        legend: { 
                            position: 'top',
                            labels: { font: { size: 12 } }
                        },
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
                            title: { 
                                display: true, 
                                text: 'Quantité',
                                font: { size: 12 }
                            },
                            grid: { color: '#e2e8f0' }
                        },
                        x: {
                            title: { 
                                display: true, 
                                text: 'Mois',
                                font: { size: 12 }
                            },
                            ticks: { 
                                maxRotation: 45,
                                minRotation: 45
                            }
                        }
                    }
                }
            });
        })
        .catch(error => {
            console.error('Erreur:', error);
            document.getElementById('yearlyChart').innerHTML = '<div style="text-align:center;color:#ef4444;padding:50px;">Erreur de chargement des données</div>';
        });
}

// Fonction pour charger les statistiques par catégorie
function chargerStatistiquesCategorie() {
    console.log('Chargement des statistiques par catégorie...');
    
    fetch('/api/powerbi/categories')
        .then(response => response.json())
        .then(data => {
            console.log('Données catégories reçues:', data);
            
            if (data.labels && data.labels.length > 0) {
                const ctx = document.getElementById('categoryChart').getContext('2d');
                new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            data: data.values,
                            backgroundColor: ['#1e3a5f', '#C8A951', '#3b82f6', '#f59e0b', '#8b5cf6', '#10b981', '#ef4444', '#ec489a'],
                            borderWidth: 0,
                            hoverOffset: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: { 
                                position: 'right',
                                labels: { font: { size: 11 } }
                            },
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
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            document.getElementById('categoryChart').innerHTML = '<div style="text-align:center;color:#ef4444;padding:50px;">Erreur de chargement</div>';
        });
}

// Fonction pour charger le résumé des stocks
function chargerResumeStock() {
    console.log('Chargement du résumé des stocks...');
    
    fetch('/api/articles-list')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('stock-table-body');
            tbody.innerHTML = '';
            
            if (!data || data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">Aucun article trouvé</td></tr>';
                return;
            }
            
            data.forEach(article => {
                const statut = article.quantite == 0 ? 'Épuisé' : (article.quantite <= article.stock_min ? 'Faible' : 'OK');
                const statutColor = article.quantite == 0 ? '#ef4444' : (article.quantite <= article.stock_min ? '#f59e0b' : '#10b981');
                
                const row = document.createElement('tr');
                row.style.borderBottom = '1px solid #e2e8f0';
                row.innerHTML = `
                    <td style="padding: 10px;">${article.id}</td>
                    <td style="padding: 10px;"><strong>${article.nom}</strong></td>
                    <td style="padding: 10px;">${article.categorie?.nom || '-'}</td>
                    <td style="padding: 10px; text-align: center;">${article.quantite}</td>
                    <td style="padding: 10px; text-align: center;">${article.stock_min}</td>
                    <td style="padding: 10px;"><span style="background: ${statutColor}20; color: ${statutColor}; padding: 3px 10px; border-radius: 20px; font-size: 11px;">${statut}</span></td>
                `;
                tbody.appendChild(row);
            });
        })
        .catch(error => {
            console.error('Erreur:', error);
            document.getElementById('stock-table-body').innerHTML = '<tr><td colspan="6" style="text-align: center;">Erreur de chargement des données</td></tr>';
        });
}
</script>

<style>
.chart-container {
    position: relative;
}
</style>

@endsection