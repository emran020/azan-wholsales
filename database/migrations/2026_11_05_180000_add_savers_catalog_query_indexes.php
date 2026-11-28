<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Shared tables are owned by suadmin; the API uses this same database. */
    private const INDEXES = [
        ['products', 'sa_catalog_brand_visible', ['brand_id', 'status', 'group_display_type', 'deleted_at', 'id']],
        ['products', 'sa_catalog_generic_visible', ['generic_id', 'status', 'group_display_type', 'deleted_at', 'product_type', 'id']],
        ['products', 'sa_catalog_sku', ['sku']],
        ['products', 'sa_catalog_slug', ['slug']],
        ['category_product', 'sa_catalog_category_product', ['category_id', 'product_id']],
        ['category_product', 'sa_catalog_product_category', ['product_id', 'category_id']],
        ['brand_category', 'sa_catalog_brand_category', ['brand_id', 'category_id']],
        ['brand_category', 'sa_catalog_category_brand', ['category_id', 'brand_id']],
        ['product_prices', 'sa_catalog_product_stock', ['product_id', 'warehouse_id', 'deleted_at', 'quantity']],
        ['reviews', 'sa_catalog_product_reviews', ['product_id', 'web_id', 'status', 'rating']],
        ['product_wishlists', 'sa_catalog_customer_wishlist', ['customer_id', 'deleted_at', 'product_id']],
        ['product_images', 'sa_catalog_product_images', ['product_id', 'web_id', 'deleted_at']],
        ['group_products', 'sa_catalog_group_members', ['group_product_id', 'deleted_at', 'product_id']],
        ['combo_products', 'sa_catalog_combo_members', ['combo_product_id', 'deleted_at', 'product_id']],
    ];

    public function up(): void
    {
        foreach (self::INDEXES as [$table, $name, $columns]) {
            if (! Schema::hasTable($table) || ! Schema::hasColumns($table, $columns)) {
                continue;
            }
            // Do not duplicate an existing index that already has this leftmost prefix.
            $covered = collect(Schema::getIndexes($table))->contains(fn ($index) =>
                in_array($index['type'] ?? 'btree', ['btree', ''], true)
                && array_slice($index['columns'], 0, count($columns)) === $columns
            );
            if (! $covered && ! Schema::hasIndex($table, $name)) {
                Schema::table($table, fn (Blueprint $blueprint) => $blueprint->index($columns, $name));
            }
        }
    }

    public function down(): void
    {
        foreach (array_reverse(self::INDEXES) as [$table, $name]) {
            if (Schema::hasTable($table) && Schema::hasIndex($table, $name)) {
                Schema::table($table, fn (Blueprint $blueprint) => $blueprint->dropIndex($name));
            }
        }
    }
};
