<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lot;
use App\Models\Produit;
use App\Models\Fournisseur;
use App\Models\MouvementStock;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LotController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Lot::with(['produit.category', 'fournisseur']);

        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtre par expiration
        if ($request->filled('expiration')) {
            switch ($request->expiration) {
                case 'expire':
                    $query->expire();
                    break;
                case 'proche':
                    $query->expirationProche(30);
                    break;
            }
        }

        // Filtre par produit
        if ($request->filled('produit')) {
            $query->where('produit_id', $request->produit);
        }

        // Recherche par numéro de lot ou fournisseur
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('numero_lot', 'like', "%{$search}%")
                  ->orWhereHas('fournisseur', function($fq) use ($search) {
                      $fq->where('nom', 'like', "%{$search}%")
                        ->orWhere('code_fournisseur', 'like', "%{$search}%");
                  })
                  ->orWhereHas('produit', function($pq) use ($search) {
                      $pq->where('nom', 'like', "%{$search}%")
                        ->orWhere('code_produit', 'like', "%{$search}%");
                  });
            });
        }

        // Tri des résultats
        $sortField = $request->get('sort', 'date_peremption');
        $sortDirection = $request->get('direction', 'asc');

        $allowedSorts = ['numero_lot', 'date_peremption', 'quantite_actuelle', 'statut'];
        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortDirection);
        } else {
            $query->orderBy('date_peremption', 'asc');
        }

        // Pagination avec paramètres de requête
        $lots = $query->paginate(15)->appends($request->query());

        return view('lots.index', compact('lots'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $produits = Produit::actif()->get();
        $fournisseurs = Fournisseur::actif()->get();

        return view('lots.create', compact('produits', 'fournisseurs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero_lot' => 'required|string|max:255',
            'produit_id' => 'required|exists:produits,id',
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'date_peremption' => 'required|date|after:today',
            'date_reception' => 'required|date|before_or_equal:today',
            'quantite_initiale' => 'required|integer|min:1',
            'prix_achat_unitaire' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            // Créer le lot
            $validated['quantite_actuelle'] = $validated['quantite_initiale'];
            $validated['statut'] = 'valide';

            $lot = Lot::create($validated);

            // Créer le mouvement d'entrée
            MouvementStock::create([
                'lot_id' => $lot->id,
                'user_id' => Auth::id(),
                'type_mouvement' => 'entree',
                'quantite' => $validated['quantite_initiale'],
                'prix_unitaire' => $validated['prix_achat_unitaire'],
                'motif' => 'Réception livraison',
                'date_mouvement' => $validated['date_reception'],
            ]);
        });

        return redirect()->route('lots.index')
            ->with('success', 'Lot créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lot $lot)
    {
        $lot->load(['produit.category', 'fournisseur', 'mouvements.user']);

        return view('lots.show', compact('lot'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lot $lot)
    {
        $produits = Produit::actif()->get();
        $fournisseurs = Fournisseur::actif()->get();

        return view('lots.edit', compact('lot', 'produits', 'fournisseurs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lot $lot)
    {
        $validated = $request->validate([
            'numero_lot' => 'required|string|max:255',
            'date_peremption' => 'required|date',
            'statut' => 'required|in:valide,quarantaine,retourne,detruit',
            'notes' => 'nullable|string',
        ]);

        $lot->update($validated);

        return redirect()->route('lots.index')
            ->with('success', 'Lot mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lot $lot)
    {
        // Vérifier s'il y a des mouvements associés
        if ($lot->mouvements()->count() > 0) {
            return redirect()->route('lots.index')
                ->with('error', 'Impossible de supprimer ce lot car il a des mouvements associés.');
        }

        $lot->delete();

        return redirect()->route('lots.index')
            ->with('success', 'Lot supprimé avec succès.');
    }

    /**
     * Mettre un lot en quarantaine
     */
    public function quarantaine(Lot $lot)
    {
        $lot->update(['statut' => 'quarantaine']);

        return redirect()->back()
            ->with('success', 'Lot mis en quarantaine.');
    }
}
