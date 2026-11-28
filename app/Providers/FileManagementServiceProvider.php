<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\FileManagerServiceInterface;
use App\Contracts\FileRepositoryInterface;
use App\Contracts\S3UploadServiceInterface;
use App\Repositories\FileRepository;
use App\Services\FileManagerService;
use App\Services\S3UploadService;
use Illuminate\Support\ServiceProvider;

class FileManagementServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(FileRepositoryInterface::class, FileRepository::class);
        $this->app->singleton(S3UploadServiceInterface::class, S3UploadService::class);
        $this->app->singleton(FileManagerServiceInterface::class, FileManagerService::class);
    }
}
