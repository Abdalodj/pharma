<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use App\Models\Lot;
use Carbon\Carbon;

class NotificationController extends Controller
{
    /**
     * Récupérer les notifications pour l'API
     */
    public function index(Request $request)
    {
        try {
            $notifications = collect();

            // Notifications de stock faible
            $produitsStockFaible = Produit::whereColumn('quantite_stock', '<=', 'seuil_alerte')
                ->orderBy('quantite_stock', 'asc')
                ->limit(5)
                ->get();

            foreach ($produitsStockFaible as $produit) {
                $notifications->push([
                    'id' => 'stock_' . $produit->id,
                    'type' => 'warning',
                    'category' => 'stock',
                    'title' => 'Stock faible',
                    'message' => "Stock faible pour {$produit->nom}",
                    'details' => "Quantité restante: {$produit->quantite_stock}",
                    'url' => route('produits.show', $produit->id),
                    'created_at' => Carbon::now(),
                    'priority' => $produit->quantite_stock <= ($produit->seuil_alerte / 2) ? 'high' : 'medium'
                ]);
            }

            // Notifications d'expiration
            $lotsExpirant = Lot::where('date_expiration', '<=', Carbon::now()->addDays(30))
                ->where('quantite_restante', '>', 0)
                ->with('produit')
                ->orderBy('date_expiration', 'asc')
                ->limit(5)
                ->get();

            foreach ($lotsExpirant as $lot) {
                $daysUntilExpiry = Carbon::now()->diffInDays($lot->date_expiration, false);
                $notifications->push([
                    'id' => 'expiry_' . $lot->id,
                    'type' => $daysUntilExpiry <= 7 ? 'danger' : 'warning',
                    'category' => 'expiration',
                    'title' => $daysUntilExpiry <= 0 ? 'Produit expiré' : 'Expiration proche',
                    'message' => "Lot {$lot->numero_lot} - {$lot->produit->nom}",
                    'details' => $daysUntilExpiry <= 0 
                        ? "Expiré depuis " . abs($daysUntilExpiry) . " jour(s)"
                        : "Expire dans {$daysUntilExpiry} jour(s)",
                    'url' => route('lots.show', $lot->id),
                    'created_at' => Carbon::now(),
                    'priority' => $daysUntilExpiry <= 7 ? 'high' : 'medium'
                ]);
            }

            // Trier par priorité et date
            $notifications = $notifications->sortByDesc(function ($notification) {
                $priority = ['high' => 3, 'medium' => 2, 'low' => 1];
                return $priority[$notification['priority']] * 1000 + $notification['created_at']->timestamp;
            });

            return response()->json([
                'notifications' => $notifications->values()->take(10),
                'count' => $notifications->count(),
                'unread_count' => $notifications->where('priority', 'high')->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'notifications' => [],
                'count' => 0,
                'unread_count' => 0,
                'error' => 'Erreur lors de la récupération des notifications'
            ], 500);
        }
    }

    /**
     * Marquer une notification comme lue
     */
    public function markAsRead(Request $request, $id)
    {
        // Dans une vraie implémentation, on sauvegarderait l'état dans la base
        // Pour le moment, on retourne juste un succès
        return response()->json([
            'success' => true,
            'message' => 'Notification marquée comme lue'
        ]);
    }

    /**
     * Obtenir le nombre de notifications non lues
     */
    public function getUnreadCount()
    {
        try {
            $count = 0;

            // Compter les produits en stock faible critique
            $count += Produit::whereRaw('quantite_stock <= (seuil_alerte / 2)')->count();

            // Compter les lots expirés ou expirant dans 7 jours
            $count += Lot::where('date_expiration', '<=', Carbon::now()->addDays(7))
                ->where('quantite_restante', '>', 0)
                ->count();

            return $count;

        } catch (\Exception $e) {
            return 0;
        }
    }
}
