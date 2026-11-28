<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\Activitylog\Models\Activity as SpatieActivity;

class ActivityLog extends SpatieActivity
{
    /**
     * ActivityLog rows live on the dedicated logs connection (mysql2), while
     * domain models (User, Coupon, Product, etc.) live on the default app
     * connection. Override both newRelatedInstance (lazy load) and newMorphTo
     * (eager load) so morphTo relations do not inherit mysql2 when the related
     * model leaves $connection unset.
     */
    protected function newRelatedInstance($class)
    {
        return tap(new $class, function ($instance) {
            if (! $instance->getConnectionName()) {
                $instance->setConnection(config('database.default'));
            }
        });
    }

    protected function newMorphTo(Builder $query, Model $parent, $foreignKey, $ownerKey, $type, $relation)
    {
        return new class($query, $parent, $foreignKey, $ownerKey, $type, $relation) extends MorphTo {
            public function createModelByType($type)
            {
                $class = Model::getActualClassNameForMorph($type);

                return tap(new $class, function ($instance) {
                    if (! $instance->getConnectionName()) {
                        $instance->setConnection(config('database.default'));
                    }
                });
            }
        };
    }

    public function oldValues(): array
    {
        $old = data_get($this->properties, 'old', []);

        return is_array($old) ? $old : [];
    }

    public function newValues(): array
    {
        $attributes = data_get($this->properties, 'attributes', []);

        return is_array($attributes) ? $attributes : [];
    }

    public function extraValues(): array
    {
        $extra = data_get($this->properties, 'extra', []);

        return is_array($extra) ? $extra : [];
    }

    public function metaValues(): array
    {
        $meta = data_get($this->properties, 'meta', []);

        return is_array($meta) ? $meta : [];
    }

    public function subjectLabel(): string
    {
        if (! $this->subject_type && ! $this->subject_id) {
            return '—';
        }

        $shortType = $this->subject_type ? class_basename($this->subject_type) : 'Model';

        return $this->subject_id !== null
            ? "{$shortType} #{$this->subject_id}"
            : $shortType;
    }
}
