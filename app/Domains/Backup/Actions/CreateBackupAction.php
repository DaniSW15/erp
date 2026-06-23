<?php

namespace App\Domains\Backup\Actions;

use App\Domains\Backup\Data\CreateBackupDTO;
use App\Domains\Backup\Enums\BackupStatus;
use App\Domains\Backup\Models\Backup;
use App\Domains\Backup\Repositories\BackupRepositoryInterface;
use App\Domains\Backup\Services\BackupExecutorService;
use App\Domains\Infrastructure\Services\NotificationService;
use App\Domains\Infrastructure\Services\ServerConnector;
use Exception;

class CreateBackupAction
{
    public function __construct(
        private BackupRepositoryInterface $repository,
        private BackupExecutorService $executor,
        private NotificationService $notifier
    ) {}

    public function execute(CreateBackupDTO $dto): Backup
    {
        // 1. Registrar inicio
        $backup = $this->repository->create([
            'server_id' => $dto->serverId,
            'type' => $dto->type,
            'database_name' => $dto->databaseName,
            'destination_path' => $dto->destinationPath,
            'status' => BackupStatus::RUNNING,
            'started_at' => now(),
        ]);

        try {
            // 2. Ejecutar respaldo
            $result = $this->executor->execute($dto->serverId, $dto);

            // 3. Registrar éxito
            $backup = $this->repository->update($backup, [
                'status' => BackupStatus::COMPLETED,
                'destination_path' => $result->path,
                'size_bytes' => $result->size,
                'completed_at' => now(),
            ]);

            // 4. Notificar si aplica
            if ($dto->notifyOnComplete) {
                $this->notifier->send(
                    $dto->serverId,
                    "Respaldo completado: {$result->path} (" . $this->formatSize($result->size) . ')'
                );
            }
        } catch (Exception $e) {
            $backup->markAsFailed($e->getMessage());
            $this->notifier->alert($dto->serverId, 'Respaldo fallido: ' . $e->getMessage());
            throw $e;
        }

        return $backup;
    }

    private function formatSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $unitIndex = 0;
        while ($bytes >= 1024 && $unitIndex < count($units) - 1) {
            $bytes /= 1024;
            $unitIndex++;
        }
        return round($bytes, 2) . ' ' . $units[$unitIndex];
    }
}
