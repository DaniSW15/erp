<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;

class BackupResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'server_id' => $this->server_id,
            'type' => $this->type,
            'database_name' => $this->database_name,
            'destination_path' => $this->destination_path,
            'size' => $this->formatSize($this->size_bytes),
            'size_bytes' => $this->size_bytes,
            'status' => $this->status->value,
            'started_at' => $this->started_at?->toIso8601String(),
            'completed_at' => $this->completed_at?->toIso8601String(),
            'duration_seconds' => $this->getDuration(),
            'error_message' => $this->when(
                $this->status->value === 'failed',
                $this->error_message
            ),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }

    private function formatSize(int $bytes): string
    {
        if ($bytes === 0)
            return '0 B';

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $unitIndex = 0;

        while ($bytes >= 1024 && $unitIndex < count($units) - 1) {
            $bytes /= 1024;
            $unitIndex++;
        }

        return round($bytes, 2) . ' ' . $units[$unitIndex];
    }

    private function getDuration(): ?int
    {
        if (!$this->completed_at || !$this->started_at) {
            return null;
        }

        return $this->completed_at->diffInSeconds($this->started_at);
    }
}
