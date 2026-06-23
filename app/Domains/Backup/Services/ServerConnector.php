<?php

namespace App\Domains\Infrastructure\Services;

use phpseclib3\Net\SSH2;
use Exception;

class ServerConnector
{
    public function __construct(
        private string $defaultKeyPath = '/var/www/.ssh/id_rsa'
    ) {}

    public function isReachable(int $serverId): bool
    {
        $server = $this->getServerConfig($serverId);

        $connection = @fsockopen($server->host, $server->sshPort ?? 22, $errno, $errstr, 10);

        if ($connection) {
            fclose($connection);
            return true;
        }

        return false;
    }

    public function execute(int $serverId, string $command): object
    {
        $server = $this->getServerConfig($serverId);

        $ssh = new SSH2($server->host, $server->sshPort ?? 22);

        if (!$ssh->login($server->username, $this->getAuthMethod($server))) {
            throw new Exception("Autenticación SSH fallida en {$server->host}");
        }

        $startTime = microtime(true);
        $output = $ssh->exec($command);
        $exitCode = $ssh->getExitStatus();
        $duration = microtime(true) - $startTime;

        // Intentar obtener tamaño si el comando lo reporta
        $sizeBytes = $this->extractSizeFromOutput($output);

        return (object) [
            'stdout' => trim($output),
            'stderr' => '',
            'exitCode' => $exitCode,
            'duration' => round($duration, 2),
            'sizeBytes' => $sizeBytes,
        ];
    }

    private function getServerConfig(int $serverId): object
    {
        // Temporal: luego usaremos repositorio de servidores
        $server = \App\Domains\Infrastructure\Models\Server::find($serverId);

        if (!$server) {
            throw new Exception("Servidor {$serverId} no encontrado");
        }

        return (object) [
            'host' => $server->host,
            'sshPort' => $server->ssh_port,
            'username' => $server->ssh_username,
            'authType' => $server->auth_type,  // 'key' o 'password'
            'authCredential' => $server->auth_credential,  // path o password
        ];
    }

    private function getAuthMethod(object $server): mixed
    {
        return match ($server->authType) {
            'key' => \phpseclib3\Crypt\PublicKeyLoader::load(
                file_get_contents($server->authCredential)
            ),
            'password' => $server->authCredential,
            default => throw new Exception("Tipo de auth no soportado: {$server->authType}"),
        };
    }

    private function extractSizeFromOutput(string $output): ?int
    {
        // Busca patrones como "SIZE:1234567" en el output del comando
        if (preg_match('/SIZE:(\d+)/', $output, $matches)) {
            return (int) $matches[1];
        }
        return null;
    }
}
