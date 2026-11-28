<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Ai\AiSkill;
use App\Models\Ai\AiSkillVersion;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface AiSkillRepositoryInterface
{
    public function paginated(string $keyword = '', int $perPage = 25): LengthAwarePaginator;

    public function allActive(): Collection;

    public function findOrFail(int $id): AiSkill;

    public function findByKey(string $key): ?AiSkill;

    /** The published version a run should use, or null if the skill has none. */
    public function publishedVersion(string $key): ?AiSkillVersion;

    public function create(array $data): AiSkill;

    public function update(int $id, array $data): void;

    /**
     * Store a new draft version. Published versions are never edited in place:
     * the system prompt is the cached prefix, so a byte change would destroy
     * every cache hit for that skill.
     */
    public function addVersion(int $skillId, array $data): AiSkillVersion;

    /** Publish one version and unpublish the rest of that skill's versions. */
    public function publishVersion(int $versionId): AiSkillVersion;

    /**
     * Delete one of the skill's versions that is not live. Usage history
     * keeps its rows; the foreign key only clears their link to the version.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException when the version is not this skill's
     * @throws \DomainException when the version is the live one
     */
    public function deleteVersion(int $skillId, int $versionId): AiSkillVersion;
}
