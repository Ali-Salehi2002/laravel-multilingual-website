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
            $table->enum('status', ['دریافت اسناد', 'در دست برسی'])
                  ->default('دریافت اسناد')
                  ->after('won_explanation');
        }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tender_controles', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
