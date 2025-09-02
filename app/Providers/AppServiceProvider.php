<?php

namespace App\Providers;

use App\Policies\AuditPolicy;
use App\View\Composers\HeaderComposer;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use OwenIt\Auditing\Models\Audit;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Audit::class, AuditPolicy::class);
        
        // Enregistrer le ViewComposer pour le header
        View::composer('components.sneat.header', HeaderComposer::class);
    }
}
