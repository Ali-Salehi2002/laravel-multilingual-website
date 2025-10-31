<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tender_controles', function (Blueprint $table) {
            // وضعیت: دریافت اسناد / در حال بررسی
            $table->string('documents_status')->nullable();
            $table->string('documents_status_explanation')->nullable();
            // برآورد شده / شرکت نکرده
            $table->string('participation_status')->nullable();
            $table->string('participation_status_explanation')->nullable();
            // نتیجه نهایی: برنده شده / برنده نشده
            $table->string('final_result')->nullable();
            $table->string('final_result_explanation')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tender_controles', function (Blueprint $table) {
            $table->dropColumn([
                'documents_status', 'documents_status_explanation',
                'participation_status', 'participation_status_explanation',
                'final_result', 'final_result_explanation',
            ]);
        });
    }
};
