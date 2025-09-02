<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use App\Models\MouvementStock;
use App\Models\Fournisseur;
use App\Models\User;

class SearchController extends Controller
{
    /**
     * Recherche globale dans l'application
     */
    public function globalSearch(Request $request)
    {
        $query = $request->get('q', '');

        if (strlen($query) < 2) {
            return response()->json([
                'query' => $query,
                'results' => [],
                'total' => 0
            ]);
        }

        $results = [
            'produits' => [],
            'fournisseurs' => [],
            'mouvements' => [],
            'utilisateurs' => []
        ];

        try {
            // Recherche dans les produits
            $produits = Produit::where('nom', 'LIKE', "%{$query}%")
                ->orWhere('dci', 'LIKE', "%{$query}%")
                ->orWhere('forme', 'LIKE', "%{$query}%")
                ->orWhere('dosage', 'LIKE', "%{$query}%")
                ->orWhere('code_produit', 'LIKE', "%{$query}%")
                ->limit(5)
                ->get(['id', 'nom', 'dci', 'forme', 'dosage', 'prix_vente']);
                
            foreach ($produits as $produit) {
                $results['produits'][] = [
                    'id' => $produit->id,
                    'title' => $produit->nom,
                    'subtitle' => "{$produit->dci} - {$produit->forme} {$produit->dosage}",
                    'price' => number_format($produit->prix_vente ?? 0, 0, ',', ' ') . ' FCFA',
                    'url' => route('produits.show', $produit->id),
                    'icon' => 'bx-capsule',
                    'type' => 'Produit'
                ];
            }

            // Recherche dans les fournisseurs
            $fournisseurs = Fournisseur::where('nom', 'LIKE', "%{$query}%")
                ->orWhere('contact_principal', 'LIKE', "%{$query}%")
                ->orWhere('adresse', 'LIKE', "%{$query}%")
                ->limit(3)
                ->get(['id', 'nom', 'contact_principal', 'adresse']);

            foreach ($fournisseurs as $fournisseur) {
                $results['fournisseurs'][] = [
                    'id' => $fournisseur->id,
                    'title' => $fournisseur->nom,
                    'subtitle' => $fournisseur->contact_principal,
                    'description' => $fournisseur->adresse,
                    'url' => route('fournisseurs.show', $fournisseur->id),
                    'icon' => 'bx-building',
                    'type' => 'Fournisseur'
                ];
            }

            // Recherche dans les mouvements récents (si l'utilisateur recherche par numéro)
            if (is_numeric($query)) {
                $mouvements = MouvementStock::where('id', 'LIKE', "%{$query}%")
                    ->with(['produit', 'user'])
                    ->orderBy('created_at', 'desc')
                    ->limit(3)
                    ->get();

                foreach ($mouvements as $mouvement) {
                    $results['mouvements'][] = [
                        'id' => $mouvement->id,
                        'title' => "Mouvement #{$mouvement->id}",
                        'subtitle' => "{$mouvement->produit->nom} - {$mouvement->type}",
                        'description' => "Qté: {$mouvement->quantite} - {$mouvement->created_at->format('d/m/Y')}",
                        'url' => route('mouvements.show', $mouvement->id),
                        'icon' => $mouvement->type === 'entree' ? 'bx-log-in' : 'bx-log-out',
                        'type' => 'Mouvement'
                    ];
                }
            }

            // Recherche dans les utilisateurs (optionnel)
            try {
                $users = User::where('name', 'LIKE', "%{$query}%")
                    ->orWhere('email', 'LIKE', "%{$query}%")
                    ->limit(3)
                    ->get(['id', 'name', 'email']);

                foreach ($users as $user) {
                    $results['utilisateurs'][] = [
                        'id' => $user->id,
                        'title' => $user->name,
                        'subtitle' => $user->email,
                        'description' => 'Utilisateur',
                        'url' => '#',
                        'icon' => 'bx-user',
                        'type' => 'Utilisateur'
                    ];
                }
            } catch (\Exception $e) {
                // Ignorer les erreurs pour les utilisateurs
            }

            $total = array_sum(array_map('count', $results));

            return response()->json([
                'query' => $query,
                'results' => $results,
                'total' => $total,
                'suggestions' => $this->generateSuggestions($query)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'err' => $e->getMessage(),
                'query' => $query,
                'results' => [],
                'total' => 0,
                'error' => 'Erreur lors de la recherche'
            ], 500);
        }
    }

    /**
     * Générer des suggestions de recherche
     */
    private function generateSuggestions($query)
    {
        $suggestions = [];

        // Suggestions basées sur des termes fréquents
        $commonTerms = [
            'paracetamol', 'aspirine', 'ibuprofène', 'amoxicilline',
            'doliprane', 'ventes', 'stock', 'expiration', 'reception'
        ];

        foreach ($commonTerms as $term) {
            if (stripos($term, $query) !== false && $term !== $query) {
                $suggestions[] = $term;
            }
        }

        return array_slice($suggestions, 0, 3);
    }
}
