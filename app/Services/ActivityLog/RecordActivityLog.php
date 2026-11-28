<?php

declare(strict_types=1);

namespace App\Services\ActivityLog;

use App\Data\ActivityLog\ActivityLogData;
use App\Models\ActivityLog;
use App\Repositories\Contracts\ActivityLogRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Spatie\Activitylog\Facades\LogBatch;

/**
 * Global invokable service for recording audit/activity logs across suadmin.
 *
 * Usage via DI:
 *   ($this->recordActivity)(event: 'created', description: '...', subject: $model, logName: 'coupon');
 *
 * Usage via global helper:
 *   record_activity(event: 'status_changed', description: '...', subject: $model, logName: 'coupon');
 */
final readonly class RecordActivityLog
{
    private const SENSITIVE_KEYS = [
        'password',
        'password_confirmation',
        'current_password',
        'customer_password',
        'remember_token',
        'token',
        'access_token',
        'refresh_token',
        'secret',
        'client_secret',
        'api_key',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    private const DEFAULT_DIFF_IGNORED_KEYS = [
        'created_at',
        'updated_at',
        'deleted_at',
        'remember_token',
    ];

    public function __construct(
        private ActivityLogRepositoryInterface $repository,
    ) {}

    public function __invoke(
        string $event,
        string $description,
        ?Model $subject = null,
        ?string $logName = null,
        array $old = [],
        array $attributes = [],
        array $extra = [],
        ?Model $causer = null,
        ?string $subjectType = null,
        int|string|null $subjectId = null,
    ): ?ActivityLog {
        if (! config('activitylog.enabled', true)) {
            return null;
        }

        $resolvedLogName = $logName ?: (string) config('activitylog.default_log_name', 'default');
        $resolvedCauser = $causer ?? $this->resolveDefaultCauser();

        $properties = array_filter([
            'old'        => $this->scrubSensitive($old),
            'attributes' => $this->scrubSensitive($attributes),
            'extra'      => $this->scrubSensitive($extra),
            'meta'       => $this->captureRequestMeta(),
        ], static fn (array $section): bool => $section !== []);

        $payload = new ActivityLogData(
            logName: $resolvedLogName,
            event: $event,
            description: $description,
            subjectType: $subject ? $subject->getMorphClass() : $subjectType,
            subjectId: $subject ? $subject->getKey() : $subjectId,
            causerType: $resolvedCauser?->getMorphClass(),
            causerId: $resolvedCauser?->getKey(),
            properties: $properties,
            batchUuid: LogBatch::getUuid(),
        );

        try {
            return $this->repository->record($payload);
        } catch (\Throwable $e) {
            if (! config('activitylog.fail_silently', true)) {
                throw $e;
            }

            Log::error('ActivityLog record failed: ' . $e->getMessage(), [
                'log_name'    => $resolvedLogName,
                'event'       => $event,
                'description' => $description,
                'exception'   => $e,
            ]);

            return null;
        }
    }

    /**
     * Compute changed fields between two attribute snapshots.
     *
     * @return array{old: array<string, mixed>, attributes: array<string, mixed>}
     */
    public static function diff(array $before, array $after, array $ignore = []): array
    {
        $ignored = array_flip(array_merge(self::DEFAULT_DIFF_IGNORED_KEYS, $ignore));
        $old = [];
        $changed = [];

        $keys = array_unique(array_merge(array_keys($before), array_keys($after)));

        foreach ($keys as $key) {
            if (isset($ignored[$key])) {
                continue;
            }

            $beforeVal = $before[$key] ?? null;
            $afterVal = $after[$key] ?? null;

            if (self::valuesDiffer($beforeVal, $afterVal)) {
                $old[$key] = $beforeVal;
                $changed[$key] = $afterVal;
            }
        }

        return [
            'old'        => $old,
            'attributes' => $changed,
        ];
    }

    private static function valuesDiffer(mixed $a, mixed $b): bool
    {
        if ($a === $b) {
            return false;
        }

        if ($a === null || $b === null) {
            return true;
        }

        if (is_bool($a) || is_bool($b)) {
            return (bool) $a !== (bool) $b;
        }

        if (is_numeric($a) && is_numeric($b)) {
            return (float) $a !== (float) $b;
        }

        if (is_array($a) || is_array($b)) {
            return $a !== $b;
        }

        return (string) $a !== (string) $b;
    }

    private function resolveDefaultCauser(): ?Model
    {
        $driver = config('activitylog.default_auth_driver');
        $user = Auth::guard($driver)->user();

        return $user instanceof Model ? $user : null;
    }

    private function scrubSensitive(array $data): array
    {
        $clean = [];

        foreach ($data as $key => $value) {
            $normalizedKey = strtolower((string) $key);

            if ($this->isSensitiveKey($normalizedKey)) {
                $clean[$key] = '[REDACTED]';
                continue;
            }

            $clean[$key] = is_array($value) ? $this->scrubSensitive($value) : $value;
        }

        return $clean;
    }

    private function isSensitiveKey(string $key): bool
    {
        if (in_array($key, self::SENSITIVE_KEYS, true)) {
            return true;
        }

        return str_contains($key, 'password') || str_contains($key, 'secret');
    }

    private function captureRequestMeta(): array
    {
        $inConsole = app()->runningInConsole() && ! app()->runningUnitTests();

        if ($inConsole) {
            return [
                'app'    => config('app.name', 'suadmin'),
                'source' => 'console',
            ];
        }

        $request = request();
        if (! $request) {
            return [
                'app'    => config('app.name', 'suadmin'),
                'source' => 'system',
            ];
        }

        return array_filter([
            'app'        => config('app.name', 'suadmin'),
            'source'     => 'http',
            'ip'         => $request->ip(),
            'method'     => $request->method(),
            'url'        => Str::limit($request->fullUrl(), 500, ''),
            'route'      => $request->route()?->getName(),
            'user_agent' => $request->userAgent() ? Str::limit($request->userAgent(), 255, '') : null,
        ], static fn (mixed $v): bool => $v !== null && $v !== '');
    }
}
