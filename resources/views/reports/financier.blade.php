<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport Financier</title>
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
            border-bottom: 2px solid #16a34a;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #16a34a;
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
            width: 12.5%;
            padding: 15px;
            text-align: center;
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            vertical-align: top;
        }
        .stat-value {
            font-size: 16px;
            font-weight: bold;
            color: #16a34a;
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
            background-color: #16a34a;
            color: white;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .positive {
            color: #16a34a;
            font-weight: bold;
        }
        .negative {
            color: #dc2626;
            font-weight: bold;
        }
        .neutral {
            color: #666;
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
            color: #16a34a;
            margin: 20px 0 10px 0;
            border-bottom: 1px solid #16a34a;
            padding-bottom: 5px;
        }
        .highlight-box {
            background-color: #f0fdf4;
            border: 1px solid #16a34a;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>💰 RAPPORT FINANCIER</h1>
        <p><strong>Période :</strong> {{ $dateDebut->format('d/m/Y') }} au {{ $dateFin->format('d/m/Y') }}</p>
        <p><strong>Généré le :</strong> {{ $dateGeneration->format('d/m/Y à H:i') }}</p>
        <p><strong>Pharmacie :</strong> Système de Gestion de Stock</p>
    </div>

    <!-- Statistiques principales -->
    <div class="statistics">
        <div class="stat-box">
            <div class="stat-value">{{ number_format($statistiques['ca_total'], 0, ',', ' ') }} €</div>
            <div class="stat-label">Chiffre d'Affaires</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ number_format($statistiques['cout_achats'], 0, ',', ' ') }} €</div>
            <div class="stat-label">Coût des Achats</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ number_format($statistiques['marge_brute'], 0, ',', ' ') }} €</div>
            <div class="stat-label">Marge Brute</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">
                @php
                    $tauxMarge = $statistiques['ca_total'] > 0 ? 
                        ($statistiques['marge_brute'] / $statistiques['ca_total']) * 100 : 0;
                @endphp
                {{ number_format($tauxMarge, 1) }}%
            </div>
            <div class="stat-label">Taux de Marge</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $statistiques['nombre_entrees'] }}</div>
            <div class="stat-label">Réceptions</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $statistiques['nombre_sorties'] }}</div>
            <div class="stat-label">Ventes</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $statistiques['quantite_entree'] }}</div>
            <div class="stat-label">Unités Achetées</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $statistiques['quantite_sortie'] }}</div>
            <div class="stat-label">Unités Vendues</div>
        </div>
    </div>

    <!-- Résumé exécutif -->
    <div class="highlight-box">
        <h3 style="margin: 0 0 10px 0; color: #16a34a;">📊 Résumé Exécutif</h3>
        <p style="margin: 5px 0;">
            <strong>Performance financière :</strong>
            @if($tauxMarge >= 30)
                🟢 Excellente rentabilité ({{ number_format($tauxMarge, 1) }}% de marge)
            @elseif($tauxMarge >= 20)
                🟡 Rentabilité correcte ({{ number_format($tauxMarge, 1) }}% de marge)
            @else
                🔴 Rentabilité faible ({{ number_format($tauxMarge, 1) }}% de marge)
            @endif
        </p>
        <p style="margin: 5px 0;">
            <strong>Rotation des stocks :</strong>
            @php
                $rotation = $statistiques['nombre_entrees'] > 0 ? 
                    $statistiques['nombre_sorties'] / $statistiques['nombre_entrees'] : 0;
            @endphp
            {{ number_format($rotation, 2) }} ({{ $statistiques['nombre_sorties'] }} sorties / {{ $statistiques['nombre_entrees'] }} entrées)
        </p>
        <p style="margin: 5px 0;">
            <strong>Volume d'activité :</strong>
            {{ $statistiques['nombre_sorties'] }} transactions de vente pour {{ number_format($statistiques['quantite_sortie']) }} unités
        </p>
    </div>

    @if($evolutionQuotidienne->count() > 0)
    <div class="section-title">📈 Évolution Quotidienne</div>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th class="text-right">Entrées (€)</th>
                <th class="text-right">Sorties (€)</th>
                <th class="text-right">Solde Net (€)</th>
                <th class="text-center">Tendance</th>
            </tr>
        </thead>
        <tbody>
            @foreach($evolutionQuotidienne as $jour)
                @php
                    $classe = $jour['net'] > 0 ? 'positive' : ($jour['net'] < 0 ? 'negative' : 'neutral');
                @endphp
                <tr>
                    <td>{{ \Carbon\Carbon::parse($jour['date'])->format('d/m/Y') }}</td>
                    <td class="text-right">{{ number_format($jour['entrees'], 2, ',', ' ') }}</td>
                    <td class="text-right">{{ number_format($jour['sorties'], 2, ',', ' ') }}</td>
                    <td class="text-right {{ $classe }}">{{ number_format($jour['net'], 2, ',', ' ') }}</td>
                    <td class="text-center">
                        @if($jour['net'] > 0)
                            ⬆️ Positif
                        @elseif($jour['net'] < 0)
                            ⬇️ Négatif
                        @else
                            ➡️ Neutre
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #16a34a; color: white; font-weight: bold;">
                <td><strong>TOTAL PÉRIODE</strong></td>
                <td class="text-right">{{ number_format($statistiques['cout_achats'], 2, ',', ' ') }}</td>
                <td class="text-right">{{ number_format($statistiques['ca_total'], 2, ',', ' ') }}</td>
                <td class="text-right">{{ number_format($statistiques['marge_brute'], 2, ',', ' ') }}</td>
                <td class="text-center">
                    @if($statistiques['marge_brute'] > 0)
                        ⬆️ 
                    @else
                        ⬇️
                    @endif
                </td>
            </tr>
        </tfoot>
    </table>
    @endif

    <div class="section-title">📊 Analyse par Type de Mouvement</div>
    <table>
        <thead>
            <tr>
                <th>Type de Mouvement</th>
                <th class="text-center">Nombre</th>
                <th class="text-center">Quantité Totale</th>
                <th class="text-right">Valeur Totale (€)</th>
                <th class="text-right">Valeur Moyenne (€)</th>
                <th class="text-center">% du Total</th>
            </tr>
        </thead>
        <tbody>
            @php
                $entrees = $mouvements->where('type_mouvement', 'entree');
                $sorties = $mouvements->where('type_mouvement', 'sortie');
                $totalValeur = $statistiques['cout_achats'] + $statistiques['ca_total'];
            @endphp
            <tr>
                <td><strong>📦 Entrées (Achats)</strong></td>
                <td class="text-center">{{ $entrees->count() }}</td>
                <td class="text-center">{{ $entrees->sum('quantite') }}</td>
                <td class="text-right">{{ number_format($entrees->sum('valeur_totale'), 2, ',', ' ') }}</td>
                <td class="text-right">
                    {{ $entrees->count() > 0 ? number_format($entrees->sum('valeur_totale') / $entrees->count(), 2, ',', ' ') : '0,00' }}
                </td>
                <td class="text-center">
                    {{ $totalValeur > 0 ? number_format(($entrees->sum('valeur_totale') / $totalValeur) * 100, 1) : 0 }}%
                </td>
            </tr>
            <tr>
                <td><strong>🛒 Sorties (Ventes)</strong></td>
                <td class="text-center">{{ $sorties->count() }}</td>
                <td class="text-center">{{ abs($sorties->sum('quantite')) }}</td>
                <td class="text-right">{{ number_format(abs($sorties->sum('valeur_totale')), 2, ',', ' ') }}</td>
                <td class="text-right">
                    {{ $sorties->count() > 0 ? number_format(abs($sorties->sum('valeur_totale')) / $sorties->count(), 2, ',', ' ') : '0,00' }}
                </td>
                <td class="text-center">
                    {{ $totalValeur > 0 ? number_format((abs($sorties->sum('valeur_totale')) / $totalValeur) * 100, 1) : 0 }}%
                </td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">🎯 Indicateurs de Performance</div>
    <table>
        <thead>
            <tr>
                <th>Indicateur</th>
                <th class="text-center">Valeur</th>
                <th class="text-center">Objectif</th>
                <th class="text-center">Statut</th>
                <th>Commentaire</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Taux de marge brute</strong></td>
                <td class="text-center">{{ number_format($tauxMarge, 2) }}%</td>
                <td class="text-center">≥ 25%</td>
                <td class="text-center">
                    @if($tauxMarge >= 25)
                        ✅ 
                    @else
                        ❌
                    @endif
                </td>
                <td>
                    @if($tauxMarge >= 30)
                        Excellente performance
                    @elseif($tauxMarge >= 25)
                        Performance satisfaisante
                    @elseif($tauxMarge >= 15)
                        Performance acceptable
                    @else
                        Performance insuffisante
                    @endif
                </td>
            </tr>
            <tr>
                <td><strong>Ticket moyen</strong></td>
                <td class="text-center">
                    {{ $statistiques['nombre_sorties'] > 0 ? number_format($statistiques['ca_total'] / $statistiques['nombre_sorties'], 2, ',', ' ') : '0,00' }} €
                </td>
                <td class="text-center">≥ 50 €</td>
                <td class="text-center">
                    @php
                        $ticketMoyen = $statistiques['nombre_sorties'] > 0 ? $statistiques['ca_total'] / $statistiques['nombre_sorties'] : 0;
                    @endphp
                    @if($ticketMoyen >= 50)
                        ✅
                    @else
                        ❌
                    @endif
                </td>
                <td>
                    @if($ticketMoyen >= 100)
                        Excellent panier moyen
                    @elseif($ticketMoyen >= 50)
                        Panier moyen satisfaisant
                    @else
                        Panier moyen à améliorer
                    @endif
                </td>
            </tr>
            <tr>
                <td><strong>Taux de rotation</strong></td>
                <td class="text-center">{{ number_format($rotation, 2) }}</td>
                <td class="text-center">≥ 1.0</td>
                <td class="text-center">
                    @if($rotation >= 1)
                        ✅
                    @else
                        ❌
                    @endif
                </td>
                <td>
                    @if($rotation >= 1.5)
                        Très bonne rotation
                    @elseif($rotation >= 1)
                        Rotation correcte
                    @else
                        Rotation insuffisante
                    @endif
                </td>
            </tr>
            <tr>
                <td><strong>Efficacité opérationnelle</strong></td>
                <td class="text-center">
                    @php
                        $efficacite = $statistiques['quantite_entree'] > 0 ? 
                            ($statistiques['quantite_sortie'] / $statistiques['quantite_entree']) * 100 : 0;
                    @endphp
                    {{ number_format($efficacite, 1) }}%
                </td>
                <td class="text-center">≥ 80%</td>
                <td class="text-center">
                    @if($efficacite >= 80)
                        ✅
                    @else
                        ❌
                    @endif
                </td>
                <td>Ratio quantités vendues / achetées</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">📝 Recommandations</div>
    <div style="padding: 15px; background-color: #fafafa; border-left: 4px solid #16a34a;">
        @if($tauxMarge < 20)
            <p><strong>🔴 Marge insuffisante :</strong> Revoir la politique de prix ou négocier avec les fournisseurs</p>
        @endif
        
        @if($rotation < 1)
            <p><strong>🟡 Rotation lente :</strong> Optimiser les commandes et réduire les surstocks</p>
        @endif
        
        @if($ticketMoyen < 50)
            <p><strong>🟡 Panier faible :</strong> Développer les ventes croisées et la montée en gamme</p>
        @endif
        
        @if($tauxMarge >= 25 && $rotation >= 1 && $ticketMoyen >= 50)
            <p><strong>🟢 Performance globale :</strong> Excellents résultats, maintenir cette dynamique</p>
        @endif
        
        <p><strong>📈 Tendance :</strong> 
            @if($statistiques['marge_brute'] > 0)
                Période bénéficiaire avec {{ number_format($statistiques['marge_brute'], 0, ',', ' ') }} € de marge brute
            @else
                Période déficitaire, analyser les causes
            @endif
        </p>
    </div>

    <div class="footer">
        <p><strong>Pharmacie - Système de Gestion de Stock</strong></p>
        <p>Rapport financier généré automatiquement le {{ $dateGeneration->format('d/m/Y à H:i:s') }}</p>
        <p>💼 Document confidentiel - Usage interne exclusivement</p>
    </div>
</body>
</html>
