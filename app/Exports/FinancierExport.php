<?php

namespace App\Exports;

use App\Models\MouvementStock;
use App\Models\Produit;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithCharts;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class FinancierExport implements WithMultipleSheets
{
    protected $dateDebut;
    protected $dateFin;

    public function __construct($dateDebut = null, $dateFin = null)
    {
        $this->dateDebut = $dateDebut ? Carbon::parse($dateDebut) : now()->startOfMonth();
        $this->dateFin = $dateFin ? Carbon::parse($dateFin) : now();
    }

    public function sheets(): array
    {
        return [
            'Synthèse Financière' => new SyntheseFinanciereSheet($this->dateDebut, $this->dateFin),
            'Évolution Quotidienne' => new EvolutionQuotidienneSheet($this->dateDebut, $this->dateFin),
            'Top Produits' => new TopProduitsSheet($this->dateDebut, $this->dateFin),
            'Analyse Marges' => new AnalyseMargesSheet($this->dateDebut, $this->dateFin),
        ];
    }
}

class SyntheseFinanciereSheet implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    protected $dateDebut;
    protected $dateFin;

    public function __construct($dateDebut, $dateFin)
    {
        $this->dateDebut = $dateDebut;
        $this->dateFin = $dateFin;
    }

    public function collection()
    {
        $mouvements = MouvementStock::whereBetween('created_at', [$this->dateDebut, $this->dateFin])->get();
        $entrees = $mouvements->where('type_mouvement', 'entree');
        $sorties = $mouvements->where('type_mouvement', 'sortie');

        // Calculate totals using the computed attribute
        $caTotal = abs($sorties->sum(function($mouvement) {
            return $mouvement->valeur_totale;
        }));

        $coutAchats = $entrees->sum(function($mouvement) {
            return $mouvement->valeur_totale;
        });

        return collect([
            ['indicateur' => 'CHIFFRE D\'AFFAIRES', 'valeur' => $caTotal, 'unite' => '€'],
            ['indicateur' => 'COÛT DES ACHATS', 'valeur' => $coutAchats, 'unite' => '€'],
            ['indicateur' => 'MARGE BRUTE', 'valeur' => $caTotal - $coutAchats, 'unite' => '€'],
            ['indicateur' => 'NOMBRE D\'ENTRÉES', 'valeur' => $entrees->count(), 'unite' => 'opérations'],
            ['indicateur' => 'NOMBRE DE SORTIES', 'valeur' => $sorties->count(), 'unite' => 'opérations'],
            ['indicateur' => 'QUANTITÉ ENTRÉE', 'valeur' => $entrees->sum('quantite'), 'unite' => 'unités'],
            ['indicateur' => 'QUANTITÉ SORTIE', 'valeur' => abs($sorties->sum('quantite')), 'unite' => 'unités'],
            ['indicateur' => 'TAUX DE ROTATION', 'valeur' => $sorties->count() > 0 ? round(($entrees->count() / $sorties->count()) * 100, 1) : 0, 'unite' => '%'],
        ]);
    }

    public function headings(): array
    {
        return [
            'Indicateur Financier',
            'Valeur',
            'Unité',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => '16A34A']],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 25, 'B' => 20, 'C' => 15,
        ];
    }

    public function title(): string
    {
        return 'Synthèse Financière';
    }
}

class EvolutionQuotidienneSheet implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    protected $dateDebut;
    protected $dateFin;

    public function __construct($dateDebut, $dateFin)
    {
        $this->dateDebut = $dateDebut;
        $this->dateFin = $dateFin;
    }

    public function collection()
    {
        $mouvements = MouvementStock::whereBetween('created_at', [$this->dateDebut, $this->dateFin])->get();

        return $mouvements->groupBy(function($item) {
            return $item->created_at->format('Y-m-d');
        })->map(function($group, $date) {
            $entrees = $group->where('type_mouvement', 'entree');
            $sorties = $group->where('type_mouvement', 'sortie');

            $valeurEntrees = $entrees->sum(function($mouvement) {
                return $mouvement->valeur_totale;
            });

            $valeurSorties = abs($sorties->sum(function($mouvement) {
                return $mouvement->valeur_totale;
            }));

            return [
                'date' => Carbon::parse($date)->format('d/m/Y'),
                'nb_entrees' => $entrees->count(),
                'valeur_entrees' => $valeurEntrees,
                'nb_sorties' => $sorties->count(),
                'valeur_sorties' => $valeurSorties,
                'ca_jour' => $valeurSorties,
                'marge_jour' => $valeurSorties - $valeurEntrees,
                'evolution' => '', // Sera calculé en post-traitement
            ];
        })->sortBy('date')->values();
    }

    public function headings(): array
    {
        return [
            'Date',
            'Nb Entrées',
            'Valeur Entrées',
            'Nb Sorties',
            'Valeur Sorties',
            'CA du Jour',
            'Marge du Jour',
            'Évolution',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => '3B82F6']],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 12, 'B' => 12, 'C' => 15, 'D' => 12,
            'E' => 15, 'F' => 15, 'G' => 15, 'H' => 12,
        ];
    }

    public function title(): string
    {
        return 'Évolution Quotidienne';
    }
}

class TopProduitsSheet implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    protected $dateDebut;
    protected $dateFin;

    public function __construct($dateDebut, $dateFin)
    {
        $this->dateDebut = $dateDebut;
        $this->dateFin = $dateFin;
    }

    public function collection()
    {
        return MouvementStock::with('lot.produit')
            ->where('type_mouvement', 'sortie')
            ->whereBetween('created_at', [$this->dateDebut, $this->dateFin])
            ->get()
            ->groupBy('lot.produit.nom')
            ->map(function($group, $produitNom) {
                $quantiteVendue = abs($group->sum('quantite'));
                $caProduit = abs($group->sum(function($mouvement) {
                    return $mouvement->valeur_totale;
                }));

                return [
                    'produit' => $produitNom,
                    'quantite_vendue' => $quantiteVendue,
                    'ca_produit' => $caProduit,
                    'nb_ventes' => $group->count(),
                    'prix_moyen' => $quantiteVendue > 0 ? $caProduit / $quantiteVendue : 0,
                ];
            })
            ->sortByDesc('ca_produit')
            ->take(20)
            ->values();
    }

    public function headings(): array
    {
        return [
            'Produit',
            'Quantité Vendue',
            'CA Produit',
            'Nb Ventes',
            'Prix Moyen',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'DC2626']],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 30, 'B' => 15, 'C' => 15, 'D' => 12, 'E' => 15,
        ];
    }

    public function title(): string
    {
        return 'Top 20 Produits';
    }
}

class AnalyseMargesSheet implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    protected $dateDebut;
    protected $dateFin;

    public function __construct($dateDebut, $dateFin)
    {
        $this->dateDebut = $dateDebut;
        $this->dateFin = $dateFin;
    }

    public function collection()
    {
        return Produit::with(['lots.mouvements' => function($query) {
            $query->whereBetween('created_at', [$this->dateDebut, $this->dateFin]);
        }])->get()->map(function($produit) {
            $mouvements = $produit->lots->flatMap->mouvements;
            $entrees = $mouvements->where('type_mouvement', 'entree');
            $sorties = $mouvements->where('type_mouvement', 'sortie');

            $coutAchat = $entrees->sum(function($mouvement) {
                return $mouvement->valeur_totale;
            });

            $ca = abs($sorties->sum(function($mouvement) {
                return $mouvement->valeur_totale;
            }));

            $marge = $ca - $coutAchat;
            $tauxMarge = $ca > 0 ? ($marge / $ca) * 100 : 0;

            return [
                'produit' => $produit->nom,
                'cout_achat' => $coutAchat,
                'chiffre_affaires' => $ca,
                'marge_brute' => $marge,
                'taux_marge' => round($tauxMarge, 1),
                'stock_actuel' => $produit->stock_total,
                'valeur_stock' => $produit->stock_total * $produit->prix_achat,
            ];
        })->filter(fn($item) => $item['chiffre_affaires'] > 0)
        ->sortByDesc('taux_marge')
        ->values();
    }

    public function headings(): array
    {
        return [
            'Produit',
            'Coût d\'Achat',
            'Chiffre d\'Affaires',
            'Marge Brute',
            'Taux de Marge (%)',
            'Stock Actuel',
            'Valeur Stock',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => '7C3AED']],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 25, 'B' => 15, 'C' => 18, 'D' => 15,
            'E' => 18, 'F' => 15, 'G' => 15,
        ];
    }

    public function title(): string
    {
        return 'Analyse des Marges';
    }
}
