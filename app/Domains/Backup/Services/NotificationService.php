<?php

namespace App\Domains\Infrastructure\Services;

use App\Domains\Infrastructure\Models\Server;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public function send(int $serverId, string $message, string $level = 'info'): void
    {
        $server = Server::find($serverId);

        Log::channel('backups')->{$level}('[Server {$serverId}] {$message}');
        if ($server?->admin_email)
            Log::info("Email enviado a {$server->admin_email}: {$message}");
    }

    public function alert(int $serverId, string $message): void
    {
        $this->send($serverId, $message, 'error');
    }
}
