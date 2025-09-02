<?php

namespace App\View\Composers;

use Illuminate\View\View;
use App\Models\Produit;
use App\Models\Lot;
use Carbon\Carbon;

class HeaderComposer
{
    /**
     * Bind data to the header view.
     */
    public function compose(View $view): void
    {
        // Compter les notifications non lues
        $notifications_count = $this->getNotificationsCount();
        
        // Récupérer les notifications récentes
        $recent_notifications = $this->getRecentNotifications();

        $view->with([
            'notifications_count' => $notifications_count,
            'recent_notifications' => $recent_notifications
        ]);
    }

    /**
     * Compter les notifications non lues
     */
    private function getNotificationsCount(): int
    {
        try {
            $count = 0;

            // Produits en stock faible
            $count += Produit::whereColumn('quantite_stock', '<=', 'seuil_alerte')->count();

            // Lots expirant dans 30 jours
            $count += Lot::where('date_expiration', '<=', Carbon::now()->addDays(30))
                ->where('quantite_restante', '>', 0)
                ->count();

            return $count;
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Récupérer les notifications récentes
     */
    private function getRecentNotifications()
    {
        try {
            $notifications = collect();

            // Notifications de stock faible
            $produitsStockFaible = Produit::whereColumn('quantite_stock', '<=', 'seuil_alerte')
                ->orderBy('quantite_stock', 'asc')
                ->limit(3)
                ->get();

            foreach ($produitsStockFaible as $produit) {
                $notifications->push((object)[
                    'id' => 'stock_' . $produit->id,
                    'type' => $produit->quantite_stock <= ($produit->seuil_alerte / 2) ? 'danger' : 'warning',
                    'category' => 'stock',
                    'title' => 'Stock faible',
                    'message' => $produit->nom,
                    'details' => "Quantité: {$produit->quantite_stock}",
                    'url' => route('produits.show', $produit->id),
                    'created_at' => Carbon::now()
                ]);
            }

            // Notifications d'expiration
            $lotsExpirant = Lot::where('date_expiration', '<=', Carbon::now()->addDays(30))
                ->where('quantite_restante', '>', 0)
                ->with('produit')
                ->orderBy('date_expiration', 'asc')
                ->limit(3)
                ->get();

            foreach ($lotsExpirant as $lot) {
                $daysUntilExpiry = Carbon::now()->diffInDays($lot->date_expiration, false);
                $notifications->push((object)[
                    'id' => 'expiry_' . $lot->id,
                    'type' => $daysUntilExpiry <= 7 ? 'danger' : 'warning',
                    'category' => 'expiration',
                    'title' => $daysUntilExpiry <= 0 ? 'Produit expiré' : 'Expiration proche',
                    'message' => $lot->produit->nom ?? 'Produit inconnu',
                    'details' => "Lot {$lot->numero_lot}",
                    'url' => '#',
                    'created_at' => Carbon::now()
                ]);
            }

            return $notifications->sortByDesc('created_at')->take(5);

        } catch (\Exception $e) {
            return collect();
        }
    }
}
