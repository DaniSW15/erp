<?php

namespace App\Jobs;

use App\Domains\Backup\Actions\CreateBackupAction;
use App\Domains\Backup\Data\CreateBackupDTO;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class ProcessBackupJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 3600;  // 1 hora máximo
    public int $backoff = 60;  // Esperar 60s entre reintentos

    public function __construct(
        private CreateBackupDTO $dto
    ) {}

    public function handle(CreateBackupAction $action): void
    {
        Log::info('Iniciando job de respaldo', [
            'server_id' => $this->dto->serverId,
            'type' => $this->dto->type,
        ]);

        $backup = $action->execute($this->dto);

        Log::info('Respaldo completado en job', [
            'backup_id' => $backup->id,
            'path' => $backup->destination_path,
        ]);
    }

    public function failed(Throwable $exception): void
    {
        Log::error('Job de respaldo fallido definitivamente', [
            'server_id' => $this->dto->serverId,
            'error' => $exception->getMessage(),
            'attempts' => $this->attempts(),
        ]);

        // Notificar a administradores del fallo crítico
        // Aquí puedes integrar Slack, email, etc.
    }
}
