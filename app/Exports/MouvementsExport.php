<?php

namespace App\Exports;

use App\Models\MouvementStock;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class MouvementsExport implements WithMultipleSheets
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
            'Tous Mouvements' => new MouvementsSheet($this->dateDebut, $this->dateFin),
            'Entrées' => new EntreesSheet($this->dateDebut, $this->dateFin),
            'Sorties' => new SortiesSheet($this->dateDebut, $this->dateFin),
            'Synthèse' => new SyntheseMouvementsSheet($this->dateDebut, $this->dateFin),
        ];
    }
}

class MouvementsSheet implements FromQuery, WithHeadings, WithStyles, WithColumnWidths, WithTitle, WithMapping
{
    protected $dateDebut;
    protected $dateFin;

    public function __construct($dateDebut, $dateFin)
    {
        $this->dateDebut = $dateDebut;
        $this->dateFin = $dateFin;
    }

    public function query()
    {
        return MouvementStock::with(['lot.produit', 'user'])
            ->whereBetween('created_at', [$this->dateDebut, $this->dateFin])
            ->orderBy('created_at', 'desc');
    }

    public function map($mouvement): array
    {
        return [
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
        ];
    }

    public function headings(): array
    {
        return [
            'Date/Heure',
            'Type',
            'Produit',
            'N° Lot',
            'Quantité',
            'Prix Unitaire',
            'Valeur Totale',
            'Utilisateur',
            'Référence',
            'Notes',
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
            'A' => 18, 'B' => 10, 'C' => 25, 'D' => 15,
            'E' => 12, 'F' => 15, 'G' => 15, 'H' => 15,
            'I' => 15, 'J' => 30,
        ];
    }

    public function title(): string
    {
        return 'Tous Mouvements';
    }
}

class EntreesSheet extends MouvementsSheet
{
    public function query()
    {
        return parent::query()->where('type_mouvement', 'entree');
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

    public function title(): string
    {
        return 'Entrées de Stock';
    }
}

class SortiesSheet extends MouvementsSheet
{
    public function query()
    {
        return parent::query()->where('type_mouvement', 'sortie');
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

    public function title(): string
    {
        return 'Sorties de Stock';
    }
}

class SyntheseMouvementsSheet implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle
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
        // Get all movements and group by date and type
        $mouvements = MouvementStock::whereBetween('created_at', [$this->dateDebut, $this->dateFin])
            ->orderBy('created_at', 'desc')
            ->get();

        return $mouvements->groupBy([
            function($item) { return $item->created_at->format('Y-m-d'); },
            'type_mouvement'
        ])->flatMap(function($dateGroup, $date) {
            return $dateGroup->map(function($typeGroup, $type) use ($date) {
                return [
                    'date' => Carbon::parse($date)->format('d/m/Y'),
                    'type_mouvement' => ucfirst($type),
                    'nb_operations' => $typeGroup->count(),
                    'total_quantite' => $typeGroup->sum('quantite'),
                    'total_valeur' => number_format($typeGroup->sum(function($m) { return $m->valeur_totale; }), 2, ',', ' '),
                ];
            });
        })->sortByDesc('date')->values();
    }

    public function headings(): array
    {
        return [
            'Date',
            'Type Mouvement',
            'Nb Opérations',
            'Quantité Totale',
            'Valeur Totale',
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
            'A' => 15, 'B' => 18, 'C' => 15, 'D' => 15, 'E' => 18,
        ];
    }

    public function title(): string
    {
        return 'Synthèse Quotidienne';
    }
}
