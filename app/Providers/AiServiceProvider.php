<?php

declare(strict_types=1);

namespace App\Providers;

use App\Repositories\AiBudgetRepository;
use App\Repositories\AiDraftRepository;
use App\Repositories\AiModelPriceRepository;
use App\Repositories\AiProviderRepository;
use App\Repositories\AiRequestRepository;
use App\Repositories\AiSettingRepository;
use App\Repositories\AiSkillRepository;
use App\Repositories\Contracts\AiBudgetRepositoryInterface;
use App\Repositories\Contracts\AiDraftRepositoryInterface;
use App\Repositories\Contracts\AiModelPriceRepositoryInterface;
use App\Repositories\Contracts\AiProviderRepositoryInterface;
use App\Repositories\Contracts\AiRequestRepositoryInterface;
use App\Repositories\Contracts\AiSettingRepositoryInterface;
use App\Repositories\Contracts\AiSkillRepositoryInterface;
use App\Services\Ai\AiClient;
use Illuminate\Support\ServiceProvider;

class AiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AiSkillRepositoryInterface::class, AiSkillRepository::class);
        $this->app->bind(AiRequestRepositoryInterface::class, AiRequestRepository::class);
        $this->app->bind(AiBudgetRepositoryInterface::class, AiBudgetRepository::class);
        $this->app->bind(AiModelPriceRepositoryInterface::class, AiModelPriceRepository::class);
        $this->app->bind(AiProviderRepositoryInterface::class, AiProviderRepository::class);
        $this->app->bind(AiSettingRepositoryInterface::class, AiSettingRepository::class);
        $this->app->bind(AiDraftRepositoryInterface::class, AiDraftRepository::class);

    }
}
