<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport de Mouvements</title>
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
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #3b82f6;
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
            width: 14.28%;
            padding: 15px;
            text-align: center;
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            vertical-align: top;
        }
        .stat-value {
            font-size: 16px;
            font-weight: bold;
            color: #3b82f6;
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
            padding: 6px;
            text-align: left;
            font-size: 8px;
        }
        th {
            background-color: #3b82f6;
            color: white;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .entree {
            background-color: #f0fdf4;
            color: #16a34a;
        }
        .sortie {
            background-color: #fef2f2;
            color: #dc2626;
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
            color: #3b82f6;
            margin: 20px 0 10px 0;
            border-bottom: 1px solid #3b82f6;
            padding-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🔄 RAPPORT DE MOUVEMENTS</h1>
        <p><strong>Période :</strong> {{ $dateDebut->format('d/m/Y') }} au {{ $dateFin->format('d/m/Y') }}</p>
        <p><strong>Type :</strong>
            @if($type === 'tous')
                Tous les mouvements
            @elseif($type === 'entree')
                Entrées uniquement
            @else
                Sorties uniquement
            @endif
        </p>
        <p><strong>Généré le :</strong> {{ $dateGeneration->format('d/m/Y à H:i') }}</p>
        <p><strong>Pharmacie :</strong> Système de Gestion de Stock</p>
    </div>

    <!-- Statistiques -->
    <div class="statistics">
        <div class="stat-box">
            <div class="stat-value">{{ $statistiques['total_mouvements'] }}</div>
            <div class="stat-label">Total Mouvements</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $statistiques['total_entrees'] }}</div>
            <div class="stat-label">Entrées</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $statistiques['total_sorties'] }}</div>
            <div class="stat-label">Sorties</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ number_format($statistiques['valeur_entrees'], 0, ',', ' ') }} €</div>
            <div class="stat-label">Valeur Entrées</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ number_format($statistiques['valeur_sorties'], 0, ',', ' ') }} €</div>
            <div class="stat-label">Valeur Sorties</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $statistiques['quantite_entrees'] }}</div>
            <div class="stat-label">Unités Entrées</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $statistiques['quantite_sorties'] }}</div>
            <div class="stat-label">Unités Sorties</div>
        </div>
    </div>

    <div class="section-title">📋 Détail des Mouvements</div>

    @if($mouvements->count() > 0)
    <table>
        <thead>
            <tr>
                <th>Date/Heure</th>
                <th>Type</th>
                <th>Produit</th>
                <th>N° Lot</th>
                <th class="text-center">Quantité</th>
                <th class="text-right">Prix Unit.</th>
                <th class="text-right">Valeur</th>
                <th>Utilisateur</th>
                <th>Référence</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mouvements as $mouvement)
                @php
                    $classe = $mouvement->type_mouvement === 'entree' ? 'entree' : 'sortie';
                @endphp
                <tr class="{{ $classe }}">
                    <td>{{ $mouvement->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        @if($mouvement->type_mouvement === 'entree')
                            📦 Entrée
                        @else
                            🛒 Sortie
                        @endif
                    </td>
                    <td><strong>{{ $mouvement->lot->produit->nom ?? 'N/A' }}</strong></td>
                    <td>{{ $mouvement->lot->numero_lot ?? 'N/A' }}</td>
                    <td class="text-center">
                        @if($mouvement->type_mouvement === 'entree')
                            +{{ $mouvement->quantite }}
                        @else
                            {{ $mouvement->quantite }}
                        @endif
                    </td>
                    <td class="text-right">{{ number_format((float) $mouvement->prix_unitaire, 2, ',', ' ') }} €</td>
                    <td class="text-right">
                        @if($mouvement->type_mouvement === 'entree')
                            +{{ number_format((float) $mouvement->valeur_totale, 2, ',', ' ') }} €
                        @else
                            {{ number_format((float) $mouvement->valeur_totale, 2, ',', ' ') }} €
                        @endif
                    </td>
                    <td>{{ $mouvement->user->name ?? 'N/A' }}</td>
                    <td>{{ $mouvement->reference_document ?? '-' }}</td>
                    <td>{{ Str::limit($mouvement->notes ?? '-', 20) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #3b82f6; color: white; font-weight: bold;">
                <td colspan="4"><strong>TOTAL PÉRIODE</strong></td>
                <td class="text-center">
                    +{{ $statistiques['quantite_entrees'] }} / {{ $statistiques['quantite_sorties'] }}
                </td>
                <td class="text-right">-</td>
                <td class="text-right">
                    {{ number_format($statistiques['valeur_entrees'] - $statistiques['valeur_sorties'], 2, ',', ' ') }} €
                </td>
                <td colspan="3">Net de la période</td>
            </tr>
        </tfoot>
    </table>
    @else
        <div style="text-align: center; padding: 40px; background-color: #f9fafb; border: 1px solid #e5e7eb;">
            <p style="font-size: 14px; color: #6b7280;">Aucun mouvement trouvé pour cette période</p>
        </div>
    @endif

    @if($mouvements->count() > 0)
    <div class="section-title">📊 Analyse par Produit</div>
    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th class="text-center">Nb Mouvements</th>
                <th class="text-center">Entrées</th>
                <th class="text-center">Sorties</th>
                <th class="text-center">Solde Net</th>
                <th class="text-right">Valeur Totale</th>
            </tr>
        </thead>
        <tbody>
            @php
                $produitsGroupes = $mouvements->groupBy('lot.produit.nom');
            @endphp
            @foreach($produitsGroupes as $nomProduit => $mouvementsProduit)
                @php
                    $entreesProduit = $mouvementsProduit->where('type_mouvement', 'entree');
                    $sortiesProduit = $mouvementsProduit->where('type_mouvement', 'sortie');
                    $soldeNet = $entreesProduit->sum('quantite') + $sortiesProduit->sum('quantite');
                    $valeurTotale = $entreesProduit->sum('valeur_totale') + abs($sortiesProduit->sum('valeur_totale'));
                @endphp
                <tr>
                    <td><strong>{{ $nomProduit ?: 'Produit inconnu' }}</strong></td>
                    <td class="text-center">{{ $mouvementsProduit->count() }}</td>
                    <td class="text-center">{{ $entreesProduit->sum('quantite') }}</td>
                    <td class="text-center">{{ abs($sortiesProduit->sum('quantite')) }}</td>
                    <td class="text-center">
                        @if($soldeNet > 0)
                            <span class="entree">+{{ $soldeNet }}</span>
                        @elseif($soldeNet < 0)
                            <span class="sortie">{{ $soldeNet }}</span>
                        @else
                            {{ $soldeNet }}
                        @endif
                    </td>
                    <td class="text-right">{{ number_format($valeurTotale, 2, ',', ' ') }} €</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-title">👥 Analyse par Utilisateur</div>
    <table>
        <thead>
            <tr>
                <th>Utilisateur</th>
                <th class="text-center">Nb Mouvements</th>
                <th class="text-center">Entrées</th>
                <th class="text-center">Sorties</th>
                <th class="text-right">Valeur Traitée</th>
                <th class="text-center">% Activité</th>
            </tr>
        </thead>
        <tbody>
            @php
                $utilisateursGroupes = $mouvements->groupBy('user.name');
            @endphp
            @foreach($utilisateursGroupes as $nomUtilisateur => $mouvementsUtilisateur)
                @php
                    $entreesUtilisateur = $mouvementsUtilisateur->where('type_mouvement', 'entree');
                    $sortiesUtilisateur = $mouvementsUtilisateur->where('type_mouvement', 'sortie');
                    $valeurTraitee = $entreesUtilisateur->sum('valeur_totale') + abs($sortiesUtilisateur->sum('valeur_totale'));
                    $pourcentageActivite = $statistiques['total_mouvements'] > 0 ?
                        ($mouvementsUtilisateur->count() / $statistiques['total_mouvements']) * 100 : 0;
                @endphp
                <tr>
                    <td><strong>{{ $nomUtilisateur ?: 'Utilisateur inconnu' }}</strong></td>
                    <td class="text-center">{{ $mouvementsUtilisateur->count() }}</td>
                    <td class="text-center">{{ $entreesUtilisateur->count() }}</td>
                    <td class="text-center">{{ $sortiesUtilisateur->count() }}</td>
                    <td class="text-right">{{ number_format($valeurTraitee, 2, ',', ' ') }} €</td>
                    <td class="text-center">{{ number_format($pourcentageActivite, 1) }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-title">📅 Répartition Temporelle</div>
    <table>
        <thead>
            <tr>
                <th>Période</th>
                <th class="text-center">Mouvements</th>
                <th class="text-center">Entrées</th>
                <th class="text-center">Sorties</th>
                <th class="text-right">Valeur Nette</th>
            </tr>
        </thead>
        <tbody>
            @php
                $mouvementsParJour = $mouvements->groupBy(function($item) {
                    return $item->created_at->format('Y-m-d');
                });
            @endphp
            @foreach($mouvementsParJour as $date => $mouvementsJour)
                @php
                    $entreesJour = $mouvementsJour->where('type_mouvement', 'entree');
                    $sortiesJour = $mouvementsJour->where('type_mouvement', 'sortie');
                    $valeurNette = $entreesJour->sum('valeur_totale') + $sortiesJour->sum('valeur_totale');
                @endphp
                <tr>
                    <td>{{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</td>
                    <td class="text-center">{{ $mouvementsJour->count() }}</td>
                    <td class="text-center">{{ $entreesJour->count() }}</td>
                    <td class="text-center">{{ $sortiesJour->count() }}</td>
                    <td class="text-right">{{ number_format($valeurNette, 2, ',', ' ') }} €</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <div class="footer">
        <p><strong>Pharmacie - Système de Gestion de Stock</strong></p>
        <p>Rapport de mouvements généré automatiquement le {{ $dateGeneration->format('d/m/Y à H:i:s') }}</p>
        <p>📋 Traçabilité complète des opérations de stock</p>
    </div>
</body>
</html>
