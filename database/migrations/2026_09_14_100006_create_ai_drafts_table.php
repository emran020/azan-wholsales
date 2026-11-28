<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Generated text waits here until a person approves it.
 *
 * Nothing the model writes reaches a storefront field directly: bad SEO copy
 * is published to Google, and on medicine listings a wrong sentence is a
 * regulatory problem, not just a quality one.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_drafts', function (Blueprint $table): void {
            $table->id();
            $table->string('subject_type', 120);      // App\Models\Product
            $table->unsignedBigInteger('subject_id');
            $table->string('field', 60);              // short_description
            $table->longText('content')->nullable();
            $table->longText('previous_content')->nullable();  // what approval would overwrite
            $table->string('status', 20)->default('pending');  // pending|approved|rejected|failed
            $table->string('skill_key', 100);
            $table->foreignId('ai_request_id')->nullable()->constrained('ai_requests')->nullOnDelete();
            $table->unsignedBigInteger('generated_by')->nullable();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['subject_type', 'subject_id', 'field']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_drafts');
    }
};
