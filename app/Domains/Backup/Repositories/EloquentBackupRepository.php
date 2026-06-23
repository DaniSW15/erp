<?php

namespace App\Domains\Backup\Repositories;

use App\Domains\Backup\Enums\BackupStatus;
use App\Domains\Backup\Models\Backup;
use Illuminate\Support\Collection;

class EloquentBackupRepository implements BackupRepositoryInterface
{
    public function create(array $data): Backup
    {
        return Backup::create($data);
    }

    public function find(int $id): Backup
    {
        return Backup::findOrFail($id);
    }

    public function update(Backup $backup, array $data): Backup
    {
        $backup->update($data);

        return $backup->fresh();
    }

    public function getRecentByServer(int $serverId, int $limit = 10): Collection
    {
        return Backup::where('server_id', $serverId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getFailedBackupsLast24Hours(): Collection
    {
        return Backup::where('status', BackupStatus::FAILED)
            ->where('created_at', '>=', now()->subHours(24))
            ->get();
    }
}