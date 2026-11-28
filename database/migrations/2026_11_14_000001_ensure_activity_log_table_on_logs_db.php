<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $connection = config('activitylog.database_connection') ?: config('database.default');
        $tableName = config('activitylog.table_name', 'activity_log');
        $schema = Schema::connection($connection);

        if (! $schema->hasTable($tableName)) {
            $schema->create($tableName, function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('log_name')->nullable();
                $table->text('description');
                $table->nullableMorphs('subject', 'subject');
                $table->string('event')->nullable();
                $table->nullableMorphs('causer', 'causer');
                $table->json('properties')->nullable();
                $table->uuid('batch_uuid')->nullable();
                $table->timestamps();

                $table->index('log_name');
                $table->index('event');
                $table->index('batch_uuid');
                $table->index('created_at');
                $table->index(['log_name', 'event'], 'activity_log_name_event_idx');
            });

            return;
        }

        // Upgrade legacy Spatie v3 table non-destructively if created by another app.
        $hasEvent = $schema->hasColumn($tableName, 'event');
        $hasBatchUuid = $schema->hasColumn($tableName, 'batch_uuid');

        if (! $hasEvent || ! $hasBatchUuid) {
            $schema->table($tableName, function (Blueprint $table) use ($hasEvent, $hasBatchUuid) {
                if (! $hasEvent) {
                    $table->string('event')->nullable()->after('subject_type');
                    $table->index('event');
                }
                if (! $hasBatchUuid) {
                    $table->uuid('batch_uuid')->nullable()->after('properties');
                    $table->index('batch_uuid');
                }
            });
        }
    }

    public function down(): void
    {
        // Intentionally non-destructive because eurasia_logs.activity_log may be shared across apps.
    }
};
