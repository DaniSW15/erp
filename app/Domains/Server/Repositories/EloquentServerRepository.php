<?php

namespace App\Domains\Server\Repositories;

use App\Domains\Infrastructure\Models\Server;

class EloquentServerRepository implements ServerRepositoryInterface
{
    public function find(int $id): ?Server
    {
        return Server::find($id);
    }

    public function findActive(): array
    {
        return Server::where('is_active', true)->get()->all();
    }

    public function updateStatus(int $id, string $status): void
    {
        Server::where('id', $id)->update(['status' => $status]);
    }
}
