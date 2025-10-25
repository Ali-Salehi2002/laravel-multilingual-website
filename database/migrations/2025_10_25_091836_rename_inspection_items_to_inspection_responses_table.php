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
        // Rename the table
        Schema::rename('inspection_items', 'inspection_item_responses');
        
        // Update the structure
        Schema::table('inspection_item_responses', function (Blueprint $table) {
            // Drop old columns
            $table->dropColumn(['item_number', 'item_title']);
            
            // Add new column (without foreign key for now - will add it later)
            $table->unsignedBigInteger('inspection_checklist_item_id')
                  ->after('truck_mixer_inspection_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inspection_item_responses', function (Blueprint $table) {
            // Drop the column
            $table->dropColumn('inspection_checklist_item_id');
            
            // Restore old columns
            $table->integer('item_number')->after('truck_mixer_inspection_id');
            $table->string('item_title')->after('item_number');
        });
        
        // Rename back
        Schema::rename('inspection_item_responses', 'inspection_items');
    }
};
