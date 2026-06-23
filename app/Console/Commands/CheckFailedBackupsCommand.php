<?php

namespace App\Console\Commands;

use App\Domains\Backup\Repositories\BackupRepositoryInterface;
use App\Domains\Infrastructure\Services\NotificationService;
use Illuminate\Console\Command;

class CheckFailedBackupsCommand extends Command
{
    protected $signature = 'backup:check-failed';
    protected $description = 'Verifica respaldos fallidos y envía alertas';

    public function handle(
        BackupRepositoryInterface $repository,
        NotificationService $notifier
    ): int {
        $failed = $repository->getFailedBackupsLast24Hours();

        if ($failed->isEmpty()) {
            $this->info('No hay respaldos fallidos en las últimas 24 horas.');
            return self::SUCCESS;
        }

        $this->error("{$failed->count()} respaldos fallidos detectados:");

        foreach ($failed as $backup) {
            $this->error("  ✗ Servidor {$backup->server_id} | {$backup->type} | {$backup->started_at}");

            $notifier->alert(
                $backup->server_id,
                "ALERTA: Respaldo fallido - {$backup->type} - {$backup->error_message}"
            );
        }

        return self::FAILURE;
    }
}
