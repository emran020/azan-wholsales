<?php

namespace App\Services;

use App\Models\RecordLock;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class RecordLockService
{
    protected int $ttl = 0;

    public function acquire(Model $model, int $userId, string $userName): array
    {
        $type = get_class($model);
        $id = $model->getKey();

        $lock = RecordLock::where('lockable_type', $type)
            ->where('lockable_id', $id)
            ->first();

        if ($lock) {
            if ($lock->user_id === $userId) {
                $lock->update([
                    'locked_at' => now(),
                    'expires_at' => now()->addMinutes($this->ttl),
                ]);
                return ['acquired' => true];
            }

            if ($lock->expires_at->isFuture()) {
                return [
                    'acquired' => false,
                    'locked_by' => $lock->user_name,
                    'locked_by_id' => $lock->user_id,
                    'expires_at' => $lock->expires_at,
                ];
            }

            $lock->delete();
        }

        RecordLock::create([
            'lockable_type' => $type,
            'lockable_id' => $id,
            'user_id' => $userId,
            'user_name' => $userName,
            'locked_at' => now(),
            'expires_at' => now()->addMinutes($this->ttl),
        ]);

        return ['acquired' => true];
    }

    public function release(Model $model, int $userId): void
    {
        RecordLock::where('lockable_type', get_class($model))
            ->where('lockable_id', $model->getKey())
            ->where('user_id', $userId)
            ->delete();
    }

    public function heartbeat(Model $model, int $userId): bool
    {
        $type = get_class($model);
        $id = $model->getKey();

        $lock = RecordLock::where('lockable_type', $type)
            ->where('lockable_id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$lock) {
            return false;
        }

        $lock->update(['expires_at' => now()->addMinutes($this->ttl)]);

        return true;
    }

    public function check(Model $model): ?array
    {
        $lock = RecordLock::where('lockable_type', get_class($model))
            ->where('lockable_id', $model->getKey())
            ->where('expires_at', '>', DB::raw('NOW()'))
            ->first();

        if (!$lock) {
            return null;
        }

        return [
            'user_id' => $lock->user_id,
            'user_name' => $lock->user_name,
            'expires_at' => $lock->expires_at,
        ];
    }

    public function releaseExpired(): void
    {
        RecordLock::where('expires_at', '<', DB::raw('NOW()'))->delete();
    }
}
