<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('generics', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 255)->index();
            $table->mediumText('overview')->nullable();
            $table->mediumText('quick_tips')->nullable();
            $table->mediumText('safety_advices')->nullable();
            $table->mediumText('question_answer')->nullable();
            $table->mediumText('brief_description')->nullable();
            $table->mediumText('overview_bn')->nullable();
            $table->mediumText('quick_tips_bn')->nullable();
            $table->mediumText('safety_advices_bn')->nullable();
            $table->mediumText('brief_description_bn')->nullable();
            $table->mediumText('question_answer_bn')->nullable();
            $table->boolean('is_controlled')->default(false);
            $table->boolean('is_antibiotics')->default(false);
            $table->string('status', 15)->default('inactive');
            $table->string('approval_status', 15)->default('new');
            $table->unsignedInteger('supervised_by')->default(0);
            $table->dateTime('supervised_at')->nullable();
            $table->unsignedInteger('modified_by')->default(0);
            $table->dateTime('modified_at')->nullable();
            $table->unsignedInteger('created_by')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('generics');
    }
};
