<?php

namespace App\Console\Commands;

use App\Domains\Backup\Actions\CreateBackupAction;
use App\Domains\Backup\Data\CreateBackupDTO;
use Illuminate\Console\Command;

class BackupRunCommand extends Command
{
    protected $signature = 'backup:run 
                            {server : ID del servidor}
                            {type=full : Tipo de respaldo (full, incremental, database)}
                            {--database= : Nombre de la base de datos (solo para type=database)}
                            {--notify : Enviar notificación al completar}';

    protected $description = 'Ejecuta un respaldo manualmente';

    public function handle(CreateBackupAction $action): int
    {
        $dto = new CreateBackupDTO(
            serverId: (int) $this->argument('server'),
            type: $this->argument('type'),
            databaseName: $this->option('database'),
            notifyOnComplete: $this->option('notify'),
        );

        $this->info('Iniciando respaldo...');

        try {
            $backup = $action->execute($dto);
            $this->info("Respaldo completado: ID {$backup->id}");
            $this->info("Archivo: {$backup->destination_path}");
            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            return self::FAILURE;
        }
    }
}
