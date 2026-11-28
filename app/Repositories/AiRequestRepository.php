<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Ai\AiRequest;
use App\Repositories\Contracts\AiRequestRepositoryInterface;
use DateTimeInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AiRequestRepository implements AiRequestRepositoryInterface
{
    public function __construct(protected AiRequest $model) {}

    public function record(array $data): AiRequest
    {
        return $this->model->create($data);
    }

    public function paginated(array $filters = [], int $perPage = 50): LengthAwarePaginator
    {
        return $this->model
            ->with('user:id,name,email')
            ->when($filters['feature'] ?? null, fn ($q, $v) => $q->where('feature', $v))
            ->when($filters['provider'] ?? null, fn ($q, $v) => $q->where('provider', $v))
            ->when($filters['model'] ?? null, fn ($q, $v) => $q->where('model', $v))
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($filters['user_id'] ?? null, fn ($q, $v) => $q->where('user_id', $v))
            ->when($filters['from'] ?? null, fn ($q, $v) => $q->where('created_at', '>=', $v))
            ->when($filters['to'] ?? null, fn ($q, $v) => $q->where('created_at', '<=', $v))
            ->when($filters['q'] ?? null, fn ($q, $v) => $q->where(function ($w) use ($v): void {
                $like = '%'.$v.'%';
                $w->where('feature', 'like', $like)
                    ->orWhere('provider', 'like', $like)
                    ->orWhere('model', 'like', $like)
                    ->orWhere('status', 'like', $like)
                    ->orWhere('error_code', 'like', $like)
                    ->orWhere('error_message', 'like', $like)
                    ->orWhere('uuid', 'like', $like)
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $like)->orWhere('email', 'like', $like));
            }))
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Values that actually occur in the log, so the filter dropdowns can
     * never offer a choice that returns nothing.
     */
    public function filterOptions(): array
    {
        $distinct = fn (string $column) => $this->model->newQuery()
            ->whereNotNull($column)
            ->where($column, '!=', '')
            ->distinct()
            ->orderBy($column)
            ->pluck($column)
            ->all();

        return [
            'features' => $distinct('feature'),
            'providers' => $distinct('provider'),
            'models' => $distinct('model'),
            'statuses' => $distinct('status'),
        ];
    }

    /** Users who have made at least one call, for the user filter. */
    public function usersWithCalls(): Collection
    {
        $table = $this->model->getTable();

        return $this->model->newQuery()
            ->join('users', 'users.id', '=', $table.'.user_id')
            ->distinct()
            ->orderBy('users.name')
            ->get(['users.id', 'users.name', 'users.email'])
            ->toBase();
    }

    public function spend(DateTimeInterface $since, ?string $feature = null, ?int $userId = null): float
    {
        return (float) $this->model
            ->where('created_at', '>=', $since)
            ->when($feature, fn ($q, $v) => $q->where('feature', $v))
            ->when($userId, fn ($q, $v) => $q->where('user_id', $v))
            ->sum('cost_usd');
    }

    public function spendByFeature(DateTimeInterface $since): Collection
    {
        return $this->model
            ->where('created_at', '>=', $since)
            ->groupBy('feature')
            ->orderByDesc('cost_usd')
            ->get([
                'feature',
                DB::raw('SUM(cost_usd) as cost_usd'),
                DB::raw('COUNT(*) as calls'),
                DB::raw('SUM(input_tokens) as input_tokens'),
                DB::raw('SUM(output_tokens) as output_tokens'),
            ]);
    }

    public function cacheHitRate(DateTimeInterface $since): float
    {
        $row = $this->model
            ->where('created_at', '>=', $since)
            ->where('status', 'success')
            ->first([
                DB::raw('SUM(input_tokens) as fresh_tokens'),
                DB::raw('SUM(cache_read_tokens) as cached_tokens'),
            ]);

        $fresh = (int) ($row->fresh_tokens ?? 0);
        $cached = (int) ($row->cached_tokens ?? 0);
        $total = $fresh + $cached;

        return $total > 0 ? round($cached / $total, 4) : 0.0;
    }
}
