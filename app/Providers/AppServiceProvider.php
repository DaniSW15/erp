<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(\App\Domains\Backup\Repositories\BackupRepositoryInterface::class,
            \App\Domains\Backup\Repositories\EloquentBackupRepository::class);

        $this->app->bind(\App\Domains\Backup\Actions\CreateBackupAction::class, function ($app) {
            return new \App\Domains\Backup\Actions\CreateBackupAction(
                $app->make(\App\Domains\Backup\Repositories\BackupRepositoryInterface::class),
                $app->make(\App\Domains\Infrastructure\Services\ServerConnector::class),
                $app->make(\App\Domains\Infrastructure\Services\NotificationService::class)
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
