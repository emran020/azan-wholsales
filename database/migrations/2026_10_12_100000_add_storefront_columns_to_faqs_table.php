<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * faqs was created by azanapi for the reseller (Azan) site and has no
 * storefront column. suadmin now manages FAQs for every storefront, so rows
 * are scoped by web_id like the rest of the shared schema.
 *
 * The default of 3 (Azan) keeps the existing reseller rows — and azanapi's own
 * FAQ writers, which don't know about web_id — on the Azan storefront.
 */
return new class extends Migration
{
    public function up(): void
    {
        // On a fresh database suadmin migrates before azanapi, so the table
        // may not exist yet.
        if (! Schema::hasTable('faqs')) {
            Schema::create('faqs', function (Blueprint $table) {
                $table->id();
                $table->unsignedTinyInteger('web_id')->default(3);
                $table->string('title');
                $table->longText('descriptions');
                $table->unsignedInteger('position')->default(0);
                $table->boolean('status')->default(1);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();

                $table->index(['web_id', 'status', 'position']);
            });

            return;
        }

        Schema::table('faqs', function (Blueprint $table) {
            if (! Schema::hasColumn('faqs', 'web_id')) {
                $table->unsignedTinyInteger('web_id')->default(3)->after('id');
            }
            if (! Schema::hasColumn('faqs', 'position')) {
                $table->unsignedInteger('position')->default(0)->after('descriptions');
            }
            if (! Schema::hasColumn('faqs', 'status')) {
                $table->boolean('status')->default(1)->after('position');
            }
            if (! Schema::hasColumn('faqs', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable()->after('status');
            }
            if (! Schema::hasColumn('faqs', 'updated_by')) {
                $table->unsignedBigInteger('updated_by')->nullable()->after('created_by');
            }
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->index(['web_id', 'status', 'position']);
        });
    }

    public function down(): void
    {
        Schema::table('faqs', function (Blueprint $table) {
            $table->dropIndex(['web_id', 'status', 'position']);
            $table->dropColumn(['web_id', 'position', 'status', 'created_by', 'updated_by']);
        });
    }
};
