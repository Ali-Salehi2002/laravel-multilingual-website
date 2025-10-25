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
        // Check if documents_sent column exists and status doesn't
        if (Schema::hasColumn('tender_controles', 'documents_sent') && 
            !Schema::hasColumn('tender_controles', 'status')) {
            
            // Step 1: Add new status column temporarily nullable
            Schema::table('tender_controles', function (Blueprint $table) {
                $table->enum('status', ['documents_received', 'under_review', 'estimated'])
                    ->nullable()
                    ->after('tender_id');
            });

            // Step 2: Migrate existing data
            // If documents_sent was true (1), set status to 'estimated'
            // If documents_sent was false (0), set status to 'documents_received'
            DB::table('tender_controles')->where('documents_sent', 1)->update(['status' => 'estimated']);
            DB::table('tender_controles')->where('documents_sent', 0)->update(['status' => 'documents_received']);
            DB::table('tender_controles')->whereNull('documents_sent')->update(['status' => 'documents_received']);

            // Step 3: Make status non-nullable with default
            DB::statement("ALTER TABLE `tender_controles` MODIFY `status` ENUM('documents_received', 'under_review', 'estimated') NOT NULL DEFAULT 'documents_received'");

            // Step 4: Drop the old boolean column
            Schema::table('tender_controles', function (Blueprint $table) {
                $table->dropColumn('documents_sent');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('tender_controles', 'status')) {
            // Add back documents_sent column
            if (!Schema::hasColumn('tender_controles', 'documents_sent')) {
                Schema::table('tender_controles', function (Blueprint $table) {
                    $table->boolean('documents_sent')->nullable()->after('tender_id');
                });
                
                // Migrate data back
                DB::table('tender_controles')->where('status', 'estimated')->update(['documents_sent' => 1]);
                DB::table('tender_controles')->whereIn('status', ['documents_received', 'under_review'])->update(['documents_sent' => 0]);
                
                // Make documents_sent non-nullable
                DB::statement("ALTER TABLE `tender_controles` MODIFY `documents_sent` TINYINT(1) NOT NULL DEFAULT 0");
            }
            
            // Drop status column
            Schema::table('tender_controles', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
