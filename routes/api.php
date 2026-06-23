<?php

use App\Features\Api\BackupController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/backups', [BackupController::class, 'store']);
    Route::get('/servers/{serverId}/backups', [BackupController::class, 'index']);
    Route::get('/backups/{id}', [BackupController::class, 'show']);
    Route::get('/backups/failed/recent', [BackupController::class, 'failed']);
});

Route::get('/health', function () {
    return response()->json(['status' => 'OK', 'time' => now()->toIso8601String()]);
});
