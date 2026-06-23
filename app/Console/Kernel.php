<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // Respaldo completo diario a las 2:00 AM
        $schedule
            ->command('backup:schedule --type=full')
            ->dailyAt('02:00')
            ->timezone('America/Mexico_City')  // Ajusta a tu zona
            ->withoutOverlapping()  // No ejecutar si el anterior sigue corriendo
            ->onOneServer();  // Si tienes múltiples servidores app

        // Respaldo incremental cada 4 horas
        $schedule
            ->command('backup:schedule --type=incremental')
            ->everyFourHours()
            ->withoutOverlapping();

        // Verificar respaldos fallidos y alertar
        $schedule
            ->command('backup:check-failed')
            ->hourly();
    }

    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');
        require base_path('routes/console.php');
    }
}
