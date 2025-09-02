<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AlertService;
use App\Models\Alerte;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AlerteController extends Controller
{
    protected AlertService $alertService;

    public function __construct(AlertService $alertService)
    {
        $this->alertService = $alertService;
    }

    /**
     * Affiche le dashboard des alertes
     */
    public function index(Request $request): View
    {
        // Récupérer les filtres
        $filtres = [
            'type' => $request->get('type'),
            'urgence' => $request->get('urgence'),
            'search' => $request->get('search')
        ];

        // Récupérer les alertes avec pagination
        $alertes = $this->alertService->getAlertesActives($filtres, 20);

        // Récupérer les statistiques
        $statistiques = $this->alertService->getStatistiquesAlertes();

        // Récupérer le résumé pour les cards
        $resume = $this->alertService->getResumeAlertes();

        return view('alertes.index', compact('alertes', 'statistiques', 'resume', 'filtres'));
    }

    /**
     * Affiche le détail d'une alerte
     */
    public function show(Alerte $alerte): View
    {
        $alerte->load(['lot.produit.category', 'produit', 'traitePar']);

        return view('alertes.show', compact('alerte'));
    }

    /**
     * Marque une alerte comme traitée
     */
    public function traiter(Request $request, Alerte $alerte): JsonResponse
    {
        if ($alerte->statut !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Cette alerte n\'est plus active'
            ], 400);
        }

        $success = $this->alertService->traiterAlerte($alerte->id, auth()->user());

        if ($success) {
            return response()->json([
                'success' => true,
                'message' => 'Alerte traitée avec succès',
                'statut' => 'traitee'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Erreur lors du traitement de l\'alerte'
        ], 500);
    }

    /**
     * Ignore une alerte
     */
    public function ignorer(Request $request, Alerte $alerte): JsonResponse
    {
        if ($alerte->statut !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Cette alerte n\'est plus active'
            ], 400);
        }

        $success = $this->alertService->ignorerAlerte($alerte->id, auth()->user());

        if ($success) {
            return response()->json([
                'success' => true,
                'message' => 'Alerte ignorée',
                'statut' => 'ignoree'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de l\'action'
        ], 500);
    }

    /**
     * Réactive une alerte
     */
    public function reactiver(Request $request, Alerte $alerte): JsonResponse
    {
        if ($alerte->statut === 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Cette alerte est déjà active'
            ], 400);
        }

        $alerte->reactiver();

        return response()->json([
            'success' => true,
            'message' => 'Alerte réactivée',
            'statut' => 'active'
        ]);
    }

    /**
     * Génère les alertes manuellement
     */
    public function generer(Request $request): JsonResponse
    {
        try {
            $stats = $this->alertService->genererToutesLesAlertes();

            return response()->json([
                'success' => true,
                'message' => 'Alertes générées avec succès',
                'statistiques' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la génération: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * API pour récupérer les statistiques en temps réel
     */
    public function statistiques(): JsonResponse
    {
        $stats = $this->alertService->getStatistiquesAlertes();

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * API pour récupérer les alertes critiques
     */
    public function critiques(): JsonResponse
    {
        $alertesCritiques = Alerte::with(['lot.produit', 'produit'])
            ->critiques()
            ->actives()
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $alertesCritiques
        ]);
    }

    /**
     * Actions en lot sur les alertes
     */
    public function actionBatch(Request $request): JsonResponse
    {
        $request->validate([
            'alertes' => 'required|array',
            'alertes.*' => 'exists:alertes,id',
            'action' => 'required|in:traiter,ignorer'
        ]);

        $alerteIds = $request->get('alertes');
        $action = $request->get('action');
        $user = auth()->user();

        $reussites = 0;
        $echecs = 0;

        foreach ($alerteIds as $alerteId) {
            $success = false;

            if ($action === 'traiter') {
                $success = $this->alertService->traiterAlerte($alerteId, $user);
            } elseif ($action === 'ignorer') {
                $success = $this->alertService->ignorerAlerte($alerteId, $user);
            }

            if ($success) {
                $reussites++;
            } else {
                $echecs++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Action effectuée: {$reussites} réussites, {$echecs} échecs",
            'reussites' => $reussites,
            'echecs' => $echecs
        ]);
    }

    /**
     * Export des alertes au format CSV
     */
    public function export(Request $request)
    {
        $filtres = [
            'type' => $request->get('type'),
            'urgence' => $request->get('urgence'),
            'search' => $request->get('search')
        ];

        // Récupérer toutes les alertes (sans pagination)
        $alertes = Alerte::with(['lot.produit', 'produit', 'traitePar'])
            ->actives()
            ->when($filtres['type'], fn($q) => $q->where('type_alerte', $filtres['type']))
            ->when($filtres['urgence'], fn($q) => $q->where('niveau_urgence', $filtres['urgence']))
            ->when($filtres['search'], function($q) use ($filtres) {
                $search = $filtres['search'];
                $q->where(function($query) use ($search) {
                    $query->where('titre', 'like', "%{$search}%")
                          ->orWhere('message', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("FIELD(niveau_urgence, 'critical', 'danger', 'warning', 'info')")
            ->get();

        $fileName = 'alertes_' . now()->format('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function() use ($alertes) {
            $file = fopen('php://output', 'w');

            // Headers CSV
            fputcsv($file, [
                'ID',
                'Type',
                'Titre',
                'Message',
                'Niveau Urgence',
                'Statut',
                'Produit',
                'Lot',
                'Date Échéance',
                'Jours Restants',
                'Date Création',
                'Date Traitement',
                'Traité Par'
            ]);

            // Données
            foreach ($alertes as $alerte) {
                fputcsv($file, [
                    $alerte->id,
                    $alerte->type_alerte,
                    $alerte->titre,
                    $alerte->message,
                    $alerte->niveau_urgence,
                    $alerte->statut,
                    $alerte->produit ? $alerte->produit->nom : ($alerte->lot ? $alerte->lot->produit->nom : ''),
                    $alerte->lot ? $alerte->lot->numero_lot : '',
                    $alerte->date_echeance ? $alerte->date_echeance->format('d/m/Y') : '',
                    $alerte->jours_restants,
                    $alerte->created_at->format('d/m/Y H:i'),
                    $alerte->date_traitement ? $alerte->date_traitement->format('d/m/Y H:i') : '',
                    $alerte->traitePar ? $alerte->traitePar->name : ''
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
