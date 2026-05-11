<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Catalogue des articles</title>
    <style>
        @page {
            margin: 1cm;
            size: A4;
        }
        
        body {
            font-family: 'Georgia', 'Times New Roman', serif;
            font-size: 11px;
            margin: 0;
            padding: 0;
        }
        
        /* En-tête PDF avec image centrée et grande */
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
            font-size: 10px;
            font-weight: 700;
            font-family: 'Georgia', 'Times New Roman', serif;
        }
        
        td {
            font-family: 'Georgia', 'Times New Roman', serif;
            font-size: 10px;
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
        
        .badge-danger {
            background: #fee2e2;
            color: #dc2626;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: 600;
        }
        
        .badge-warning {
            background: #fef3c7;
            color: #d97706;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: 600;
        }
        
        .badge-success {
            background: #d1fae5;
            color: #059669;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<!-- En-tête PDF avec image pleine largeur -->
<div class="pdf-header">
    <img src="{{ public_path('images/AREP.png') }}" alt="AREP Logo">
</div>

<div class="pdf-title">
    Catalogue des articles
</div>

<div class="ref-box">
    <span class="ref-label">N° RÉFÉRENCE : </span>
    <span class="ref-number">{{ 'CAT-' . date('Ymd') . '-' . rand(1000, 9999) }}</span>
</div>

<div class="generated-date">
    <span class="date-label">GÉNÉRÉ LE : </span>
    <span class="date-value">{{ $date }}</span>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Catégorie</th>
            <th>Quantité</th>
            <th>Stock min</th>
            <th>Unité</th>
            <th>Statut</th>
        </tr>
    </thead>
    <tbody>
        @foreach($articles as $a)
        <tr>
            <td>{{ $a->id }}</td>
            <td>{{ $a->nom }}</td>
            <td>{{ $a->categorie->nom }}</td>
            <td>{{ $a->quantite }}</td>
            <td>{{ $a->stock_min }}</td>
            <td>{{ $a->unite }}</td>
            <td>
                @if($a->quantite == 0)
                    <span class="badge-danger">ÉPUISÉ</span>
                @elseif($a->quantite <= $a->stock_min)
                    <span class="badge-warning">Faible</span>
                @else
                    <span class="badge-success">OK</span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    <p>AREP Stock - Tous droits réservés</p>
</div>

</body>
</html>