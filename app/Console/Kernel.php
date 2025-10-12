<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Los comandos Artisan de la aplicación.
     *
     * @var array
     */
    protected $commands = [
        \App\Console\Commands\SyncExternalDataCategorias::class,
        \App\Console\Commands\SyncExternalDataProductos::class,
    ];

    /**
     * Define el cron (scheduler).
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('app:sync-external-data-categorias')->everyMinute(); // Cada 1 minuto
        $schedule->command('app:sync-external-data-productos')->everyMinute(); // Cada 1 minuto
    }

    /**
     * Registra los comandos para Artisan.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');   

        require base_path('routes/console.php');
    }
}
