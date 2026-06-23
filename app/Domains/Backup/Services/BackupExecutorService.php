<?php

namespace App\Domains\Backup\Services;

use App\Domains\Backup\Data\CreateBackupDTO;
use App\Domains\Infrastructure\Services\ServerConnector;
use Exception;

class BackupExecutorService
{
    public function __construct(
        private ServerConnector $connector
    ) {}

    public function execute(int $serverId, CreateBackupDTO $dto): object
    {
        if (!$this->connector->isReachable($serverId))
            throw new Exception("Servidor {$serverId} no alcanzable");

        $command = $this->buildCommand($dto);
        $result = $this->connector->execute($serverId, $command);

        if ($result->exitCode !== 0)
            throw new Exception('Error en respaldo: ' . $result->stderr);

        return (object) [
            'path' => $result->stdout,
            'size' => $result->sizeBytes ?? 0,
            'durantion' => $result->duration ?? 0,
        ];
    }

    private function buildCommand(CreateBackupDTO $dto): string
    {
        $timestamp = now()->format('Y-m-d_H-i-s');
        $filename = "backup_{$dto->type}_{$timestamp}.tar.gz";

        return match ($dto->type) {
            'database' => "mysqldump -u root {$dto->databaseName} > /tmp/{$filename} 2>&1",
            'full' => "tar -czf /tmp/{$filename} /var/www 2>&1",
            'incremental' => "rsync -av --link-dest=/latest /var/www /backups/{$timestamp} 2>&1",
            default => throw new Exception("Tipo de respaldo no soportado: {$dto->type}"),
        };
    }
}
