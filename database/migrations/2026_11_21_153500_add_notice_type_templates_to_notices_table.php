<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notices', function (Blueprint $table) {
            if (! Schema::hasColumn('notices', 'notice_type')) {
                $table->string('notice_type', 50)->nullable()->unique()->after('reseller_status');
            }
        });

        $now = now();
        $defaults = [
            'auto_deactivate' => [
                'notice_title' => 'রিসেলার প্যানেল নিষ্ক্রিয়করণ (Account Deactivated)',
                'notice_details' => 'সম্মানিত {name}, আমাদের সিস্টেম পলিসি অনুযায়ী গত {days} দিনে কোনো অর্ডার সম্পন্ন না করায় আপনার রিসেলার প্যানেল ও স্টোর স্বয়ংক্রিয়ভাবে নিষ্ক্রিয় (Deactivate) হয়েছে। পুনরায় সক্রিয় করতে সাপোর্ট টিমের সাথে যোগাযোগ করুন।',
            ],
            'auto_store_deactivate' => [
                'notice_title' => 'রিসেলার স্টোর নিষ্ক্রিয়করণ (Store Deactivated)',
                'notice_details' => 'সম্মানিত {name}, গত {days} দিনে কোনো অর্ডার সম্পন্ন না করায় আপনার স্টোর "{store_name}" স্বয়ংক্রিয়ভাবে নিষ্ক্রিয় (Deactivate) হয়েছে। পুনরায় সক্রিয় করতে সাপোর্ট টিমের সাথে যোগাযোগ করুন।',
            ],
            'manual_deactivate' => [
                'notice_title' => 'রিসেলার প্যানেল নিষ্ক্রিয়করণ (Account Deactivated)',
                'notice_details' => 'সম্মানিত {name}, আপনার রিসেলার প্যানেল নিষ্ক্রিয় (Deactivate) করা হয়েছে। কারণ: {reason}। যেকোনো সহায়তার জন্য সাপোর্ট টিমের সাথে যোগাযোগ করুন।',
            ],
            'reactivate' => [
                'notice_title' => 'রিসেলার প্যানেল সক্রিয় হয়েছে (Account Activated)',
                'notice_details' => 'সম্মানিত {name}, আপনার রিসেলার প্যানেল ও স্টোর সক্রিয় (Active) করা হয়েছে। এখন থেকে আপনি নিয়মিত অর্ডার পরিচালনা করতে পারবেন।',
            ],
            'store_deactivate' => [
                'notice_title' => 'রিসেলার স্টোর নিষ্ক্রিয়করণ (Store Deactivated)',
                'notice_details' => 'সম্মানিত {name}, আপনার স্টোর "{store_name}" নিষ্ক্রিয় (Deactivate) করা হয়েছে। কারণ: {reason}। যেকোনো সহায়তার জন্য সাপোর্ট টিমের সাথে যোগাযোগ করুন।',
            ],
            'store_activate' => [
                'notice_title' => 'রিসেলার স্টোর সক্রিয় হয়েছে (Store Activated)',
                'notice_details' => 'সম্মানিত {name}, আপনার স্টোর "{store_name}" সক্রিয় (Active) করা হয়েছে।',
            ],
        ];

        foreach ($defaults as $type => $tpl) {
            $exists = DB::table('notices')->where('notice_type', $type)->exists();
            if (! $exists) {
                DB::table('notices')->insert([
                    'reseller_id' => null,
                    'notice_title' => $tpl['notice_title'],
                    'notice_details' => $tpl['notice_details'],
                    'notice_status' => 1,
                    'reseller_status' => 'sepecifiq_reseller',
                    'notice_type' => $type,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('notices', 'notice_type')) {
            DB::table('notices')->whereNotNull('notice_type')->delete();
            Schema::table('notices', function (Blueprint $table) {
                $table->dropUnique(['notice_type']);
                $table->dropColumn('notice_type');
            });
        }
    }
};
