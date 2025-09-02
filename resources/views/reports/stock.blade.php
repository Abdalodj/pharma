<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport de Stock</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            font-size: 10px;
            color: #333;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #2563eb;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .statistics {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        .stat-box {
            display: table-cell;
            width: 20%;
            padding: 15px;
            text-align: center;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            vertical-align: top;
        }
        .stat-value {
            font-size: 18px;
            font-weight: bold;
            color: #2563eb;
        }
        .stat-label {
            font-size: 9px;
            color: #666;
            margin-top: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 9px;
        }
        th {
            background-color: #2563eb;
            color: white;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .alert-stock {
            background-color: #fef2f2;
            color: #dc2626;
        }
        .low-stock {
            background-color: #fffbeb;
            color: #d97706;
        }
        .good-stock {
            background-color: #f0fdf4;
            color: #16a34a;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            font-size: 8px;
            color: #666;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #2563eb;
            margin: 20px 0 10px 0;
            border-bottom: 1px solid #2563eb;
            padding-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📊 RAPPORT DE STOCK DÉTAILLÉ</h1>
        <p><strong>Période :</strong> {{ $dateDebut->format('d/m/Y') }} au {{ $dateFin->format('d/m/Y') }}</p>
        <p><strong>Généré le :</strong> {{ $dateGeneration->format('d/m/Y à H:i') }}</p>
        <p><strong>Pharmacie :</strong> Système de Gestion de Stock</p>
    </div>

    <!-- Statistiques globales -->
    <div class="statistics">
        <div class="stat-box">
            <div class="stat-value">{{ $statistiques['total_produits'] }}</div>
            <div class="stat-label">Total Produits</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $statistiques['produits_en_stock'] }}</div>
            <div class="stat-label">En Stock</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $statistiques['produits_sous_seuil'] }}</div>
            <div class="stat-label">Sous Seuil</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ number_format($statistiques['valeur_totale'], 0, ',', ' ') }} €</div>
            <div class="stat-label">Valeur Stock (Achat)</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ number_format($statistiques['valeur_vente'], 0, ',', ' ') }} €</div>
            <div class="stat-label">Valeur Stock (Vente)</div>
        </div>
    </div>

    <div class="section-title">📋 Détail par Produit</div>

    <table>
        <thead>
            <tr>
                <th>Nom du Produit</th>
                <th>Catégorie</th>
                <th class="text-center">Stock Actuel</th>
                <th class="text-center">Seuil Min.</th>
                <th class="text-center">Statut</th>
                <th class="text-right">Prix Achat</th>
                <th class="text-right">Prix Vente</th>
                <th class="text-right">Valeur Stock</th>
                <th class="text-center">Lots Actifs</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produits as $produit)
                @php
                    $statusClass = '';
                    $statusText = '';
                    if ($produit->stock_total == 0) {
                        $statusClass = 'alert-stock';
                        $statusText = '🔴 Rupture';
                    } elseif ($produit->stock_total <= $produit->seuil_minimum) {
                        $statusClass = 'low-stock';
                        $statusText = '🟡 Faible';
                    } else {
                        $statusClass = 'good-stock';
                        $statusText = '🟢 Correct';
                    }
                @endphp
                <tr class="{{ $statusClass }}">
                    <td><strong>{{ $produit->nom }}</strong></td>
                    <td>{{ $produit->category->nom ?? 'N/A' }}</td>
                    <td class="text-center"><strong>{{ $produit->stock_total }}</strong></td>
                    <td class="text-center">{{ $produit->seuil_minimum }}</td>
                    <td class="text-center">{{ $statusText }}</td>
                    <td class="text-right">{{ number_format($produit->prix_achat, 2, ',', ' ') }} €</td>
                    <td class="text-right">{{ number_format($produit->prix_vente, 2, ',', ' ') }} €</td>
                    <td class="text-right"><strong>{{ number_format($produit->stock_total * $produit->prix_achat, 2, ',', ' ') }} €</strong></td>
                    <td class="text-center">{{ $produit->lots->count() }}</td>
                </tr>

                @if($produit->lots->count() > 0)
                    @foreach($produit->lots as $lot)
                        <tr style="background-color: #f9fafb; font-size: 8px;">
                            <td style="padding-left: 20px;">
                                └ Lot #{{ $lot->numero_lot }}
                            </td>
                            <td>{{ $lot->date_peremption->format('d/m/Y') }}</td>
                            <td class="text-center">{{ $lot->quantite_actuelle }}</td>
                            <td>-</td>
                            <td class="text-center">
                                @if($lot->date_peremption->isPast())
                                    🔴 Expiré
                                @elseif($lot->date_peremption->diffInDays() <= 30)
                                    🟡 J-{{ $lot->date_peremption->diffInDays() }}
                                @else
                                    🟢 Valide
                                @endif
                            </td>
                            <td>-</td>
                            <td>-</td>
                            <td class="text-right">{{ number_format($lot->quantite_actuelle * $produit->prix_achat, 2, ',', ' ') }} €</td>
                            <td>-</td>
                        </tr>
                    @endforeach
                @endif
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #2563eb; color: white; font-weight: bold;">
                <td colspan="7" class="text-right"><strong>TOTAL GÉNÉRAL</strong></td>
                <td class="text-right"><strong>{{ number_format($statistiques['valeur_totale'], 2, ',', ' ') }} €</strong></td>
                <td class="text-center">{{ $produits->sum(fn($p) => $p->lots->count()) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="section-title">📊 Analyse par Catégorie</div>

    <table>
        <thead>
            <tr>
                <th>Catégorie</th>
                <th class="text-center">Nb Produits</th>
                <th class="text-center">Stock Total</th>
                <th class="text-right">Valeur Totale</th>
                <th class="text-center">% du Stock</th>
            </tr>
        </thead>
        <tbody>
            @php
                $categories = $produits->groupBy('category.nom');
            @endphp
            @foreach($categories as $categorieName => $produitsCategorie)
                @php
                    $stockCategorie = $produitsCategorie->sum('stock_total');
                    $valeurCategorie = $produitsCategorie->sum(fn($p) => $p->stock_total * $p->prix_achat);
                    $pourcentage = $statistiques['valeur_totale'] > 0 ? ($valeurCategorie / $statistiques['valeur_totale']) * 100 : 0;
                @endphp
                <tr>
                    <td><strong>{{ $categorieName ?: 'Sans catégorie' }}</strong></td>
                    <td class="text-center">{{ $produitsCategorie->count() }}</td>
                    <td class="text-center">{{ $stockCategorie }}</td>
                    <td class="text-right">{{ number_format($valeurCategorie, 2, ',', ' ') }} €</td>
                    <td class="text-center">{{ number_format($pourcentage, 1) }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p><strong>Pharmacie - Système de Gestion de Stock</strong></p>
        <p>Rapport généré automatiquement le {{ $dateGeneration->format('d/m/Y à H:i:s') }}</p>
        <p>Ce document contient des informations confidentielles - Usage interne uniquement</p>
    </div>
</body>
</html>
