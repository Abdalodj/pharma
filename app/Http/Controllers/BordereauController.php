<?php

namespace App\Http\Controllers;

use App\Models\Bordereau;
use App\Models\BordereauDetail;
use App\Models\Fournisseur;
use App\Services\PerimeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BordereauController extends Controller
{
    protected PerimeService $perimeService;

    public function __construct(PerimeService $perimeService)
    {
        $this->perimeService = $perimeService;
    }

    /**
     * Affiche la liste des bordereaux
     */
    public function index(Request $request)
    {
        $query = Bordereau::with(['responsable', 'fournisseur'])
            ->orderBy('created_at', 'desc');

        // Filtres
        if ($request->filled('type')) {
            $query->where('type_operation', $request->type);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('date_debut')) {
            $query->where('date_bordereau', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->where('date_bordereau', '<=', $request->date_fin);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('numero_bordereau', 'like', "%{$search}%")
                  ->orWhere('motif', 'like', "%{$search}%")
                  ->orWhereHas('fournisseur', function($q) use ($search) {
                      $q->where('nom', 'like', "%{$search}%");
                  });
            });
        }

        $bordereaux = $query->paginate(20);

        // Statistiques
        $stats = [
            'total' => Bordereau::count(),
            'en_preparation' => Bordereau::enPreparation()->count(),
            'valides' => Bordereau::valides()->count(),
            'signes' => Bordereau::signes()->count(),
            'executes' => Bordereau::executes()->count(),
            'valeur_totale' => Bordereau::sum('valeur_totale')
        ];

        return view('bordereaux.index', compact('bordereaux', 'stats'));
    }

    /**
     * Affiche les détails d'un bordereau
     */
    public function show(Bordereau $bordereau)
    {
        $bordereau->load(['responsable', 'fournisseur', 'details.produit', 'details.lot']);

        return view('bordereaux.show', compact('bordereau'));
    }

    /**
     * Affiche le formulaire de création de bordereau
     */
    public function create(Request $request)
    {
        $fournisseurs = Fournisseur::orderBy('nom')->get();
        $type = $request->input('type', 'destruction');

        return view('bordereaux.create', compact('fournisseurs', 'type'));
    }

    /**
     * Traite la création d'un bordereau
     */
    public function store(Request $request)
    {
        $request->validate([
            'type_operation' => 'required|in:destruction,retour_fournisseur',
            'motif' => 'required|string|max:1000',
            'fournisseur_id' => 'required_if:type_operation,retour_fournisseur|exists:fournisseurs,id',
            'observations' => 'nullable|string|max:1000'
        ]);

        try {
            $bordereau = Bordereau::create([
                'numero_bordereau' => Bordereau::genererNumero($request->type_operation),
                'type_operation' => $request->type_operation,
                'date_bordereau' => now(),
                'responsable_id' => Auth::id(),
                'fournisseur_id' => $request->fournisseur_id,
                'motif' => $request->motif,
                'statut' => 'en_preparation',
                'observations' => $request->observations
            ]);

            return redirect()->route('bordereaux.show', $bordereau)
                ->with('success', '✅ Bordereau créé avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', "❌ Erreur lors de la création: {$e->getMessage()}")
                ->withInput();
        }
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit(Bordereau $bordereau)
    {
        if (!$bordereau->modifiable) {
            return redirect()->route('bordereaux.show', $bordereau)
                ->with('error', '❌ Ce bordereau ne peut plus être modifié.');
        }

        $fournisseurs = Fournisseur::orderBy('nom')->get();

        return view('bordereaux.edit', compact('bordereau', 'fournisseurs'));
    }

    /**
     * Met à jour un bordereau
     */
    public function update(Request $request, Bordereau $bordereau)
    {
        if (!$bordereau->modifiable) {
            return redirect()->route('bordereaux.show', $bordereau)
                ->with('error', '❌ Ce bordereau ne peut plus être modifié.');
        }

        $request->validate([
            'motif' => 'required|string|max:1000',
            'fournisseur_id' => 'required_if:type_operation,retour_fournisseur|exists:fournisseurs,id',
            'observations' => 'nullable|string|max:1000'
        ]);

        try {
            $bordereau->update([
                'fournisseur_id' => $request->fournisseur_id,
                'motif' => $request->motif,
                'observations' => $request->observations
            ]);

            return redirect()->route('bordereaux.show', $bordereau)
                ->with('success', '✅ Bordereau mis à jour avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', "❌ Erreur lors de la mise à jour: {$e->getMessage()}")
                ->withInput();
        }
    }

    /**
     * Valide un bordereau
     */
    public function valider(Request $request, Bordereau $bordereau)
    {
        $request->validate([
            'observations' => 'nullable|string|max:1000'
        ]);

        try {
            $success = $this->perimeService->validerBordereau(
                $bordereau,
                Auth::user(),
                $request->observations
            );

            $message = $success
                ? "✅ Bordereau validé avec succès."
                : "❌ Erreur lors de la validation.";

            return redirect()->back()->with($success ? 'success' : 'error', $message);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', "❌ Erreur: {$e->getMessage()}");
        }
    }

    /**
     * Signe un bordereau
     */
    public function signer(Request $request, Bordereau $bordereau)
    {
        if (!$bordereau->signable) {
            return redirect()->back()->with('error', '❌ Ce bordereau ne peut pas être signé.');
        }

        $request->validate([
            'signataire' => 'required|string|max:255',
            'observations' => 'nullable|string|max:1000'
        ]);

        try {
            $bordereau->signer($request->signataire, $request->observations);

            return redirect()->back()->with('success', '✅ Bordereau signé avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', "❌ Erreur: {$e->getMessage()}");
        }
    }

    /**
     * Exécute un bordereau
     */
    public function executer(Request $request, Bordereau $bordereau)
    {
        if (!$bordereau->executable) {
            return redirect()->back()->with('error', '❌ Ce bordereau ne peut pas être exécuté.');
        }

        $request->validate([
            'observations' => 'nullable|string|max:1000'
        ]);

        try {
            $bordereau->executer(Auth::user(), $request->observations);

            return redirect()->back()->with('success', '✅ Bordereau exécuté avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', "❌ Erreur: {$e->getMessage()}");
        }
    }

    /**
     * Annule un bordereau
     */
    public function annuler(Request $request, Bordereau $bordereau)
    {
        $request->validate([
            'motif_annulation' => 'required|string|max:1000'
        ]);

        try {
            $bordereau->annuler(Auth::user(), $request->motif_annulation);

            return redirect()->back()->with('success', '✅ Bordereau annulé avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', "❌ Erreur: {$e->getMessage()}");
        }
    }

    /**
     * Ajoute un produit au bordereau
     */
    public function ajouterProduit(Request $request, Bordereau $bordereau)
    {
        if (!$bordereau->modifiable) {
            return response()->json(['error' => 'Bordereau non modifiable'], 403);
        }

        $request->validate([
            'lot_id' => 'required|exists:lots,id',
            'quantite' => 'required|integer|min:1',
            'observations' => 'nullable|string|max:500'
        ]);

        try {
            $lot = \App\Models\Lot::find($request->lot_id);
            $detail = $bordereau->ajouterProduit(
                $lot,
                $request->quantite,
                $request->observations
            );

            $bordereau->calculerValeurTotale();

            return response()->json([
                'success' => true,
                'message' => '✅ Produit ajouté avec succès.',
                'detail' => $detail->load(['produit', 'lot'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "❌ Erreur: {$e->getMessage()}"
            ], 500);
        }
    }

    /**
     * Supprime un produit du bordereau
     */
    public function supprimerProduit(Bordereau $bordereau, BordereauDetail $detail)
    {
        if (!$bordereau->modifiable) {
            return response()->json(['error' => 'Bordereau non modifiable'], 403);
        }

        try {
            $detail->delete();
            $bordereau->calculerValeurTotale();

            return response()->json([
                'success' => true,
                'message' => '✅ Produit supprimé avec succès.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "❌ Erreur: {$e->getMessage()}"
            ], 500);
        }
    }

    /**
     * Génère un PDF du bordereau
     */
    public function genererPDF(Bordereau $bordereau)
    {
        $bordereau->load(['responsable', 'fournisseur', 'details.produit', 'details.lot']);

        // Ici on utiliserait une bibliothèque comme DomPDF ou Snappy
        // Pour l'instant, on retourne une vue HTML
        return view('bordereaux.pdf', compact('bordereau'));
    }

    /**
     * Export des bordereaux en CSV
     */
    public function exportCSV(Request $request)
    {
        $dateDebut = $request->input('date_debut', now()->subMonth());
        $dateFin = $request->input('date_fin', now());

        if (is_string($dateDebut)) {
            $dateDebut = Carbon::parse($dateDebut);
        }
        if (is_string($dateFin)) {
            $dateFin = Carbon::parse($dateFin);
        }

        $bordereaux = Bordereau::periode($dateDebut, $dateFin)
            ->with(['responsable', 'fournisseur'])
            ->orderBy('date_bordereau', 'desc')
            ->get();

        $csv = "Numéro,Type,Date,Statut,Responsable,Fournisseur,Motif,Valeur Totale,Date Signature,Signataire\n";

        foreach ($bordereaux as $bordereau) {
            $csv .= sprintf(
                "\"%s\",\"%s\",\"%s\",\"%s\",\"%s\",\"%s\",\"%s\",\"%s\",\"%s\",\"%s\"\n",
                $bordereau->numero_bordereau,
                $bordereau->type_avec_icone,
                $bordereau->date_bordereau->format('d/m/Y'),
                $bordereau->statut_avec_icone,
                $bordereau->responsable->name ?? 'N/A',
                $bordereau->fournisseur->nom ?? 'N/A',
                $bordereau->motif,
                number_format($bordereau->valeur_totale, 2, ',', ' '),
                $bordereau->date_signature ? $bordereau->date_signature->format('d/m/Y H:i') : 'N/A',
                $bordereau->signataire ?? 'N/A'
            );
        }

        $filename = "bordereaux_{$dateDebut->format('Y-m-d')}_{$dateFin->format('Y-m-d')}.csv";

        return response($csv)
            ->header('Content-Type', 'text/csv; charset=utf-8')
            ->header('Content-Disposition', "attachment; filename={$filename}")
            ->header('Content-Length', strlen($csv));
    }

    /**
     * API: Liste des bordereaux
     */
    public function apiIndex(Request $request)
    {
        $query = Bordereau::with(['responsable', 'fournisseur']);

        if ($request->has('type')) {
            $query->where('type_operation', $request->type);
        }

        if ($request->has('statut')) {
            $query->where('statut', $request->statut);
        }

        $bordereaux = $query->paginate($request->input('per_page', 15));

        return response()->json($bordereaux);
    }

    /**
     * API: Statistiques des bordereaux
     */
    public function apiStatistiques()
    {
        return response()->json([
            'total' => Bordereau::count(),
            'par_type' => Bordereau::selectRaw('type_operation, COUNT(*) as count')
                ->groupBy('type_operation')->pluck('count', 'type_operation'),
            'par_statut' => Bordereau::selectRaw('statut, COUNT(*) as count')
                ->groupBy('statut')->pluck('count', 'statut'),
            'valeur_totale' => Bordereau::sum('valeur_totale'),
            'ce_mois' => Bordereau::whereMonth('created_at', now()->month)->count()
        ]);
    }
}
