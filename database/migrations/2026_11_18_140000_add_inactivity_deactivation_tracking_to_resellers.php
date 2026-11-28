<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resellers', function (Blueprint $table) {
            if (! Schema::hasColumn('resellers', 'deactivation_type')) {
                $table->string('deactivation_type', 30)->nullable()->after('admin_status')->index();
            }
            if (! Schema::hasColumn('resellers', 'deactivated_at')) {
                $table->timestamp('deactivated_at')->nullable()->after('deactivation_type');
            }
            if (! Schema::hasColumn('resellers', 'deactivation_reason')) {
                $table->string('deactivation_reason', 255)->nullable()->after('deactivated_at');
            }
            if (! Schema::hasColumn('resellers', 'reactivated_at')) {
                $table->timestamp('reactivated_at')->nullable()->after('deactivation_reason');
            }
        });

        Schema::table('reseller_stores', function (Blueprint $table) {
            if (! Schema::hasColumn('reseller_stores', 'deactivation_type')) {
                $table->string('deactivation_type', 30)->nullable()->after('status')->index();
            }
            if (! Schema::hasColumn('reseller_stores', 'deactivated_at')) {
                $table->timestamp('deactivated_at')->nullable()->after('deactivation_type');
            }
            if (! Schema::hasColumn('reseller_stores', 'deactivation_reason')) {
                $table->string('deactivation_reason', 255)->nullable()->after('deactivated_at');
            }
            if (! Schema::hasColumn('reseller_stores', 'reactivated_at')) {
                $table->timestamp('reactivated_at')->nullable()->after('deactivation_reason');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reseller_stores', function (Blueprint $table) {
            $cols = array_filter(
                ['deactivation_type', 'deactivated_at', 'deactivation_reason', 'reactivated_at'],
                fn (string $col) => Schema::hasColumn('reseller_stores', $col)
            );
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('resellers', function (Blueprint $table) {
            $cols = array_filter(
                ['deactivation_type', 'deactivated_at', 'deactivation_reason', 'reactivated_at'],
                fn (string $col) => Schema::hasColumn('resellers', $col)
            );
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
