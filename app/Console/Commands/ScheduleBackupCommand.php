<?php

namespace App\Console\Commands;

use App\Domains\Backup\Data\CreateBackupDTO;
use App\Domains\Server\Repositories\ServerRepositoryInterface;
use App\Jobs\ProcessBackupJob;
use Illuminate\Console\Command;

class ScheduleBackupCommand extends Command
{
    protected $signature = 'backup:schedule 
                            {--type=full : Tipo de respaldo}
                            {--database= : Base de datos específica}';

    protected $description = 'Programa respaldos automáticos para todos los servidores activos';

    public function handle(ServerRepositoryInterface $serverRepository): int
    {
        $servers = $serverRepository->findActive();

        $this->info('Programando respaldos para ' . count($servers) . ' servidores...');

        foreach ($servers as $server) {
            $dto = new CreateBackupDTO(
                serverId: $server->id,
                type: $this->option('type'),
                databaseName: $this->option('database'),
                notifyOnComplete: true,
            );

            ProcessBackupJob::dispatch($dto);

            $this->info("  ✓ Servidor {$server->name} (ID: {$server->id}) encolado");
        }

        return self::SUCCESS;
    }
}
