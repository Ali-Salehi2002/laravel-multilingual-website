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
         Schema::table('daily_reports', function (Blueprint $table) {
            // Drop old/unnecessary columns
            $table->dropColumn([
                'weather', 
                'worksite_status',
                'working_hours',
                'start_pouring_asaluyeh',
                'start_pouring_nakhl_taqi'
            ]);

            // Drop relation to user
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('daily_reports', function (Blueprint $table) {
            $table->string('weather')->nullable();
            $table->enum('worksite_status', ['فعال', 'غیر فعال']);
            $table->string('working_hours')->nullable();
            $table->string('start_pouring_asaluyeh', 5)->default('0');
            $table->string('start_pouring_nakhl_taqi', 5)->default('0');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
        });
    }
};
