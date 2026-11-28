<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Medicine purchases live in the same purchases / purchase_items tables as
 * general purchases so stock, average cost, returns and supplier ledgers keep
 * working unchanged. These columns hold the pharma invoice breakdown
 * (TP, free qty, discounts, VAT, MPO discount) on top of that.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            if (! Schema::hasColumn('purchases', 'purchase_type')) {
                $table->tinyInteger('purchase_type')->default(1)->after('id')
                    ->comment('General=1, Medicine=2');
            }
            if (! Schema::hasColumn('purchases', 'total_tp_amount')) {
                $table->decimal('total_tp_amount', 15, 2)->default(0)->after('total_amount');
            }
            if (! Schema::hasColumn('purchases', 'total_item_discount')) {
                $table->decimal('total_item_discount', 15, 2)->default(0)->after('total_tp_amount');
            }
            if (! Schema::hasColumn('purchases', 'total_vat_amount')) {
                $table->decimal('total_vat_amount', 15, 2)->default(0)->after('total_item_discount');
            }
            if (! Schema::hasColumn('purchases', 'mpo_discount_type')) {
                $table->string('mpo_discount_type', 10)->nullable()->after('total_vat_amount')
                    ->comment('percent | flat');
            }
            if (! Schema::hasColumn('purchases', 'mpo_discount_value')) {
                $table->decimal('mpo_discount_value', 15, 2)->default(0)->after('mpo_discount_type');
            }
        });

        Schema::table('purchase_items', function (Blueprint $table) {
            if (! Schema::hasColumn('purchase_items', 'free_qty')) {
                $table->integer('free_qty')->default(0)->after('quantity')
                    ->comment('Included in quantity; quantity = paid qty + free qty');
            }
            if (! Schema::hasColumn('purchase_items', 'tp')) {
                $table->decimal('tp', 15, 2)->default(0)->after('purchase_cost')->comment('Unit trade price');
            }
            if (! Schema::hasColumn('purchase_items', 'r_discount')) {
                $table->decimal('r_discount', 15, 2)->default(0)->after('tp')->comment('Line flat discount');
            }
            if (! Schema::hasColumn('purchase_items', 'f_discount_percent')) {
                $table->decimal('f_discount_percent', 5, 2)->default(0)->after('r_discount');
            }
            if (! Schema::hasColumn('purchase_items', 'f_discount_amount')) {
                $table->decimal('f_discount_amount', 15, 2)->default(0)->after('f_discount_percent');
            }
            if (! Schema::hasColumn('purchase_items', 'vat_percent')) {
                $table->decimal('vat_percent', 5, 2)->default(0)->after('f_discount_amount');
            }
            if (! Schema::hasColumn('purchase_items', 'vat_amount')) {
                $table->decimal('vat_amount', 15, 2)->default(0)->after('vat_percent');
            }
            if (! Schema::hasColumn('purchase_items', 'vat_on_free')) {
                $table->boolean('vat_on_free')->default(false)->after('vat_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('purchase_items', function (Blueprint $table) {
            $table->dropColumn([
                'free_qty', 'tp', 'r_discount', 'f_discount_percent',
                'f_discount_amount', 'vat_percent', 'vat_amount', 'vat_on_free',
            ]);
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn([
                'purchase_type', 'total_tp_amount', 'total_item_discount',
                'total_vat_amount', 'mpo_discount_type', 'mpo_discount_value',
            ]);
        });
    }
};
