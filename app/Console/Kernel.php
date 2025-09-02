<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Génération des alertes toutes les heures (stock, péremption, expirés, quarantaine)
        $schedule->command('alertes:generer --silent')
            ->hourly()
            ->withoutOverlapping()
            ->onOneServer();

        // Détection des lots périmés quotidienne à 02:00
        $schedule->command('perimes:detecter --auto --responsable=1')
            ->dailyAt('02:00')
            ->onOneServer();

        // Nettoyage hebdomadaire des anciennes alertes (via commande alertes:generer qui inclut nettoyage)
        $schedule->command('alertes:generer --silent')
            ->sundays()
            ->at('03:15')
            ->onOneServer();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
