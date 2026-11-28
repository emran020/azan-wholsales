<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Ai\AiSkill;
use App\Models\Ai\AiSkillVersion;
use App\Repositories\Contracts\AiSkillRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AiSkillRepository implements AiSkillRepositoryInterface
{
    public function __construct(
        protected AiSkill $model,
        protected AiSkillVersion $versionModel,
    ) {}

    public function paginated(string $keyword = '', int $perPage = 25): LengthAwarePaginator
    {
        return $this->model
            ->with('publishedVersion')
            ->when($keyword, fn ($q) => $q->where(fn ($w) => $w
                ->where('key', 'LIKE', "%{$keyword}%")
                ->orWhere('name', 'LIKE', "%{$keyword}%")))
            ->orderBy('key')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function allActive(): Collection
    {
        return $this->model->where('is_active', true)->orderBy('key')->get();
    }

    public function findOrFail(int $id): AiSkill
    {
        return $this->model->with('versions')->findOrFail($id);
    }

    public function findByKey(string $key): ?AiSkill
    {
        return $this->model->where('key', $key)->first();
    }

    public function publishedVersion(string $key): ?AiSkillVersion
    {
        return $this->versionModel
            ->whereHas('skill', fn ($q) => $q->where('key', $key)->where('is_active', true))
            ->where('is_published', true)
            ->orderByDesc('version')
            ->first();
    }

    public function create(array $data): AiSkill
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): void
    {
        $this->model->where('id', $id)->update($data);
    }

    public function addVersion(int $skillId, array $data): AiSkillVersion
    {
        return DB::transaction(function () use ($skillId, $data): AiSkillVersion {
            $next = (int) $this->versionModel->where('ai_skill_id', $skillId)->max('version') + 1;

            return $this->versionModel->create([...$data,
                'ai_skill_id' => $skillId,
                'version' => $next,
                'is_published' => false,
                'published_at' => null,
            ]);
        });
    }

    public function publishVersion(int $versionId): AiSkillVersion
    {
        return DB::transaction(function () use ($versionId): AiSkillVersion {
            $version = $this->versionModel->findOrFail($versionId);

            $this->versionModel
                ->where('ai_skill_id', $version->ai_skill_id)
                ->where('id', '!=', $version->id)
                ->update(['is_published' => false]);

            $version->update(['is_published' => true, 'published_at' => now()]);

            return $version->refresh();
        });
    }

    public function deleteVersion(int $skillId, int $versionId): AiSkillVersion
    {
        return DB::transaction(function () use ($skillId, $versionId): AiSkillVersion {
            // Locked so a publish racing this delete cannot make it live
            // between the check and the delete.
            $version = $this->versionModel
                ->where('ai_skill_id', $skillId)
                ->lockForUpdate()
                ->findOrFail($versionId);

            if ($version->is_published) {
                throw new \DomainException("Version {$version->version} is live. Publish another version before deleting it.");
            }

            $version->delete();

            return $version;
        });
    }
}
