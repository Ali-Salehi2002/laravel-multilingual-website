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
        if (Schema::hasColumn('daily_reports', 'day_of_week')) {
            Schema::table('daily_reports', function (Blueprint $table) {
                $table->dropColumn('day_of_week');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('daily_reports', 'day_of_week')) {
            Schema::table('daily_reports', function (Blueprint $table) {
                // place column after report_date so schema reads nicely
                $table->string('day_of_week')->after('report_date');
            });
        }
    }
};
