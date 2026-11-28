<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Ai\AiProvider;
use App\Repositories\Contracts\AiProviderRepositoryInterface;
use Illuminate\Support\Collection;

class AiProviderRepository implements AiProviderRepositoryInterface
{
    public function __construct(protected AiProvider $model) {}

    public function all(): Collection
    {
        return $this->model->orderBy('sort_order')->orderBy('name')->get();
    }

    public function usable(): Collection
    {
        // Not filtered on api_key in SQL: a provider may hold no key of its
        // own and still be usable on the one the deployment supplies through
        // config/ai.php. isUsable() is the single answer to that question.
        return $this->model
            ->where('is_enabled', true)
            ->orderBy('sort_order')
            ->get()
            ->filter->isUsable()
            ->values();
    }

    public function findByKey(string $key): ?AiProvider
    {
        return $this->model->where('key', $key)->first();
    }

    public function findOrFail(int $id): AiProvider
    {
        return $this->model->findOrFail($id);
    }

    public function update(int $id, array $data): AiProvider
    {
        $provider = $this->model->findOrFail($id);

        // The edit form never renders the real key, so a blank field means
        // "unchanged" rather than "clear it".
        if (blank($data['api_key'] ?? null)) {
            unset($data['api_key']);
        }

        $provider->update($data);

        return $provider->refresh();
    }

    public function setEnabled(int $id, bool $enabled): AiProvider
    {
        $provider = $this->model->findOrFail($id);
        $provider->update(['is_enabled' => $enabled]);

        return $provider->refresh();
    }
}
