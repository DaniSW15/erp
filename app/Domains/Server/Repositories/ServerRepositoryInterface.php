<?php

namespace App\Domains\Server\Repositories;

use App\Domains\Infrastructure\Models\Server;

interface ServerRepositoryInterface
{
    public function find(int $id): ?Server;
    public function findActive(): array;
    public function updateStatus(int $id, string $status): void;
}
