<?php

namespace App\Domains\Backup\Repositories;

use App\Domains\Backup\Models\Backup;
use Illuminate\Support\Collection;

interface BackupRepositoryInterface
{
    public function create(array $data): Backup;
    public function find(int $id): Backup;
    public function update(Backup $backup, array $data): Backup;
    public function getRecentByServer(int $serverId, int $limit = 10): Collection;
    public function getFailedBackupsLast24Hours(): Collection;
}