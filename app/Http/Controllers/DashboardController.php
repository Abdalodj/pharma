<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AlertService;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Fournisseur;
use App\Models\User;
use App\Models\Produit;
use App\Models\MouvementStock;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Affichage du tableau de bord selon le rôle
     */
    public function index(AlertService $alertService)
    {
        $user = Auth::user();

        // Récupération des alertes
        $produitsEnAlerteDeStock = $alertService->getProduitsEnAlerteDeStock();
        $lotsEnAlerteDePeremption = $alertService->getLotsEnAlerteDePeremption();

        // Données spécifiques selon le rôle
        if ($user->isGerante()) {
            return $this->dashboardGerante($produitsEnAlerteDeStock, $lotsEnAlerteDePeremption);
        } else {
            return $this->dashboardAssistant($produitsEnAlerteDeStock, $lotsEnAlerteDePeremption);
        }
    }

    /**
     * Dashboard pour la gérante
     */
    private function dashboardGerante($produitsEnAlerteDeStock, $lotsEnAlerteDePeremption)
    {
        // Statistiques complètes pour la gérante
        $stats = [
            'valeur_stock' => $this->calculerValeurStock(),
            'total_users' => User::count(),
            'users_actifs' => User::where('role', '!=', null)->count(),
            'categories_actives' => Category::count(),
            'fournisseurs_actifs' => Fournisseur::where('statut', 'actif')->count(),
        ];

        $mouvementsDuJour = MouvementStock::with(['lot.produit', 'user'])
            ->whereDate('created_at', Carbon::today())
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard', compact('stats', 'produitsEnAlerteDeStock', 'lotsEnAlerteDePeremption', 'mouvementsDuJour'));
    }

    /**
     * Dashboard pour l'assistant
     */
    private function dashboardAssistant($produitsEnAlerteDeStock, $lotsEnAlerteDePeremption)
    {
        // Statistiques limitées pour l'assistant
        $stats = [
            'valeur_stock' => $this->calculerValeurStock(),
            'categories_actives' => Category::count(),
            'fournisseurs_actifs' => Fournisseur::where('statut', 'actif')->count(),
        ];

        $mouvementsDuJour = MouvementStock::with(['lot.produit', 'user'])
            ->whereDate('created_at', Carbon::today())
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard', compact('stats', 'produitsEnAlerteDeStock', 'lotsEnAlerteDePeremption', 'mouvementsDuJour'));
    }

    /**
     * Calculer la valeur totale du stock
     */
    private function calculerValeurStock()
    {
        $valeurTotale = 0;

        $produits = Produit::with('lots')->get();

        foreach ($produits as $produit) {
            $stockTotal = $produit->lots()
                ->where('statut', 'valide')
                ->sum('quantite_actuelle');

            $valeurTotale += $stockTotal * $produit->prix_achat;
        }

        return $valeurTotale;
    }
}
