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
        Schema::table('tenders', function (Blueprint $table) {
            $table->date('visit_date')->nullable()->after('pish_pardakht'); // تاریخ بازدید
            $table->boolean('mandatory_visit')->nullable()->after('visit_date'); // بازدید اجباری یا اختیاری
            $table->string('pish_pardakht_percent')->nullable()->after('mandatory_visit'); // درصد پیش پرداخت
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenders', function (Blueprint $table) {
            if (Schema::hasColumn('tenders', 'visit_date')) {
                $table->dropColumn('visit_date');
            }
            if (Schema::hasColumn('tenders', 'mandatory_visit')) {
                $table->dropColumn('mandatory_visit');
            }
            if (Schema::hasColumn('tenders', 'pish_pardakht_percent')) {
                $table->dropColumn('pish_pardakht_percent');
            }
        });
    }

};
