<?php

namespace App\Http\Controllers\Api;

use App\Domains\Backup\Actions\CreateBackupAction;
use App\Domains\Backup\Data\CreateBackupDTO;
use App\Domains\Server\Repositories\ServerRepository;
use App\Domains\Server\Repositories\ServerRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateBackupRequest;
use App\Http\Resources\BackupResource;

class BackupController extends Controller
{
    public function __construct(
        private CreateBackupAction $createAction,
        private ServerRepositoryInterface $serverRepository
    ) {}

    public function store(CreateBackupRequest $request)
    {
        $dto = CreateBackupDTO::fromRequest($request->validated());

        $backup = $this->createAction->execute($dto);

        return new BackupResource($backup);
    }
}
