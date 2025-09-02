<?php

namespace App\Exports;

use App\Models\Produit;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class StockExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Stock Global' => new StockGlobalSheet(),
            'Produits Critiques' => new StockCritiqueSheet(),
            'Statistiques' => new StockStatistiquesSheet(),
        ];
    }
}

class StockGlobalSheet implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    public function collection()
    {
        return Produit::with(['category', 'lots' => function($query) {
            $query->where('statut', 'valide')->where('quantite_actuelle', '>', 0);
        }])->get()->map(function ($produit) {
            return [
                'reference' => $produit->reference,
                'nom' => $produit->nom,
                'categorie' => $produit->category->nom ?? 'N/A',
                'stock_total' => $produit->stock_total,
                'seuil_minimum' => $produit->seuil_minimum,
                'statut_stock' => $produit->stock_total <= $produit->seuil_minimum ? 'CRITIQUE' : 'NORMAL',
                'prix_achat' => $produit->prix_achat,
                'prix_vente' => $produit->prix_vente,
                'valeur_stock' => $produit->stock_total * $produit->prix_achat,
                'marge_unitaire' => $produit->prix_vente - $produit->prix_achat,
                'nombre_lots' => $produit->lots->where('statut', 'valide')->count(),
                'dernier_mouvement' => $produit->lots->flatMap->mouvements->sortByDesc('created_at')->first()?->created_at?->format('d/m/Y') ?? 'N/A',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Référence',
            'Nom du Produit',
            'Catégorie',
            'Stock Total',
            'Seuil Min.',
            'Statut Stock',
            'Prix Achat',
            'Prix Vente',
            'Valeur Stock',
            'Marge Unit.',
            'Nb Lots',
            'Dernier Mvt',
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
            'A' => 15, 'B' => 25, 'C' => 15, 'D' => 12,
            'E' => 12, 'F' => 15, 'G' => 12, 'H' => 12,
            'I' => 15, 'J' => 12, 'K' => 10, 'L' => 15,
        ];
    }

    public function title(): string
    {
        return 'Stock Global';
    }
}

class StockCritiqueSheet implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    public function collection()
    {
        return Produit::with(['category'])
            ->get()
            ->filter(fn($p) => $p->stock_total <= $p->seuil_minimum)
            ->map(function ($produit) {
                return [
                    'reference' => $produit->reference,
                    'nom' => $produit->nom,
                    'categorie' => $produit->category->nom ?? 'N/A',
                    'stock_actuel' => $produit->stock_total,
                    'seuil_minimum' => $produit->seuil_minimum,
                    'deficit' => $produit->seuil_minimum - $produit->stock_total,
                    'pourcentage_restant' => $produit->seuil_minimum > 0 ? round(($produit->stock_total / $produit->seuil_minimum) * 100, 1) : 0,
                    'action_recommandee' => $produit->stock_total == 0 ? 'RÉAPPROVISIONNEMENT URGENT' : 'Surveiller de près',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Référence',
            'Nom du Produit',
            'Catégorie',
            'Stock Actuel',
            'Seuil Min.',
            'Déficit',
            '% Restant',
            'Action Recommandée',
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
            'A' => 15, 'B' => 25, 'C' => 15, 'D' => 12,
            'E' => 12, 'F' => 10, 'G' => 12, 'H' => 25,
        ];
    }

    public function title(): string
    {
        return 'Produits Critiques';
    }
}

class StockStatistiquesSheet implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    public function collection()
    {
        $produits = Produit::with('category')->get();
        $categories = $produits->groupBy('category.nom');

        $stats = collect();

        // Statistiques globales
        $stats->push([
            'type' => 'GLOBAL',
            'libelle' => 'Total Produits',
            'valeur' => $produits->count(),
            'unite' => 'produits',
            'details' => '',
        ]);

        $stats->push([
            'type' => 'GLOBAL',
            'libelle' => 'Produits en Stock',
            'valeur' => $produits->where('stock_total', '>', 0)->count(),
            'unite' => 'produits',
            'details' => '',
        ]);

        $stats->push([
            'type' => 'GLOBAL',
            'libelle' => 'Produits Critiques',
            'valeur' => $produits->filter(fn($p) => $p->stock_total <= $p->seuil_minimum)->count(),
            'unite' => 'produits',
            'details' => '',
        ]);

        $stats->push([
            'type' => 'GLOBAL',
            'libelle' => 'Valeur Stock Totale',
            'valeur' => $produits->sum(fn($p) => $p->stock_total * $p->prix_achat),
            'unite' => '€',
            'details' => '',
        ]);

        // Ligne de séparation
        $stats->push(['type' => '', 'libelle' => '', 'valeur' => '', 'unite' => '', 'details' => '']);

        // Statistiques par catégorie
        foreach ($categories as $categorie => $produitsCategorie) {
            $stats->push([
                'type' => 'CATÉGORIE',
                'libelle' => $categorie ?? 'Sans catégorie',
                'valeur' => $produitsCategorie->count(),
                'unite' => 'produits',
                'details' => 'Stock total: ' . $produitsCategorie->sum('stock_total'),
            ]);
        }

        return $stats;
    }

    public function headings(): array
    {
        return [
            'Type',
            'Libellé',
            'Valeur',
            'Unité',
            'Détails',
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
            'A' => 15, 'B' => 25, 'C' => 15, 'D' => 10, 'E' => 30,
        ];
    }

    public function title(): string
    {
        return 'Statistiques';
    }
}
