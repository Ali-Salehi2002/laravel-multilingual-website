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
            // Drop the enum column
            $table->dropColumn('status');
        });

        Schema::table('tenders', function (Blueprint $table) {
            // Add it back as string with same default
            $table->string('status')->default('in_progress')->after('proposal_deadline');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenders', function (Blueprint $table) {
            // Drop string column
            $table->dropColumn('status');
        });

        Schema::table('tenders', function (Blueprint $table) {
            // Restore enum version
            $table->enum('status', ['in_progress', 'concluded'])->default('in_progress')->after('proposal_deadline');
        });
    }
};
