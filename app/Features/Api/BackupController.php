<?php

namespace App\Features\Api;

use App\Domains\Backup\Data\CreateBackupDTO;
use App\Domains\Backup\Repositories\BackupRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateBackupRequest;
use App\Http\Resources\BackupResource;
use App\Jobs\ProcessBackupJob;
use Illuminate\Http\JsonResponse;

class BackupController extends Controller
{
    public function __construct(
        private BackupRepositoryInterface $repository,
    ) {}

    public function store(CreateBackupRequest $request): JsonResponse
    {
        $dto = CreateBackupDTO::fromRequest($request->validated());

        // Encolar el job en lugar de ejecutar sincrónicamente
        ProcessBackupJob::dispatch($dto);

        return response()->json([
            'message' => 'Respaldo encolado correctamente',
            'server_id' => $dto->serverId,
            'type' => $dto->type,
            'status' => 'queued',
        ], 202);  // 202 Accepted = procesamiento en curso
    }

    public function index(int $serverId): JsonResponse
    {
        $backups = $this->repository->getRecentByServer($serverId);
        return BackupResource::collection($backups)->response();
    }

    public function show(int $id): JsonResponse
    {
        $backup = $this->repository->find($id);

        if (!$backup) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return (new BackupResource($backup))->response();
    }

    public function failed(): JsonResponse
    {
        $failed = $this->repository->getFailedBackupsLast24Hours();
        return BackupResource::collection($failed)->response();
    }
}
