<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $connection = config('wholesaler-routing.api_logs.connection')
            ?: config('activitylog.database_connection')
            ?: config('database.default');

        $schema = Schema::connection($connection);

        if (! $schema->hasTable('api_logs')) {
            $schema->create('api_logs', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('direction', 10)->index();
                $table->string('channel', 40)->index();
                $table->string('actor_id', 64)->nullable()->index();
                $table->char('correlation_id', 36)->nullable()->index();
                $table->string('method', 10);
                $table->string('endpoint', 255);
                $table->json('request_headers')->nullable();
                $table->json('request_payload')->nullable();
                $table->json('response_payload')->nullable();
                $table->unsignedSmallInteger('status_code')->default(200)->index();
                $table->unsignedInteger('execution_time_ms')->default(0);
                $table->timestamp('created_at')->useCurrent()->index();
            });
        }
    }

    public function down(): void
    {
        $connection = config('wholesaler-routing.api_logs.connection')
            ?: config('activitylog.database_connection')
            ?: config('database.default');

        Schema::connection($connection)->dropIfExists('api_logs');
    }
};
