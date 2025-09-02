<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport de Péremption</title>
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
            border-bottom: 2px solid #dc2626;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #dc2626;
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
            width: 16.66%;
            padding: 15px;
            text-align: center;
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            vertical-align: top;
        }
        .stat-value {
            font-size: 18px;
            font-weight: bold;
            color: #dc2626;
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
            background-color: #dc2626;
            color: white;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .expired {
            background-color: #fef2f2;
            color: #dc2626;
        }
        .warning {
            background-color: #fffbeb;
            color: #d97706;
        }
        .caution {
            background-color: #fefce8;
            color: #ca8a04;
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
            color: #dc2626;
            margin: 20px 0 10px 0;
            border-bottom: 1px solid #dc2626;
            padding-bottom: 5px;
        }
        .urgence-high { background-color: #fef2f2; }
        .urgence-medium { background-color: #fffbeb; }
        .urgence-low { background-color: #fefce8; }
    </style>
</head>
<body>
    <div class="header">
        <h1>⏰ RAPPORT DE PÉREMPTION</h1>
        <p><strong>Période :</strong> {{ $dateDebut->format('d/m/Y') }} au {{ $dateFin->format('d/m/Y') }}</p>
        <p><strong>Généré le :</strong> {{ $dateGeneration->format('d/m/Y à H:i') }}</p>
        <p><strong>Pharmacie :</strong> Système de Gestion de Stock</p>
    </div>

    <!-- Statistiques globales -->
    <div class="statistics">
        <div class="stat-box">
            <div class="stat-value">{{ $statistiques['lots_expires'] }}</div>
            <div class="stat-label">Lots Expirés</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $statistiques['lots_prochaine_expiration'] }}</div>
            <div class="stat-label">Proche Expiration</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $statistiques['bordereaux_crees'] }}</div>
            <div class="stat-label">Bordereaux Créés</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $statistiques['bordereaux_executes'] }}</div>
            <div class="stat-label">Bordereaux Exécutés</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ number_format($statistiques['valeur_perdue'], 0, ',', ' ') }} €</div>
            <div class="stat-label">Valeur Perdue</div>
        </div>
        <div class="stat-box">
            <div class="stat-value">{{ $statistiques['quantite_totale_perimee'] }}</div>
            <div class="stat-label">Unités Périmées</div>
        </div>
    </div>

    @if($lotsProchesExpiration->count() > 0)
    <div class="section-title">🚨 Lots Proches de l'Expiration</div>
    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th>N° Lot</th>
                <th class="text-center">Date Péremption</th>
                <th class="text-center">Jours Restants</th>
                <th class="text-center">Quantité</th>
                <th class="text-right">Valeur</th>
                <th class="text-center">Urgence</th>
                <th>Action Recommandée</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lotsProchesExpiration as $lot)
                @php
                    $joursRestants = $lot->date_peremption->diffInDays(now(), false);
                    $urgence = '';
                    $action = '';
                    $classe = '';

                    if ($joursRestants < 0) {
                        $urgence = '🔴 EXPIRÉ';
                        $action = 'Quarantaine immédiate';
                        $classe = 'expired';
                    } elseif ($joursRestants <= 7) {
                        $urgence = '🔴 CRITIQUE';
                        $action = 'Vente prioritaire / Quarantaine';
                        $classe = 'expired';
                    } elseif ($joursRestants <= 30) {
                        $urgence = '🟡 URGENT';
                        $action = 'Promotion / Vente accélérée';
                        $classe = 'warning';
                    } else {
                        $urgence = '🟠 ATTENTION';
                        $action = 'Surveillance active';
                        $classe = 'caution';
                    }
                @endphp
                <tr class="{{ $classe }}">
                    <td><strong>{{ $lot->produit->nom }}</strong></td>
                    <td>{{ $lot->numero_lot }}</td>
                    <td class="text-center">{{ $lot->date_peremption->format('d/m/Y') }}</td>
                    <td class="text-center">
                        @if($joursRestants < 0)
                            <strong>{{ abs($joursRestants) }} jours</strong>
                        @else
                            {{ $joursRestants }} jours
                        @endif
                    </td>
                    <td class="text-center">{{ $lot->quantite_actuelle }}</td>
                    <td class="text-right">{{ number_format($lot->quantite_actuelle * $lot->produit->prix_achat, 2, ',', ' ') }} €</td>
                    <td class="text-center">{{ $urgence }}</td>
                    <td>{{ $action }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    @if($registrePerimes->count() > 0)
    <div class="section-title">💀 Registre des Produits Périmés</div>
    <table>
        <thead>
            <tr>
                <th>Date Détection</th>
                <th>Produit</th>
                <th>N° Lot</th>
                <th class="text-center">Date Péremption</th>
                <th class="text-center">Quantité</th>
                <th class="text-right">Valeur Perdue</th>
                <th>Action Réalisée</th>
                <th>Responsable</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registrePerimes as $registre)
                <tr>
                    <td>{{ $registre->created_at->format('d/m/Y') }}</td>
                    <td><strong>{{ $registre->produit->nom }}</strong></td>
                    <td>{{ $registre->lot->numero_lot ?? 'N/A' }}</td>
                    <td class="text-center">{{ $registre->date_peremption->format('d/m/Y') }}</td>
                    <td class="text-center">{{ $registre->quantite_perimee }}</td>
                    <td class="text-right">{{ number_format($registre->valeur_perimee, 2, ',', ' ') }} €</td>
                    <td>
                        @if($registre->action_realisee === 'destruction')
                            🔥 Destruction
                        @elseif($registre->action_realisee === 'retour_fournisseur')
                            ↩️ Retour fournisseur
                        @else
                            ⏳ En attente
                        @endif
                    </td>
                    <td>{{ $registre->responsable->name ?? 'N/A' }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #dc2626; color: white; font-weight: bold;">
                <td colspan="5" class="text-right"><strong>TOTAL PERTES</strong></td>
                <td class="text-right"><strong>{{ number_format($registrePerimes->sum('valeur_perimee'), 2, ',', ' ') }} €</strong></td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>
    @endif

    @if($bordereaux->count() > 0)
    <div class="section-title">📋 Bordereaux de Destruction/Retour</div>
    <table>
        <thead>
            <tr>
                <th>N° Bordereau</th>
                <th>Type</th>
                <th>Date</th>
                <th>Statut</th>
                <th>Fournisseur</th>
                <th class="text-center">Nb Produits</th>
                <th class="text-right">Valeur Totale</th>
                <th>Responsable</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bordereaux as $bordereau)
                <tr>
                    <td><strong>{{ $bordereau->numero_bordereau }}</strong></td>
                    <td>
                        @if($bordereau->type_operation === 'destruction')
                            🔥 Destruction
                        @else
                            ↩️ Retour
                        @endif
                    </td>
                    <td>{{ $bordereau->date_bordereau->format('d/m/Y') }}</td>
                    <td>
                        @if($bordereau->statut === 'preparation')
                            ⏳ Préparation
                        @elseif($bordereau->statut === 'valide')
                            ✅ Validé
                        @elseif($bordereau->statut === 'signe')
                            ✍️ Signé
                        @elseif($bordereau->statut === 'execute')
                            🏁 Exécuté
                        @endif
                    </td>
                    <td>{{ $bordereau->fournisseur->nom ?? 'N/A' }}</td>
                    <td class="text-center">{{ $bordereau->details->count() }}</td>
                    <td class="text-right">{{ number_format($bordereau->valeur_totale, 2, ',', ' ') }} €</td>
                    <td>{{ $bordereau->responsable->name ?? 'N/A' }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #dc2626; color: white; font-weight: bold;">
                <td colspan="6" class="text-right"><strong>TOTAL BORDEREAUX</strong></td>
                <td class="text-right"><strong>{{ number_format($bordereaux->sum('valeur_totale'), 2, ',', ' ') }} €</strong></td>
                <td></td>
            </tr>
        </tfoot>
    </table>
    @endif

    <div class="section-title">📊 Analyse des Tendances</div>
    <table>
        <thead>
            <tr>
                <th>Indicateur</th>
                <th class="text-center">Valeur</th>
                <th>Commentaire</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Taux de péremption</strong></td>
                <td class="text-center">
                    @php
                        $totalLots = \App\Models\Lot::count();
                        $tauxPeremption = $totalLots > 0 ? ($statistiques['lots_expires'] / $totalLots) * 100 : 0;
                    @endphp
                    {{ number_format($tauxPeremption, 2) }}%
                </td>
                <td>
                    @if($tauxPeremption > 5)
                        🔴 Élevé - Optimiser la gestion des stocks
                    @elseif($tauxPeremption > 2)
                        🟡 Modéré - Surveillance recommandée
                    @else
                        🟢 Acceptable - Bonne gestion
                    @endif
                </td>
            </tr>
            <tr>
                <td><strong>Efficacité des bordereaux</strong></td>
                <td class="text-center">
                    @php
                        $efficacite = $statistiques['bordereaux_crees'] > 0 ?
                            ($statistiques['bordereaux_executes'] / $statistiques['bordereaux_crees']) * 100 : 0;
                    @endphp
                    {{ number_format($efficacite, 0) }}%
                </td>
                <td>
                    @if($efficacite >= 80)
                        🟢 Excellent suivi administratif
                    @elseif($efficacite >= 60)
                        🟡 Suivi correct
                    @else
                        🔴 Améliorer le suivi des bordereaux
                    @endif
                </td>
            </tr>
            <tr>
                <td><strong>Perte financière moyenne</strong></td>
                <td class="text-center">
                    @php
                        $perteMoyenne = $statistiques['lots_expires'] > 0 ?
                            $statistiques['valeur_perdue'] / $statistiques['lots_expires'] : 0;
                    @endphp
                    {{ number_format($perteMoyenne, 2, ',', ' ') }} €
                </td>
                <td>Par lot périmé</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p><strong>Pharmacie - Système de Gestion de Stock</strong></p>
        <p>Rapport de péremption généré automatiquement le {{ $dateGeneration->format('d/m/Y à H:i:s') }}</p>
        <p>⚠️ Ce document contient des informations sensibles - Conformité réglementaire requise</p>
    </div>
</body>
</html>
