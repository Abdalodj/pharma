<?php

namespace App\Http\Middleware;

use App\Services\AuditService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuditMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);

        // Enregistrer l'événement de début si c'est une action sensible
        $auditData = $this->prepareAuditData($request);

        $response = $next($request);

        // Enregistrer l'événement de fin avec les détails de la réponse
        $this->logResponse($request, $response, $auditData, $startTime);

        return $response;
    }

    /**
     * Préparer les données d'audit
     */
    private function prepareAuditData(Request $request): array
    {
        return [
            'route' => $request->route()?->getName(),
            'method' => $request->method(),
            'url' => $request->url(),
            'input' => $this->filterSensitiveInput($request->all()),
            'user_id' => Auth::id(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ];
    }

    /**
     * Filtrer les données sensibles de l'input
     */
    private function filterSensitiveInput(array $input): array
    {
        $sensitiveFields = [
            'password', 'password_confirmation', 'current_password',
            'token', '_token', 'remember_token', 'api_token'
        ];

        foreach ($sensitiveFields as $field) {
            if (isset($input[$field])) {
                $input[$field] = '[FILTRÉ]';
            }
        }

        return $input;
    }

    /**
     * Enregistrer la réponse
     */
    private function logResponse(Request $request, Response $response, array $auditData, float $startTime): void
    {
        $executionTime = microtime(true) - $startTime;

        // Déterminer si cette action nécessite un audit
        if (!$this->shouldAudit($request, $response)) {
            return;
        }

        $action = $this->determineAction($request);
        $riskLevel = $this->determineRiskLevel($request, $response);

        AuditService::log(
            $this->getEventType($request),
            $action,
            null,
            null,
            null,
            $riskLevel,
            $this->generateDescription($request, $response),
            array_merge($auditData, [
                'response_status' => $response->getStatusCode(),
                'execution_time' => round($executionTime * 1000, 2), // en millisecondes
                'memory_usage' => memory_get_peak_usage(true)
            ])
        );
    }

    /**
     * Déterminer si cette requête doit être auditée
     */
    private function shouldAudit(Request $request, Response $response): bool
    {
        // Toujours auditer les erreurs
        if ($response->getStatusCode() >= 400) {
            return true;
        }

        // Auditer les routes sensibles
        $sensitiveRoutes = [
            'parametres.*',
            'audit.*',
            'backup.*',
            'users.*',
            'profile.*'
        ];

        $routeName = $request->route()?->getName();

        foreach ($sensitiveRoutes as $pattern) {
            if (fnmatch($pattern, $routeName)) {
                return true;
            }
        }

        // Auditer les méthodes de modification
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            return true;
        }

        return false;
    }

    /**
     * Déterminer le type d'événement
     */
    private function getEventType(Request $request): string
    {
        $routeName = $request->route()?->getName() ?? '';

        if (str_contains($routeName, 'parametres')) {
            return 'config';
        }

        if (str_contains($routeName, 'backup')) {
            return 'backup';
        }

        if (str_contains($routeName, 'audit')) {
            return 'security';
        }

        if (str_contains($routeName, 'export')) {
            return 'export';
        }

        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            return 'crud';
        }

        return 'view';
    }

    /**
     * Déterminer l'action
     */
    private function determineAction(Request $request): string
    {
        return match($request->method()) {
            'POST' => 'create',
            'PUT', 'PATCH' => 'update',
            'DELETE' => 'delete',
            'GET' => 'view',
            default => 'unknown'
        };
    }

    /**
     * Déterminer le niveau de risque
     */
    private function determineRiskLevel(Request $request, Response $response): string
    {
        // Erreurs critiques
        if ($response->getStatusCode() >= 500) {
            return 'critical';
        }

        // Erreurs client
        if ($response->getStatusCode() >= 400) {
            return 'medium';
        }

        // Actions de suppression
        if ($request->method() === 'DELETE') {
            return 'high';
        }

        // Routes sensibles
        $routeName = $request->route()?->getName() ?? '';
        $highRiskRoutes = ['parametres.*', 'backup.*', 'users.*'];

        foreach ($highRiskRoutes as $pattern) {
            if (fnmatch($pattern, $routeName)) {
                return 'high';
            }
        }

        // Modifications
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH'])) {
            return 'medium';
        }

        return 'low';
    }

    /**
     * Générer une description
     */
    private function generateDescription(Request $request, Response $response): string
    {
        $method = $request->method();
        $route = $request->route()?->getName() ?? $request->path();
        $status = $response->getStatusCode();

        return "{$method} {$route} - Status: {$status}";
    }
}
