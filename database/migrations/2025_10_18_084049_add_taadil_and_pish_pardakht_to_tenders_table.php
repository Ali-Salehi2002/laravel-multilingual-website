<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenders', function (Blueprint $table) {
            $table->boolean('taadil')->nullable()->after('payment_method'); // تعدیل
            $table->boolean('pish_pardakht')->nullable()->after('taadil'); // پیش پرداخت
        });
    }

    public function down(): void
    {
        Schema::table('tenders', function (Blueprint $table) {
            $table->dropColumn(['taadil', 'pish_pardakht']);
        });
    }
};
