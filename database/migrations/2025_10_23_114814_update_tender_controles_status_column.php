<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add the new nullable enum column first
        Schema::table('tender_controles', function (Blueprint $table) {
            $table->enum('status', ['در دست برسی', 'دریافت اسناد', 'اسناد ارسال شد'])
                  ->nullable()
                  ->after('won_explanation');
        });

        // 2. Migrate existing data from documents_sent to status
        DB::table('tender_controles')->update([
            'status' => DB::raw("CASE 
                WHEN documents_sent = 1 THEN 'اسناد ارسال شد' 
                ELSE 'دریافت اسناد' 
            END")
        ]);

        // 3. Drop the old boolean column
        Schema::table('tender_controles', function (Blueprint $table) {
            $table->dropColumn('documents_sent');
        });
    }

    public function down(): void
    { 
        // 1. Re-add the boolean column
        Schema::table('tender_controles', function (Blueprint $table) {
            $table->boolean('documents_sent')->default(false)->after('won_explanation');
        });

        // 2. Migrate data back from enum to boolean
        DB::table('tender_controles')->update([
            'documents_sent' => DB::raw("CASE 
                WHEN status = 'اسناد ارسال شد' THEN 1 
                ELSE 0 
            END")
        ]);

        // 3. Drop the enum column
        Schema::table('tender_controles', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
