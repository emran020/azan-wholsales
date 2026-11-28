<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * `product_image_thumb` was a varchar(255) sized for the old short
     * local-disk paths (e.g. /storage/images/product/thumb-xxx.jpg).
     * Signed S3 URLs are much longer (query-string signature included)
     * and were getting truncated/rejected on insert once order items
     * started snapshotting S3 thumbnail URLs.
     */
    public function up(): void
    {
        Schema::table('product_order_items', function (Blueprint $table) {
            $table->text('product_image_thumb')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('product_order_items', function (Blueprint $table) {
            $table->string('product_image_thumb')->nullable()->change();
        });
    }
};
