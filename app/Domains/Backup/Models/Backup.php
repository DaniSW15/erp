<?php

namespace App\Domains\Backup\Models;

use App\Domains\Backup\Enums\BackupStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Backup extends Model
{
    use HasFactory;

    protected $fillable = [
        'server_id',
        'type',
        'database_name',
        'source_path',
        'destination_path',
        'size_bytes',
        'status',
        'started_at',
        'completed_at',
        'error_message',
        'verified_at',
    ];

    protected $casts = [
        'status' => BackupStatus::class,
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'verified_at' => 'datetime',
        'size_bytes' => 'integer',
    ];

    public function isCompleted(): bool
    {
        return $this->status === BackupStatus::COMPLETED;
    }

    public function markAsFailed(string $error): void
    {
        $this->update([
            'status' => BackupStatus::FAILED,
            'error_message' => $error,
            'completed_at' => now(),
        ]);
    }

}