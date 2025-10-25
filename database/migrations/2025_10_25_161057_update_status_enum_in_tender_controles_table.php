<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update the status column ENUM to include the correct values
        if (Schema::hasColumn('tender_controles', 'status')) {
            DB::statement("ALTER TABLE `tender_controles` MODIFY `status` ENUM('documents_received', 'under_review', 'estimated') NOT NULL DEFAULT 'documents_received'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to revert - this is a fix migration
        // If you need to revert to old values, you would need to know what they were
    }
};
