<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use App\Models\Category;

class ProduitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produits = Produit::with(['category', 'lots'])
            ->paginate(15);

        return view('produits.index', compact('produits'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::actif()->get();
        return view('produits.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'code_produit' => 'required|string|max:50|unique:produits',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'unite_mesure' => 'required|string|max:20',
            'prix_achat' => 'nullable|numeric|min:0',
            'prix_vente' => 'nullable|numeric|min:0',
            'seuil_minimum' => 'required|integer|min:0',
            'code_barre' => 'nullable|string',
            'prescription_obligatoire' => 'boolean',
        ]);

        Produit::create($validated);

        return redirect()->route('produits.index')
            ->with('success', 'Produit créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Produit $produit)
    {
        $produit->load(['category', 'lots.fournisseur', 'mouvements.user']);

        return view('produits.show', compact('produit'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produit $produit)
    {
        $categories = Category::actif()->get();
        return view('produits.edit', compact('produit', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produit $produit)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'code_produit' => 'required|string|max:50|unique:produits,code_produit,' . $produit->id,
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'unite_mesure' => 'required|string|max:20',
            'prix_achat' => 'nullable|numeric|min:0',
            'prix_vente' => 'nullable|numeric|min:0',
            'seuil_minimum' => 'required|integer|min:0',
            'code_barre' => 'nullable|string',
            'prescription_obligatoire' => 'boolean',
            'actif' => 'boolean',
        ]);

        $produit->update($validated);

        return redirect()->route('produits.index')
            ->with('success', 'Produit mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produit $produit)
    {
        // Vérifier s'il y a des lots associés
        if ($produit->lots()->count() > 0) {
            return redirect()->route('produits.index')
                ->with('error', 'Impossible de supprimer ce produit car il a des lots associés.');
        }

        $produit->delete();

        return redirect()->route('produits.index')
            ->with('success', 'Produit supprimé avec succès.');
    }
}
