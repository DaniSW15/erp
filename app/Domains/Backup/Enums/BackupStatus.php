<?php

namespace App\Domains\Backup\Enums;

enum BackupStatus: string
{
    case PENDING = 'pending';
    case RUNNING = 'running';
    case COMPLETED = 'completed';
    case FAILED = 'failed';
    case VERIFYING = 'verifying';
}