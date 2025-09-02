<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use App\Models\Lot;
use App\Models\Fournisseur;
use App\Models\MouvementStock;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class ReceptionController extends Controller
{
    /**
     * Affiche la liste des réceptions
     */
    public function index()
    {
        $receptions = MouvementStock::with(['lot.produit', 'lot.fournisseur', 'user'])
            ->where('type_mouvement', 'entree')
            ->where('reference_document', 'like', 'RECEPTION-%')
            ->latest('date_mouvement')
            ->paginate(15);

        return view('receptions.index', compact('receptions'));
    }

    /**
     * Affiche le formulaire de nouvelle réception
     */
    public function create()
    {
        $produits = Produit::actif()->orderBy('nom')->get();
        $fournisseurs = Fournisseur::where('actif', true)->orderBy('nom')->get();

        return view('receptions.create', compact('produits', 'fournisseurs'));
    }

    /**
     * Enregistre une nouvelle réception de livraison
     */
    public function store(Request $request)
    {
        $validated = $this->validerDonneesReception($request);

        try {
            DB::transaction(function () use ($validated) {
                $referenceReception = $this->genererReferenceReception();

                foreach ($validated['lots'] as $lotData) {
                    $this->creerLotEtMouvement($lotData, $validated, $referenceReception);
                }
            });

            return redirect()->route('receptions.index')
                ->with('success', 'Réception enregistrée avec succès. ' . count($validated['lots']) . ' lot(s) ajouté(s).');

        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Erreur lors de la réception: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'data' => $validated
            ]);
            return back()->with('error', 'Une erreur est survenue lors de l\'enregistrement : ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Affiche les détails d'une réception
     */
    public function show(string $reference)
    {
        $mouvements = MouvementStock::with(['lot.produit', 'lot.fournisseur', 'user'])
            ->where('reference_document', $reference)
            ->where('type_mouvement', 'entree')
            ->get();

        if ($mouvements->isEmpty()) {
            abort(404, 'Réception non trouvée');
        }

        return view('receptions.show', compact('mouvements', 'reference'));
    }

    /**
     * Valide les données de réception
     */
    private function validerDonneesReception(Request $request): array
    {
        return $request->validate([
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'date_reception' => 'required|date|before_or_equal:today',
            'reference_livraison' => 'nullable|string|max:255',
            'notes_reception' => 'nullable|string|max:1000',

            'lots' => 'required|array|min:1',
            'lots.*.produit_id' => 'required|exists:produits,id',
            'lots.*.numero_lot' => 'required|string|max:100',
            'lots.*.date_peremption' => 'required|date|after:today',
            'lots.*.quantite_recue' => 'required|integer|min:1',
            'lots.*.prix_achat_unitaire' => 'required|numeric|min:0',
        ], [
            'date_reception.before_or_equal' => 'La date de réception ne peut pas être dans le futur.',
            'lots.*.date_peremption.after' => 'La date de péremption doit être dans le futur.',
            'lots.*.numero_lot.required' => 'Le numéro de lot est obligatoire.',
            'lots.*.quantite_recue.min' => 'La quantité reçue doit être d\'au moins 1.',
        ]);
    }

    /**
     * Génère une référence unique pour la réception
     */
    private function genererReferenceReception(): string
    {
        return 'RECEPTION-' . now()->format('Ymd-His') . '-' . Auth::id();
    }

    /**
     * Crée un lot et son mouvement d'entrée associé
     */
    private function creerLotEtMouvement(array $lotData, array $receptionData, string $reference): void
    {
        // Vérification de l'unicité du numéro de lot pour ce produit
        $lotExistant = Lot::where('numero_lot', $lotData['numero_lot'])
            ->where('produit_id', $lotData['produit_id'])
            ->first();

        if ($lotExistant) {
            throw ValidationException::withMessages([
                'lots.' . array_search($lotData, $receptionData['lots']) . '.numero_lot' =>
                'Le numéro de lot "' . $lotData['numero_lot'] . '" existe déjà pour ce produit.'
            ]);
        }

        // Création du lot
        $lot = Lot::create([
            'numero_lot' => $lotData['numero_lot'],
            'produit_id' => $lotData['produit_id'],
            'fournisseur_id' => $receptionData['fournisseur_id'],
            'date_peremption' => $lotData['date_peremption'],
            'date_reception' => $receptionData['date_reception'],
            'quantite_initiale' => $lotData['quantite_recue'],
            'quantite_actuelle' => $lotData['quantite_recue'],
            'prix_achat_unitaire' => $lotData['prix_achat_unitaire'],
            'statut' => 'valide',
            'notes' => $receptionData['notes_reception'] ?? null,
        ]);

        // Création du mouvement d'entrée
        MouvementStock::create([
            'lot_id' => $lot->id,
            'user_id' => Auth::id(),
            'type_mouvement' => 'entree',
            'quantite' => $lotData['quantite_recue'], // POSITIF pour les entrées
            'prix_unitaire' => $lotData['prix_achat_unitaire'],
            'reference_document' => $reference,
            'motif' => 'Réception livraison',
            'notes' => "Réception - Ref: " . ($receptionData['reference_livraison'] ?? 'N/A') . " - Lot: " . $lotData['numero_lot'],
            'date_mouvement' => $receptionData['date_reception'],
        ]);
    }

    /**
     * API - Obtient les informations d'un produit pour la réception
     */
    public function getProduitInfo(Produit $produit)
    {
        return response()->json([
            'success' => true,
            'produit' => [
                'id' => $produit->id,
                'nom' => $produit->nom,
                'code_produit' => $produit->code_produit,
                'unite_mesure' => $produit->unite_mesure ?? 'unité',
                'prix_achat' => $produit->prix_achat,
                'stock_actuel' => $produit->stock_total,
                'seuil_minimum' => $produit->seuil_minimum,
            ]
        ]);
    }

    /**
     * API - Génère un numéro de lot automatique
     */
    public function genererNumeroLot(Request $request)
    {
        $produitId = $request->input('produit_id');
        $dateReception = $request->input('date_reception', now()->format('Y-m-d'));

        $produit = Produit::find($produitId);
        if (!$produit) {
            return response()->json(['error' => 'Produit non trouvé'], 404);
        }

        // Génération du numéro : CODE_PRODUIT-YYYYMMDD-XXX
        $prefix = strtoupper($produit->code_produit) . '-' . Carbon::parse($dateReception)->format('Ymd');

        // Trouve le prochain numéro séquentiel
        $dernierLot = Lot::where('numero_lot', 'like', $prefix . '-%')
            ->orderBy('numero_lot', 'desc')
            ->first();

        $sequence = 1;
        if ($dernierLot) {
            $parts = explode('-', $dernierLot->numero_lot);
            $sequence = (int)end($parts) + 1;
        }

        $numeroLot = $prefix . '-' . str_pad($sequence, 3, '0', STR_PAD_LEFT);

        return response()->json([
            'success' => true,
            'numero_lot' => $numeroLot
        ]);
    }
}
