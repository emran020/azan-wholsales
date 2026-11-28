<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Spend ceilings, checked before a call is made rather than after the bill
 * arrives. scope_key holds the feature name, user id or role name depending
 * on scope; it is null for the global budget.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_budgets', function (Blueprint $table): void {
            $table->id();
            $table->string('scope', 20);                   // global | feature | user | role
            $table->string('scope_key', 120)->nullable();
            $table->string('period', 10);                  // day | month
            $table->decimal('limit_usd', 10, 2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['scope', 'scope_key', 'period'], 'ai_budgets_scope_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_budgets');
    }
};
