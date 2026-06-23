<?php

namespace App\Domains\Backup\Data;

readonly class CreateBackupDTO
{
    public function __construct(
        public int $serverId,
        public string $type,
        public ?string $databaseName = null,
        public ?string $destinationPath = null,
        public bool $notifyOnComplete = true,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            serverId: $data['server_id'],
            type: $data['type'],
            databaseName: $data['database_name'] ?? null,
            destinationPath: $data['destination_path'] ?? null,
            notifyOnComplete: $data['notify_on_complete'] ?? true,
        );
    }
}
