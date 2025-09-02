<?php

namespace App\Http\Controllers;

use App\Models\RegistrePerime;
use App\Models\Bordereau;
use App\Models\Fournisseur;
use App\Services\PerimeService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Carbon\Carbon;

class PerimeController extends Controller
{
    protected PerimeService $perimeService;

    public function __construct(PerimeService $perimeService)
    {
        $this->perimeService = $perimeService;
    }

    /**
     * Affiche la liste des produits périmés
     */
    public function index(Request $request)
    {
        $query = RegistrePerime::with(['produit', 'lot', 'responsable'])
            ->orderBy('date_peremption', 'desc');

        // Filtres
        if ($request->filled('action')) {
            $query->where('action_realisee', $request->action);
        }

        if ($request->filled('date_debut')) {
            $query->where('date_peremption', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->where('date_peremption', '<=', $request->date_fin);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('numero_lot', 'like', "%{$search}%")
                  ->orWhereHas('produit', function($q) use ($search) {
                      $q->where('nom', 'like', "%{$search}%");
                  });
            });
        }

        $registres = $query->paginate(20);

        // Statistiques
        $stats = [
            'total' => RegistrePerime::count(),
            'en_attente' => RegistrePerime::enAttente()->count(),
            'en_quarantaine' => RegistrePerime::enQuarantaine()->count(),
            'traites' => RegistrePerime::traites()->count(),
            'valeur_totale' => RegistrePerime::sum('valeur_perimee')
        ];

        return view('perimes.index', compact('registres', 'stats'));
    }

    /**
     * Affiche les détails d'un produit périmé
     */
    public function show(RegistrePerime $perime)
    {
        $perime->load(['produit', 'lot', 'responsable']);

        return view('perimes.show', compact('perime'));
    }

    /**
     * Détecte et enregistre les nouveaux lots périmés
     */
    public function detecter(Request $request)
    {
        $nouveauxRegistres = $this->perimeService->detecterEtEnregistrerLotsPérimes(auth()->user());

        $message = $nouveauxRegistres->count() > 0
            ? "✅ {$nouveauxRegistres->count()} nouveau(x) lot(s) périmé(s) détecté(s) et mis en quarantaine."
            : "ℹ️ Aucun nouveau lot périmé détecté.";

        return redirect()->back()->with('success', $message);
    }

    /**
     * Met un produit périmé en quarantaine
     */
    public function mettreEnQuarantaine(Request $request, RegistrePerime $perime)
    {
        $request->validate([
            'observations' => 'nullable|string|max:1000'
        ]);

        $success = $this->perimeService->mettreEnQuarantaine(
            $perime,
            auth()->user(),
            $request->observations
        );

        $message = $success
            ? "✅ Produit mis en quarantaine avec succès."
            : "❌ Erreur lors de la mise en quarantaine.";

        return redirect()->back()->with($success ? 'success' : 'error', $message);
    }

    /**
     * Affiche le formulaire de création de bordereau
     */
    public function creerBordereau(Request $request)
    {
        $registreIds = $request->input('registres', []);

        if (empty($registreIds)) {
            return redirect()->back()->with('error', '❌ Veuillez sélectionner au moins un produit.');
        }

        $registres = RegistrePerime::whereIn('id', $registreIds)
            ->where('action_realisee', 'quarantaine')
            ->with(['produit', 'lot'])
            ->get();

        if ($registres->isEmpty()) {
            return redirect()->back()->with('error', '❌ Aucun produit en quarantaine sélectionné.');
        }

        $fournisseurs = Fournisseur::orderBy('nom')->get();
        $valeurTotale = $registres->sum('valeur_perimee');

        return view('perimes.creer-bordereau', compact('registres', 'fournisseurs', 'valeurTotale'));
    }

    /**
     * Traite la création d'un bordereau
     */
    public function stockerBordereau(Request $request)
    {
        $request->validate([
            'type_operation' => 'required|in:destruction,retour_fournisseur',
            'registres' => 'required|array|min:1',
            'motif' => 'nullable|string|max:1000',
            'fournisseur_id' => 'required_if:type_operation,retour_fournisseur|exists:fournisseurs,id'
        ]);

        try {
            if ($request->type_operation === 'destruction') {
                $bordereau = $this->perimeService->creerBordereauDestruction(
                    $request->registres,
                    auth()->user(),
                    $request->motif
                );
            } else {
                $bordereau = $this->perimeService->creerBordereauRetour(
                    $request->registres,
                    auth()->user(),
                    $request->fournisseur_id,
                    $request->motif
                );
            }

            return redirect()->route('bordereaux.show', $bordereau)
                ->with('success', '✅ Bordereau créé avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', "❌ Erreur lors de la création du bordereau: {$e->getMessage()}")
                ->withInput();
        }
    }

    /**
     * Traitement automatique des lots périmés
     */
    public function traiterAutomatiquement(Request $request)
    {
        $resultats = $this->perimeService->traiterAutomatiquementLotsPérimes(auth()->user());

        $message = "🤖 Traitement automatique terminé:\n";
        $message .= "• {$resultats['lots_detectes']} lots périmés détectés\n";
        $message .= "• {$resultats['lots_quarantaine']} lots mis en quarantaine\n";
        $message .= "• {$resultats['bordereaux_crees']} bordereaux créés";

        if (!empty($resultats['erreurs'])) {
            $message .= "\n⚠️ Erreurs: " . implode(', ', $resultats['erreurs']);
        }

        return redirect()->back()->with('info', $message);
    }

    /**
     * Affiche le rapport des lots proches de l'expiration
     */
    public function rapportProchesExpiration(Request $request)
    {
        $joursAvant = $request->input('jours', 30);
        $rapport = $this->perimeService->genererRapportProchesExpiration($joursAvant);

        return view('perimes.rapport-proches-expiration', compact('rapport', 'joursAvant'));
    }

    /**
     * Affiche les statistiques des périmés
     */
    public function statistiques(Request $request)
    {
        $dateDebut = $request->input('date_debut', now()->subMonth()->startOfMonth());
        $dateFin = $request->input('date_fin', now()->endOfMonth());

        if (is_string($dateDebut)) {
            $dateDebut = Carbon::parse($dateDebut);
        }
        if (is_string($dateFin)) {
            $dateFin = Carbon::parse($dateFin);
        }

        $stats = $this->perimeService->calculerStatistiquesPeriode($dateDebut, $dateFin);

        return view('perimes.statistiques', compact('stats', 'dateDebut', 'dateFin'));
    }

    /**
     * Actions en lot
     */
    public function actionsBatch(Request $request)
    {
        $request->validate([
            'action' => 'required|in:quarantaine,destruction,retour',
            'registres' => 'required|array|min:1',
            'observations' => 'nullable|string|max:1000',
            'fournisseur_id' => 'required_if:action,retour|exists:fournisseurs,id'
        ]);

        $registres = RegistrePerime::whereIn('id', $request->registres)->get();
        $compteur = 0;

        try {
            foreach ($registres as $registre) {
                switch ($request->action) {
                    case 'quarantaine':
                        if ($registre->action_realisee === 'en_attente') {
                            $this->perimeService->mettreEnQuarantaine(
                                $registre,
                                auth()->user(),
                                $request->observations
                            );
                            $compteur++;
                        }
                        break;

                    case 'destruction':
                        if ($registre->action_realisee === 'quarantaine') {
                            $registre->marquerPourDestruction(auth()->user(), $request->observations);
                            $compteur++;
                        }
                        break;

                    case 'retour':
                        if ($registre->action_realisee === 'quarantaine') {
                            $registre->marquerPourRetour(auth()->user(), $request->observations);
                            $compteur++;
                        }
                        break;
                }
            }

            $message = "✅ {$compteur} produit(s) traité(s) avec succès.";
            return response()->json(['success' => true, 'message' => $message]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "❌ Erreur: {$e->getMessage()}"
            ], 500);
        }
    }

    /**
     * Export des données en CSV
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

        $csv = $this->perimeService->exporterCSV($dateDebut, $dateFin);

        $filename = "perimes_{$dateDebut->format('Y-m-d')}_{$dateFin->format('Y-m-d')}.csv";

        return response($csv)
            ->header('Content-Type', 'text/csv; charset=utf-8')
            ->header('Content-Disposition', "attachment; filename={$filename}")
            ->header('Content-Length', strlen($csv));
    }

    /**
     * API: Liste des périmés avec pagination
     */
    public function apiIndex(Request $request)
    {
        $query = RegistrePerime::with(['produit', 'lot', 'responsable']);

        // Filtres API
        if ($request->has('action')) {
            $query->where('action_realisee', $request->action);
        }

        if ($request->has('urgent_only') && $request->urgent_only) {
            $query->where('date_peremption', '<=', now()->subDays(30));
        }

        $perimes = $query->paginate($request->input('per_page', 15));

        return response()->json($perimes);
    }

    /**
     * API: Statistiques rapides
     */
    public function apiStatistiques()
    {
        return response()->json([
            'total' => RegistrePerime::count(),
            'en_attente' => RegistrePerime::enAttente()->count(),
            'en_quarantaine' => RegistrePerime::enQuarantaine()->count(),
            'traites' => RegistrePerime::traites()->count(),
            'valeur_totale' => RegistrePerime::sum('valeur_perimee'),
            'bordereaux_actifs' => Bordereau::enPreparation()->count()
        ]);
    }
}
