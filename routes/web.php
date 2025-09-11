<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SystemInfoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});

// Route de test pour le layout Sneat
Route::get('/test-sneat', function () {
    return view('test-sneat');
})->name('test-sneat');

// Dashboard personnalisé selon le rôle
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Routes pour la gérante uniquement
Route::middleware(['auth', 'role:gerante'])->group(function () {
    // Gestion des utilisateurs (à venir)
    // Rapports avancés (à venir)

    // Paramétrage système
    Route::get('/parametres', [App\Http\Controllers\ParametreController::class, 'index'])->name('parametres.index');
    Route::get('/parametres/{categorie}', [App\Http\Controllers\ParametreController::class, 'categorie'])->name('parametres.categorie');
    Route::put('/parametres/{cle}', [App\Http\Controllers\ParametreController::class, 'update'])->name('parametres.update');
    Route::put('/parametres/categorie/{categorie}', [App\Http\Controllers\ParametreController::class, 'updateCategorie'])->name('parametres.update-categorie');
    Route::post('/parametres/{cle}/reset', [App\Http\Controllers\ParametreController::class, 'reset'])->name('parametres.reset');
    Route::post('/parametres/clear-cache', [App\Http\Controllers\ParametreController::class, 'clearCache'])->name('parametres.clear-cache');
    Route::get('/parametres/export/json', [App\Http\Controllers\ParametreController::class, 'export'])->name('parametres.export');

    // CRUD Fournisseurs (gérante seulement)
    Route::resource('fournisseurs', App\Http\Controllers\FournisseurController::class);
});

// Routes pour assistant et gérante
Route::middleware(['auth', 'role:assistant,gerante'])->group(function () {
    // CRUD Produits
    Route::resource('produits', App\Http\Controllers\ProduitController::class);

    // Actions en lot pour les produits
    Route::post('produits/bulk-action', [App\Http\Controllers\ProduitController::class, 'bulkAction'])->name('produits.bulk-action');

    // Export des produits
    Route::get('produits/export/csv', [App\Http\Controllers\ProduitController::class, 'exportCsv'])->name('produits.export.csv');
    Route::get('produits/export/excel', [App\Http\Controllers\ProduitController::class, 'exportExcel'])->name('produits.export.excel');
    Route::post('produits/export/csv', [App\Http\Controllers\ProduitController::class, 'exportCsv'])->name('produits.export.csv.post');
    Route::post('produits/export/excel', [App\Http\Controllers\ProduitController::class, 'exportExcel'])->name('produits.export.excel.post');

    // CRUD Lots
    Route::resource('lots', App\Http\Controllers\LotController::class);
    Route::patch('lots/{lot}/quarantaine', [App\Http\Controllers\LotController::class, 'quarantaine'])
        ->name('lots.quarantaine');

    // Historique des mouvements de stock
    Route::get('mouvements', [App\Http\Controllers\MouvementStockController::class, 'index'])->name('mouvements.index');
    Route::get('mouvements/{mouvement}', [App\Http\Controllers\MouvementStockController::class, 'show'])->name('mouvements.show');
    Route::get('mouvements/lot/{lot}', [App\Http\Controllers\MouvementStockController::class, 'parLot'])->name('mouvements.par-lot');
    Route::get('mouvements/produit/{produit}', [App\Http\Controllers\MouvementStockController::class, 'parProduit'])->name('mouvements.par-produit');
    Route::get('mouvements/export/csv', [App\Http\Controllers\MouvementStockController::class, 'export'])->name('mouvements.export');

    // Vue d'ensemble du stock
    Route::get('stock/vue-ensemble', [App\Http\Controllers\MouvementStockController::class, 'vueEnsemble'])->name('stock.vue-ensemble');
    Route::get('stock/export/csv', [App\Http\Controllers\MouvementStockController::class, 'exportStockCsv'])->name('stock.export.csv');

    // Opérations courantes (à venir)
    // Consultation stock (à venir)
    // Ventes et réceptions (à venir)

    // Réception de commandes
    Route::resource('receptions', App\Http\Controllers\ReceptionController::class)->only(['index', 'create', 'store', 'show']);

    // APIs pour réceptions
    Route::get('api/produits/{produit}/info', [App\Http\Controllers\ReceptionController::class, 'getProduitInfo'])->name('receptions.produit-info');
    Route::post('api/receptions/generer-numero-lot', [App\Http\Controllers\ReceptionController::class, 'genererNumeroLot'])->name('receptions.generer-numero-lot');

    // Ventes
    Route::get('ventes', [App\Http\Controllers\VenteController::class, 'index'])->name('ventes.index');
    Route::get('ventes/create', [App\Http\Controllers\VenteController::class, 'create'])->name('ventes.create');
    Route::get('ventes/caisse', [App\Http\Controllers\VenteController::class, 'caisse'])->name('ventes.caisse');
    Route::post('ventes', [App\Http\Controllers\VenteController::class, 'store'])->name('ventes.store');

    // API pour simulation de vente
    Route::post('api/ventes/simuler', [App\Http\Controllers\VenteController::class, 'simuler'])->name('ventes.simuler');
    Route::get('api/produits/{produit}/lots-fefo', [App\Http\Controllers\VenteController::class, 'getLotsFefo'])->name('ventes.lots-fefo');

    // API pour interface de vente
    Route::get('api/produits/search', [App\Http\Controllers\VenteController::class, 'searchProduits'])->name('api.produits.search');
    Route::get('api/produits/recents', [App\Http\Controllers\VenteController::class, 'getProduitsRecents'])->name('api.produits.recents');

    // Système d'alertes
    Route::get('alertes', [App\Http\Controllers\AlerteController::class, 'index'])->name('alertes.index');
    Route::get('alertes/{alerte}', [App\Http\Controllers\AlerteController::class, 'show'])->name('alertes.show');
    Route::post('alertes/{alerte}/traiter', [App\Http\Controllers\AlerteController::class, 'traiter'])->name('alertes.traiter');
    Route::post('alertes/{alerte}/ignorer', [App\Http\Controllers\AlerteController::class, 'ignorer'])->name('alertes.ignorer');
    Route::post('alertes/{alerte}/reactiver', [App\Http\Controllers\AlerteController::class, 'reactiver'])->name('alertes.reactiver');
    Route::post('alertes/generer', [App\Http\Controllers\AlerteController::class, 'generer'])->name('alertes.generer');
    Route::post('alertes/batch', [App\Http\Controllers\AlerteController::class, 'actionBatch'])->name('alertes.batch');
    Route::get('alertes/export/csv', [App\Http\Controllers\AlerteController::class, 'export'])->name('alertes.export');

    // APIs pour alertes
    Route::get('api/alertes/statistiques', [App\Http\Controllers\AlerteController::class, 'statistiques'])->name('api.alertes.statistiques');
    Route::get('api/alertes/critiques', [App\Http\Controllers\AlerteController::class, 'critiques'])->name('api.alertes.critiques');

    // Routes des périmés
    Route::get('perimes', [App\Http\Controllers\PerimeController::class, 'index'])->name('perimes.index');
    Route::get('perimes/{perime}', [App\Http\Controllers\PerimeController::class, 'show'])->name('perimes.show');
    Route::post('perimes/detecter', [App\Http\Controllers\PerimeController::class, 'detecter'])->name('perimes.detecter');
    Route::put('perimes/{perime}/quarantaine', [App\Http\Controllers\PerimeController::class, 'mettreEnQuarantaine'])->name('perimes.quarantaine');
    Route::get('perimes/bordereau/creer', [App\Http\Controllers\PerimeController::class, 'creerBordereau'])->name('perimes.bordereau.creer');
    Route::post('perimes/bordereau', [App\Http\Controllers\PerimeController::class, 'stockerBordereau'])->name('perimes.bordereau.store');
    Route::post('perimes/traitement-automatique', [App\Http\Controllers\PerimeController::class, 'traiterAutomatiquement'])->name('perimes.traitement-automatique');
    Route::get('perimes/rapport/proches-expiration', [App\Http\Controllers\PerimeController::class, 'rapportProchesExpiration'])->name('perimes.rapport.proches-expiration');
    Route::get('perimes/statistiques', [App\Http\Controllers\PerimeController::class, 'statistiques'])->name('perimes.statistiques');
    Route::post('perimes/actions-batch', [App\Http\Controllers\PerimeController::class, 'actionsBatch'])->name('perimes.actions-batch');
    Route::get('perimes/export/csv', [App\Http\Controllers\PerimeController::class, 'exportCSV'])->name('perimes.export.csv');

    // API Routes pour les périmés
    Route::get('api/perimes', [App\Http\Controllers\PerimeController::class, 'apiIndex'])->name('api.perimes.index');
    Route::get('api/perimes/statistiques', [App\Http\Controllers\PerimeController::class, 'apiStatistiques'])->name('api.perimes.statistiques');

    // Routes des bordereaux
    Route::get('bordereaux', [App\Http\Controllers\BordereauController::class, 'index'])->name('bordereaux.index');
    Route::get('bordereaux/create', [App\Http\Controllers\BordereauController::class, 'create'])->name('bordereaux.create');
    Route::post('bordereaux', [App\Http\Controllers\BordereauController::class, 'store'])->name('bordereaux.store');
    Route::get('bordereaux/{bordereau}', [App\Http\Controllers\BordereauController::class, 'show'])->name('bordereaux.show');
    Route::get('bordereaux/{bordereau}/edit', [App\Http\Controllers\BordereauController::class, 'edit'])->name('bordereaux.edit');
    Route::put('bordereaux/{bordereau}', [App\Http\Controllers\BordereauController::class, 'update'])->name('bordereaux.update');
    Route::put('bordereaux/{bordereau}/valider', [App\Http\Controllers\BordereauController::class, 'valider'])->name('bordereaux.valider');
    Route::put('bordereaux/{bordereau}/signer', [App\Http\Controllers\BordereauController::class, 'signer'])->name('bordereaux.signer');
    Route::put('bordereaux/{bordereau}/executer', [App\Http\Controllers\BordereauController::class, 'executer'])->name('bordereaux.executer');
    Route::put('bordereaux/{bordereau}/annuler', [App\Http\Controllers\BordereauController::class, 'annuler'])->name('bordereaux.annuler');
    Route::post('bordereaux/{bordereau}/produits', [App\Http\Controllers\BordereauController::class, 'ajouterProduit'])->name('bordereaux.ajouter-produit');
    Route::delete('bordereaux/{bordereau}/details/{detail}', [App\Http\Controllers\BordereauController::class, 'supprimerProduit'])->name('bordereaux.supprimer-produit');
    Route::get('bordereaux/{bordereau}/pdf', [App\Http\Controllers\BordereauController::class, 'genererPDF'])->name('bordereaux.pdf');
    Route::get('bordereaux/export/csv', [App\Http\Controllers\BordereauController::class, 'exportCSV'])->name('bordereaux.export.csv');

    // API Routes pour les bordereaux
    Route::get('api/bordereaux', [App\Http\Controllers\BordereauController::class, 'apiIndex'])->name('api.bordereaux.index');
    Route::get('api/bordereaux/statistiques', [App\Http\Controllers\BordereauController::class, 'apiStatistiques'])->name('api.bordereaux.statistiques');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Routes pour la gestion des avatars
    Route::post('/avatar/upload', [App\Http\Controllers\AvatarController::class, 'upload'])->name('avatar.upload');
    Route::delete('/avatar/delete', [App\Http\Controllers\AvatarController::class, 'delete'])->name('avatar.delete');
    Route::get('/avatar/default', [App\Http\Controllers\AvatarController::class, 'generateDefault'])->name('avatar.default');
});

// Rapports
Route::middleware('auth')->group(function () {
    // Routes pour les rapports PDF
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/inventory', [ReportController::class, 'inventory'])->name('reports.inventory');
    Route::get('/reports/stock', [ReportController::class, 'rapportStock'])->name('reports.stock');
    Route::get('/reports/peremption', [ReportController::class, 'rapportPeremption'])->name('reports.peremption');
    Route::get('/reports/financier', [ReportController::class, 'rapportFinancier'])->name('reports.financier');
    Route::get('/reports/mouvements', [ReportController::class, 'rapportMouvements'])->name('reports.mouvements');

    // Exports CSV basiques
    Route::get('/reports/products/export-csv', [ReportController::class, 'exportProduitsCsv'])->name('reports.products.export.csv');
    Route::get('/reports/mouvements/export-excel', [ReportController::class, 'exportMouvementsExcel'])->name('reports.mouvements.excel');

    // Exports Excel avancés (multi-feuilles)
    Route::get('/reports/stock/export-excel', [ReportController::class, 'exportStockExcel'])->name('reports.stock.excel');
    Route::get('/reports/mouvements/export-excel-avance', [ReportController::class, 'exportMouvementsExcelAvance'])->name('reports.mouvements.excel.avance');
    Route::get('/reports/financier/export-excel', [ReportController::class, 'exportFinancierExcel'])->name('reports.financier.excel');
    Route::get('/reports/export-complet', [ReportController::class, 'exportCompletExcel'])->name('reports.export.complet');

    // Routes des paramètres (gérante uniquement)
    Route::get('parametres', [App\Http\Controllers\ParametreController::class, 'index'])->name('parametres.index')->middleware('role:gerante');
    Route::get('parametres/{categorie}', [App\Http\Controllers\ParametreController::class, 'categorie'])->name('parametres.categorie')->middleware('role:gerante');
    Route::put('parametres/{categorie}', [App\Http\Controllers\ParametreController::class, 'updateCategorie'])->name('parametres.update')->middleware('role:gerante');
    Route::get('parametres/{parametre}/show', [App\Http\Controllers\ParametreController::class, 'show'])->name('parametres.show')->middleware('role:gerante');

    // Routes de sécurité (gérante uniquement)
    Route::prefix('securite')->name('securite.')->middleware('role:gerante')->group(function () {
        Route::get('/', [App\Http\Controllers\SecuriteController::class, 'index'])->name('index');

        // Audit logs
        Route::get('audit-logs', [App\Http\Controllers\SecuriteController::class, 'auditLogs'])->name('audit-logs');
        Route::get('audit-logs/{auditLog}', [App\Http\Controllers\SecuriteController::class, 'auditLogDetail'])->name('audit-log-detail');
        Route::post('audit-logs/export', [App\Http\Controllers\SecuriteController::class, 'exportAuditLogs'])->name('export-audit-logs');
        Route::get('audit-logs/download/{filename}', [App\Http\Controllers\SecuriteController::class, 'downloadAuditExport'])->name('download-audit-export');

        // Sauvegardes
        Route::get('backups', [App\Http\Controllers\SecuriteController::class, 'backups'])->name('backups');
        Route::post('backups/create', [App\Http\Controllers\SecuriteController::class, 'createBackup'])->name('create-backup');
        Route::get('backups/{backupName}/download', [App\Http\Controllers\SecuriteController::class, 'downloadBackup'])->name('download-backup');
        Route::delete('backups/{backupName}', [App\Http\Controllers\SecuriteController::class, 'deleteBackup'])->name('delete-backup');
        Route::get('backups/{backupName}/verify', [App\Http\Controllers\SecuriteController::class, 'verifyBackup'])->name('verify-backup');
        Route::post('backups/{backupName}/restore', [App\Http\Controllers\SecuriteController::class, 'restoreBackup'])->name('restore-backup');
        Route::post('backups/cleanup', [App\Http\Controllers\SecuriteController::class, 'cleanupBackups'])->name('cleanup-backups');
        Route::post('backups/schedule', [App\Http\Controllers\SecuriteController::class, 'scheduleBackup'])->name('schedule-backup');

        // API Statistiques
        Route::get('api/stats', [App\Http\Controllers\SecuriteController::class, 'securityStats'])->name('api-stats');
    });

    // Audits (backward compatibility)
    Route::get('/audits', [AuditController::class, 'index'])->name('audits.index')->middleware('role:gerante');
});

// Routes de performance et optimisation
Route::middleware(['auth'])->prefix('performance')->name('performance.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\PerformanceController::class, 'dashboard'])->name('dashboard');
    Route::get('/search', [App\Http\Controllers\PerformanceController::class, 'globalSearch'])->name('search');
    Route::get('/product/{id}/performance', [App\Http\Controllers\PerformanceController::class, 'productPerformance'])->name('product.performance');
    Route::get('/stock-rotation', [App\Http\Controllers\PerformanceController::class, 'stockRotationReport'])->name('stock-rotation');
    Route::get('/trends', [App\Http\Controllers\PerformanceController::class, 'trends'])->name('trends');

    // Routes admin seulement
    Route::middleware(['role:gerante'])->group(function () {
        Route::get('/', [App\Http\Controllers\PerformanceController::class, 'index'])->name('index');
        Route::get('/cache-stats', [App\Http\Controllers\PerformanceController::class, 'cacheStats'])->name('cache-stats');
        Route::post('/warmup-cache', [App\Http\Controllers\PerformanceController::class, 'warmupCache'])->name('warmup-cache');
        Route::post('/clear-cache', [App\Http\Controllers\PerformanceController::class, 'clearCache'])->name('clear-cache');
        Route::post('/invalidate-dashboard', [App\Http\Controllers\PerformanceController::class, 'invalidateDashboard'])->name('invalidate-dashboard');
        Route::get('/system-metrics', [App\Http\Controllers\PerformanceController::class, 'systemMetrics'])->name('system-metrics');
        Route::get('/recommendations', [App\Http\Controllers\PerformanceController::class, 'recommendations'])->name('recommendations');
    });
});

// Routes de profil
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'updateOriginal'])->name('profile.update.original');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

    // API Routes pour fonctionnalités AJAX
    Route::get('/api/search', [SearchController::class, 'globalSearch'])->name('api.search');
    Route::get('/api/notifications', [NotificationController::class, 'index'])->name('api.notifications');
    Route::post('/api/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('api.notifications.read');
    Route::get('/api/health-check', [SystemInfoController::class, 'healthCheck'])->name('api.health-check');
    Route::get('/api/system-info', [SystemInfoController::class, 'apiInfo'])->name('api.system-info');

    // Routes Help système
Route::middleware(['auth'])->prefix('help')->name('help.')->group(function () {
    Route::get('/', [App\Http\Controllers\HelpController::class, 'index'])->name('index');
    Route::get('/contact', [App\Http\Controllers\HelpController::class, 'contact'])->name('contact');
    Route::post('/contact', [App\Http\Controllers\HelpController::class, 'sendContact'])->name('contact.send');
    Route::get('/documentation', [App\Http\Controllers\HelpController::class, 'documentation'])->name('documentation');
    Route::get('/privacy', [App\Http\Controllers\HelpController::class, 'privacy'])->name('privacy');
    Route::get('/faq', [App\Http\Controllers\HelpController::class, 'faq'])->name('faq');
    Route::get('/tutorials', [App\Http\Controllers\HelpController::class, 'tutorials'])->name('tutorials');
    Route::get('/shortcuts', [App\Http\Controllers\HelpController::class, 'shortcuts'])->name('shortcuts');
});

    // Routes système et administration
    Route::get('/system/info', [SystemInfoController::class, 'index'])->name('system.info');
    Route::get('/system/status', [SystemInfoController::class, 'healthCheck'])->name('system.status');

require __DIR__.'/auth.php';
