<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Lot;
use App\Models\MouvementStock;
use App\Models\RegistrePerime;
use App\Models\Bordereau;
use App\Models\Alerte;
use App\Exports\StockExport;
use App\Exports\MouvementsExport;
use App\Exports\FinancierExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Page d'accueil des rapports
     */
    public function index()
    {
        return view('reports.index');
    }

    /**
     * Génère un rapport d'inventaire en PDF.
     */
    public function inventory()
    {
        $produits = Produit::with('category')->orderBy('nom')->get();
        $totalValue = $produits->sum(function ($produit) {
            return $produit->stock_total * $produit->prix_achat;
        });
        $date = now()->format('d/m/Y');

        $pdf = PDF::loadView('reports.inventory', [
            'produits' => $produits,
            'totalValue' => $totalValue,
            'date' => $date,
        ]);

        return $pdf->stream('rapport-inventaire-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Exporte la liste des produits en CSV.
     */
    public function exportProduitsCsv()
    {
        return new StreamedResponse(function () {
            $handle = fopen('php://output', 'w');

            // En-tête du CSV
            fputcsv($handle, [
                'ID',
                'Nom',
                'Référence',
                'Catégorie',
                'Stock Total',
                'Prix d\'Achat',
                'Prix de Vente',
                'Seuil Minimum',
                'Actif',
                'Date Création',
            ]);

            // Données
            Produit::with('category')->chunk(200, function ($produits) use ($handle) {
                foreach ($produits as $produit) {
                    fputcsv($handle, [
                        $produit->id,
                        $produit->nom,
                        $produit->reference,
                        $produit->category->nom ?? '',
                        $produit->stock_total,
                        $produit->prix_achat,
                        $produit->prix_vente,
                        $produit->seuil_minimum,
                        $produit->is_active ? 'Oui' : 'Non',
                        $produit->created_at->format('Y-m-d H:i:s'),
                    ]);
                }
            });

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="export-produits-' . now()->format('Y-m-d') . '.csv"',
        ]);
    }

    /**
     * Rapport de stock PDF
     */
    public function rapportStock(Request $request)
    {
        $dateDebut = $request->input('date_debut', now()->startOfMonth());
        $dateFin = $request->input('date_fin', now());

        if (is_string($dateDebut)) {
            $dateDebut = Carbon::parse($dateDebut);
        }
        if (is_string($dateFin)) {
            $dateFin = Carbon::parse($dateFin);
        }

        $produits = Produit::with(['category', 'lots' => function($query) {
            $query->where('statut', 'valide')->where('quantite_actuelle', '>', 0);
        }])->orderBy('nom')->get();

        $statistiques = [
            'total_produits' => $produits->count(),
            'produits_en_stock' => $produits->where('stock_total', '>', 0)->count(),
            'produits_sous_seuil' => $produits->filter(fn($p) => $p->stock_total <= $p->seuil_minimum)->count(),
            'valeur_totale' => $produits->sum(fn($p) => $p->stock_total * $p->prix_achat),
            'valeur_vente' => $produits->sum(fn($p) => $p->stock_total * $p->prix_vente),
        ];

        $pdf = PDF::loadView('reports.stock', [
            'produits' => $produits,
            'statistiques' => $statistiques,
            'dateDebut' => $dateDebut,
            'dateFin' => $dateFin,
            'dateGeneration' => now(),
        ]);

        return $pdf->stream('rapport-stock-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Rapport de péremption PDF
     */
    public function rapportPeremption(Request $request)
    {
        $dateDebut = $request->input('date_debut', now()->startOfMonth());
        $dateFin = $request->input('date_fin', now()->addDays(90));

        if (is_string($dateDebut)) {
            $dateDebut = Carbon::parse($dateDebut);
        }
        if (is_string($dateFin)) {
            $dateFin = Carbon::parse($dateFin);
        }

        // Lots proches de l'expiration
        $lotsProchesExpiration = Lot::with(['produit', 'mouvements'])
            ->where('statut', 'valide')
            ->where('quantite_actuelle', '>', 0)
            ->whereBetween('date_peremption', [$dateDebut, $dateFin])
            ->orderBy('date_peremption')
            ->get();

        // Registre des périmés
        $registrePerimes = RegistrePerime::with(['produit', 'lot', 'responsable'])
            ->whereBetween('created_at', [$dateDebut, $dateFin])
            ->orderBy('created_at', 'desc')
            ->get();

        // Bordereaux de destruction/retour
        $bordereaux = Bordereau::with(['responsable', 'fournisseur', 'details'])
            ->whereBetween('date_bordereau', [$dateDebut, $dateFin])
            ->orderBy('date_bordereau', 'desc')
            ->get();

        $statistiques = [
            'lots_expires' => $registrePerimes->count(),
            'lots_prochaine_expiration' => $lotsProchesExpiration->count(),
            'bordereaux_crees' => $bordereaux->count(),
            'bordereaux_executes' => $bordereaux->where('statut', 'execute')->count(),
            'valeur_perdue' => $registrePerimes->sum('valeur_perimee'),
            'quantite_totale_perimee' => $registrePerimes->sum('quantite_perimee'),
        ];

        $pdf = PDF::loadView('reports.peremption', [
            'lotsProchesExpiration' => $lotsProchesExpiration,
            'registrePerimes' => $registrePerimes,
            'bordereaux' => $bordereaux,
            'statistiques' => $statistiques,
            'dateDebut' => $dateDebut,
            'dateFin' => $dateFin,
            'dateGeneration' => now(),
        ]);

        return $pdf->stream('rapport-peremption-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Rapport financier PDF
     */
    public function rapportFinancier(Request $request)
    {
        $dateDebut = $request->input('date_debut', now()->startOfMonth());
        $dateFin = $request->input('date_fin', now());

        if (is_string($dateDebut)) {
            $dateDebut = Carbon::parse($dateDebut);
        }
        if (is_string($dateFin)) {
            $dateFin = Carbon::parse($dateFin);
        }

        // Mouvements de stock par période
        $mouvements = MouvementStock::with(['lot.produit', 'user'])
            ->whereBetween('created_at', [$dateDebut, $dateFin])
            ->get();

        $entrees = $mouvements->where('type_mouvement', 'entree');
        $sorties = $mouvements->where('type_mouvement', 'sortie');

        // Statistiques financières
        $statistiques = [
            'ca_total' => abs($sorties->sum(function($m) { return $m->valeur_totale; })),
            'cout_achats' => $entrees->sum(function($m) { return $m->valeur_totale; }),
            'nombre_entrees' => $entrees->count(),
            'nombre_sorties' => $sorties->count(),
            'quantite_entree' => $entrees->sum('quantite'),
            'quantite_sortie' => abs($sorties->sum('quantite')),
            'marge_brute' => abs($sorties->sum(function($m) { return $m->valeur_totale; })) - $entrees->sum(function($m) { return $m->valeur_totale; }),
            'taux_rotation' => $sorties->count() > 0 ? ($entrees->count() / $sorties->count()) * 100 : 0,
        ];

        // Évolution par jour
        $evolutionQuotidienne = $mouvements->groupBy(function($item) {
            return $item->created_at->format('Y-m-d');
        })->map(function($group, $date) {
            $entrees = $group->where('type_mouvement', 'entree');
            $sorties = $group->where('type_mouvement', 'sortie');

            return [
                'date' => $date,
                'entrees' => $entrees->sum(function($m) { return $m->valeur_totale; }),
                'sorties' => abs($sorties->sum(function($m) { return $m->valeur_totale; })),
                'net' => abs($sorties->sum(function($m) { return $m->valeur_totale; })) - $entrees->sum(function($m) { return $m->valeur_totale; }),
            ];
        })->sortBy('date');        $pdf = PDF::loadView('reports.financier', [
            'mouvements' => $mouvements,
            'statistiques' => $statistiques,
            'evolutionQuotidienne' => $evolutionQuotidienne,
            'dateDebut' => $dateDebut,
            'dateFin' => $dateFin,
            'dateGeneration' => now(),
        ]);

        return $pdf->stream('rapport-financier-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Rapport de mouvements PDF
     */
    public function rapportMouvements(Request $request)
    {
        $dateDebut = $request->input('date_debut', now()->startOfMonth());
        $dateFin = $request->input('date_fin', now());
        $type = $request->input('type', 'tous');

        if (is_string($dateDebut)) {
            $dateDebut = Carbon::parse($dateDebut);
        }
        if (is_string($dateFin)) {
            $dateFin = Carbon::parse($dateFin);
        }

        $query = MouvementStock::with(['lot.produit', 'user'])
            ->whereBetween('created_at', [$dateDebut, $dateFin]);

        if ($type !== 'tous') {
            $query->where('type_mouvement', $type);
        }

        $mouvements = $query->orderBy('created_at', 'desc')->get();

        $statistiques = [
            'total_mouvements' => $mouvements->count(),
            'total_entrees' => $mouvements->where('type_mouvement', 'entree')->count(),
            'total_sorties' => $mouvements->where('type_mouvement', 'sortie')->count(),
            'valeur_entrees' => $mouvements->where('type_mouvement', 'entree')->sum(function($m) { return $m->valeur_totale; }),
            'valeur_sorties' => abs($mouvements->where('type_mouvement', 'sortie')->sum(function($m) { return $m->valeur_totale; })),
            'quantite_entrees' => $mouvements->where('type_mouvement', 'entree')->sum('quantite'),
            'quantite_sorties' => abs($mouvements->where('type_mouvement', 'sortie')->sum('quantite')),
        ];

        $pdf = PDF::loadView('reports.mouvements', [
            'mouvements' => $mouvements,
            'statistiques' => $statistiques,
            'type' => $type,
            'dateDebut' => $dateDebut,
            'dateFin' => $dateFin,
            'dateGeneration' => now(),
        ]);

        return $pdf->stream('rapport-mouvements-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Export Excel basique des mouvements (CSV)
     */
    public function exportMouvementsExcel(Request $request)
    {
        $dateDebut = $request->input('date_debut', now()->startOfMonth());
        $dateFin = $request->input('date_fin', now());

        if (is_string($dateDebut)) {
            $dateDebut = Carbon::parse($dateDebut);
        }
        if (is_string($dateFin)) {
            $dateFin = Carbon::parse($dateFin);
        }

        return new StreamedResponse(function () use ($dateDebut, $dateFin) {
            $handle = fopen('php://output', 'w');

            // BOM pour Excel
            fwrite($handle, "\xEF\xBB\xBF");

            // En-tête du CSV
            fputcsv($handle, [
                'Date',
                'Type',
                'Produit',
                'Lot',
                'Quantité',
                'Prix Unitaire',
                'Valeur Totale',
                'Utilisateur',
                'Référence',
                'Notes',
            ], ';');

            // Données
            MouvementStock::with(['lot.produit', 'user'])
                ->whereBetween('created_at', [$dateDebut, $dateFin])
                ->orderBy('created_at', 'desc')
                ->chunk(200, function ($mouvements) use ($handle) {
                    foreach ($mouvements as $mouvement) {
                        fputcsv($handle, [
                            $mouvement->created_at->format('d/m/Y H:i'),
                            ucfirst($mouvement->type_mouvement),
                            $mouvement->lot->produit->nom ?? 'N/A',
                            $mouvement->lot->numero_lot ?? 'N/A',
                            $mouvement->quantite,
                            number_format((float) $mouvement->prix_unitaire, 2, ',', ' '),
                            number_format((float) $mouvement->valeur_totale, 2, ',', ' '),
                            $mouvement->user->name ?? 'N/A',
                            $mouvement->reference_document ?? '',
                            $mouvement->notes ?? '',
                        ], ';');
                    }
                });

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="mouvements-' . $dateDebut->format('Y-m-d') . '-' . $dateFin->format('Y-m-d') . '.csv"',
        ]);
    }

    /**
     * Export Excel avancé du stock (multi-feuilles)
     */
    public function exportStockExcel()
    {
        return Excel::download(new StockExport, 'rapport-stock-' . now()->format('Y-m-d') . '.xlsx');
    }

    /**
     * Export Excel avancé des mouvements (multi-feuilles)
     */
    public function exportMouvementsExcelAvance(Request $request)
    {
        $dateDebut = $request->input('date_debut', now()->startOfMonth());
        $dateFin = $request->input('date_fin', now());

        return Excel::download(
            new MouvementsExport($dateDebut, $dateFin),
            'mouvements-detaille-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Export Excel financier (multi-feuilles avec graphiques)
     */
    public function exportFinancierExcel(Request $request)
    {
        $dateDebut = $request->input('date_debut', now()->startOfMonth());
        $dateFin = $request->input('date_fin', now());

        return Excel::download(
            new FinancierExport($dateDebut, $dateFin),
            'rapport-financier-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Export complet (tous les rapports en un seul fichier Excel)
     */
    public function exportCompletExcel(Request $request)
    {
        $dateDebut = $request->input('date_debut', now()->startOfMonth());
        $dateFin = $request->input('date_fin', now());

        return Excel::download(new class($dateDebut, $dateFin) implements \Maatwebsite\Excel\Concerns\WithMultipleSheets {
            protected $dateDebut;
            protected $dateFin;

            public function __construct($dateDebut, $dateFin)
            {
                $this->dateDebut = $dateDebut;
                $this->dateFin = $dateFin;
            }

            public function sheets(): array
            {
                $stockExport = new StockExport();
                $mouvementsExport = new MouvementsExport($this->dateDebut, $this->dateFin);
                $financierExport = new FinancierExport($this->dateDebut, $this->dateFin);

                return array_merge(
                    $stockExport->sheets(),
                    $mouvementsExport->sheets(),
                    $financierExport->sheets()
                );
            }
        }, 'rapport-complet-pharmacie-' . now()->format('Y-m-d') . '.xlsx');
    }
}
