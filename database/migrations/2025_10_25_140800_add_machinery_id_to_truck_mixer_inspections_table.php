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
        Schema::table('truck_mixer_inspections', function (Blueprint $table) {
            $table->foreignId('machinery_id')->after('id')->nullable()->constrained('machineries')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('truck_mixer_inspections', function (Blueprint $table) {
            $table->dropForeign(['machinery_id']);
            $table->dropColumn('machinery_id');
        });
    }
};
