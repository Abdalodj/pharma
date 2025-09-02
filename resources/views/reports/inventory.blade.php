<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport d'Inventaire</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            font-size: 10px;
            color: #333;
        }
        .header, .footer {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
        }
        .header p {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .total-row {
            font-weight: bold;
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Rapport d'Inventaire</h1>
        <p>Généré le: {{ $date }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nom du Produit</th>
                <th>Catégorie</th>
                <th class="text-right">Prix d'Achat</th>
                <th class="text-right">Prix de Vente</th>
                <th class="text-right">Stock Total</th>
                <th class="text-right">Valeur du Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produits as $produit)
                <tr>
                    <td>{{ $produit->nom }}</td>
                    <td>{{ $produit->category->nom ?? 'N/A' }}</td>
                    <td class="text-right">{{ number_format($produit->prix_achat, 0, ',', ' ') }} FCFA</td>
                    <td class="text-right">{{ number_format($produit->prix_vente, 0, ',', ' ') }} FCFA</td>
                    <td class="text-right">{{ $produit->stock_total }}</td>
                    <td class="text-right">{{ number_format($produit->stock_total * $produit->prix_achat, 0, ',', ' ') }} FCFA</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="5">Valeur Totale de l'Inventaire</td>
                <td class="text-right">{{ number_format($totalValue, 0, ',', ' ') }} FCFA</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Pharmacie - Système de Gestion de Stock</p>
    </div>
</body>
</html>
