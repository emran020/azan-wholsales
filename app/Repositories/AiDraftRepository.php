<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Ai\AiDraft;
use App\Repositories\Contracts\AiDraftRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AiDraftRepository implements AiDraftRepositoryInterface
{
    public function __construct(protected AiDraft $model) {}

    public function paginated(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        return $this->model
            ->when($filters['status'] ?? 'pending', fn ($q, $v) => $q->where('status', $v))
            ->when($filters['field'] ?? null, fn ($q, $v) => $q->where('field', $v))
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findOrFail(int $id): AiDraft
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): AiDraft
    {
        return $this->model->create($data);
    }

    public function pendingCount(): int
    {
        return $this->model->where('status', 'pending')->count();
    }

    public function approve(int $id, int $reviewerId): AiDraft
    {
        return DB::transaction(function () use ($id, $reviewerId): AiDraft {
            /** @var AiDraft $draft */
            $draft = $this->model->lockForUpdate()->findOrFail($id);

            if (! $draft->isPending()) {
                throw new RuntimeException('This draft has already been reviewed.');
            }

            if ($draft->needsHuman()) {
                throw new RuntimeException('The model flagged this one for a human to write. Reject it and write the text by hand.');
            }

            $subject = $draft->subject;

            if ($subject === null) {
                throw new RuntimeException('The record this draft belongs to no longer exists.');
            }

            // Recorded at approval time, not generation time, so the audit
            // trail shows what was actually overwritten.
            $draft->previous_content = $subject->{$draft->field};
            $subject->{$draft->field} = $draft->content;
            $subject->save();

            $draft->fill([
                'status' => 'approved',
                'reviewed_by' => $reviewerId,
                'reviewed_at' => now(),
            ])->save();

            return $draft;
        });
    }

    public function reject(int $id, int $reviewerId, ?string $note = null): AiDraft
    {
        $draft = $this->model->findOrFail($id);

        $draft->update([
            'status' => 'rejected',
            'reviewed_by' => $reviewerId,
            'reviewed_at' => now(),
            'note' => $note,
        ]);

        return $draft->refresh();
    }
}
