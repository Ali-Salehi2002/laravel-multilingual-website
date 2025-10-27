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
            // Step 1: Temporarily change status to VARCHAR to allow any value
            DB::statement("ALTER TABLE `tender_controles` MODIFY `status` VARCHAR(50)");
            
            // Step 2: Update any invalid values to 'documents_received'
            // Map common variations to the correct values
            DB::table('tender_controles')
                ->whereNotIn('status', ['documents_received', 'under_review', 'estimated'])
                ->update(['status' => 'documents_received']);
            
            // Step 3: Now change it back to ENUM with the correct values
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
