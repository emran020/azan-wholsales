<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bangla question/answer next to the English ones (same `_bn` convention as
 * generics and product_forms). Nullable because existing rows, and FAQs
 * created through azanapi's reseller admin API, have no Bangla; suadmin's
 * form requires both languages.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('faqs', function (Blueprint $table) {
            $table->string('title_bn')->nullable()->after('title');
            $table->longText('descriptions_bn')->nullable()->after('descriptions');
        });
    }

    public function down(): void
    {
        Schema::table('faqs', function (Blueprint $table) {
            $table->dropColumn(['title_bn', 'descriptions_bn']);
        });
    }
};
