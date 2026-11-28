<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('record_locks', function (Blueprint $table) {
            $table->id();
            $table->string('lockable_type');
            $table->unsignedBigInteger('lockable_id');
            $table->unsignedBigInteger('user_id');
            $table->string('user_name');
            $table->timestamp('locked_at');
            $table->timestamp('expires_at')->index();
            $table->timestamps();

            $table->unique(['lockable_type', 'lockable_id']);
            $table->index(['lockable_type', 'lockable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('record_locks');
    }
};
