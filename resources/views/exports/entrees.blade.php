<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Liste des entrées</title>
    <style>
        @page {
            margin: 1cm;
            size: A4;
        }
        
        body {
            font-family: 'Georgia', 'Times New Roman', serif;
            font-size: 10px;
            margin: 0;
            padding: 0;
        }
        
        .pdf-header {
            text-align: center;
            margin-bottom: 10px;
            padding-top: 5px;
        }
        
        .pdf-header img {
            max-width: 100%;
            width: 100%;
            height: auto;
            display: inline-block;
        }
        
        .pdf-title {
            text-align: center;
            font-size: 18px;
            font-weight: 800;
            color: #0a2b5e;
            margin: 15px 0 10px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-family: 'Georgia', 'Times New Roman', serif;
        }
        
        .ref-box {
            text-align: center;
            margin: 8px 0 5px 0;
            padding: 6px;
            background-color: #f5f5f0;
            border-radius: 4px;
        }
        
        .ref-label {
            font-size: 10px;
            font-weight: 600;
            color: #0a2b5e;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-family: 'Georgia', 'Times New Roman', serif;
        }
        
        .ref-number {
            font-size: 13px;
            font-weight: 800;
            color: #0a2b5e;
            letter-spacing: 0.5px;
            font-family: 'Georgia', 'Times New Roman', serif;
        }
        
        .generated-date {
            text-align: center;
            margin-bottom: 12px;
            padding-bottom: 5px;
            border-bottom: 1px dashed #ccc;
        }
        
        .date-label {
            font-size: 9px;
            font-weight: 600;
            color: #555;
            text-transform: uppercase;
            font-family: 'Georgia', 'Times New Roman', serif;
        }
        
        .date-value {
            font-size: 12px;
            font-weight: 700;
            color: #0a2b5e;
            font-family: 'Georgia', 'Times New Roman', serif;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px 6px;
            text-align: left;
        }
        
        th {
            background-color: #0a2b5e;
            color: white;
            font-size: 9px;
            font-weight: 700;
            font-family: 'Georgia', 'Times New Roman', serif;
        }
        
        td {
            font-family: 'Georgia', 'Times New Roman', serif;
            font-size: 9px;
        }
        
        .footer {
            margin-top: 15px;
            text-align: center;
            font-size: 8px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 8px;
            font-family: 'Georgia', 'Times New Roman', serif;
        }
    </style>
</head>
<body>

<div class="pdf-header">
    <img src="{{ public_path('images/AREP.png') }}" alt="AREP Logo">
</div>

<div class="pdf-title">
    Liste des entrées
</div>

<div class="ref-box">
    <span class="ref-label">N° RÉFÉRENCE : </span>
    <span class="ref-number">{{ 'ENT-' . date('Ymd') . '-' . rand(1000, 9999) }}</span>
</div>

<div class="generated-date">
    <span class="date-label">GÉNÉRÉ LE : </span>
    <span class="date-value">{{ $date }}</span>
</div>

<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Article</th>
            <th>Fournisseur</th>
            <th>Quantité</th>
            <th>Prix unitaire</th>
            <th>Bon commande</th>
            <th>Motif</th>
        </tr>
    </thead>
    <tbody>
        @foreach($entrees as $e)
        <tr>
            <td>{{ \Carbon\Carbon::parse($e->date_reception)->format('d/m/Y') }}</td>
            <td>{{ $e->article->nom }}</td>
            <td>{{ $e->fournisseur->nom }}</td>
            <td>{{ $e->quantite }}</td>
            <td>{{ number_format($e->prix_unitaire, 2) }} MAD</td>
            <td>{{ $e->bon_commande ?? '-' }}</td>
            <td>{{ $e->motif ?? '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    <p>AREP Stock - Tous droits réservés</p>
</div>

</body>
</html>