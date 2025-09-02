<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\CacheService;
use Symfony\Component\HttpFoundation\Response;

class CacheInvalidationMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Invalider le cache après certaines actions
        if ($request->isMethod('POST') || $request->isMethod('PUT') || $request->isMethod('PATCH') || $request->isMethod('DELETE')) {
            $this->invalidateRelevantCache($request);
        }

        return $response;
    }

    /**
     * Invalider le cache pertinent selon la route
     */
    private function invalidateRelevantCache(Request $request): void
    {
        $route = $request->route()->getName();

        // Invalider cache dashboard pour toutes les modifications
        CacheService::invalidateDashboard();

        // Invalider cache spécifique selon la route
        if (str_contains($route, 'lots.') || str_contains($route, 'produits.')) {
            CacheService::invalidateStock();
        }

        if (str_contains($route, 'mouvements.') || str_contains($route, 'ventes.')) {
            CacheService::invalidateMovements();
        }

        if (str_contains($route, 'alertes.')) {
            CacheService::invalidateAlerts();
        }
    }
}
