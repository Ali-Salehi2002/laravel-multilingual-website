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
        // Change the won column from boolean to enum with values: won, lost, didnt_participate
        if (Schema::hasColumn('tender_controles', 'won')) {
            // Step 1: Temporarily change won to VARCHAR to allow any value
            DB::statement("ALTER TABLE `tender_controles` MODIFY `won` VARCHAR(50)");
            
            // Step 2: Map existing boolean values to new enum values
            // 1 -> 'won', 0 -> 'lost', null -> null (will be 'didnt_participate' or left as null)
            DB::table('tender_controles')->where('won', '1')->update(['won' => 'won']);
            DB::table('tender_controles')->where('won', '0')->update(['won' => 'lost']);
            
            // Step 3: Rename the column to 'result' and change it to ENUM
            DB::statement("ALTER TABLE `tender_controles` CHANGE `won` `result` ENUM('won', 'lost', 'didnt_participate') NULL");
        }

        // Also rename won_explanation to result_explanation
        if (Schema::hasColumn('tender_controles', 'won_explanation')) {
            Schema::table('tender_controles', function (Blueprint $table) {
                $table->renameColumn('won_explanation', 'result_explanation');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert result back to won (boolean)
        if (Schema::hasColumn('tender_controles', 'result')) {
            // Step 1: Temporarily change to VARCHAR
            DB::statement("ALTER TABLE `tender_controles` MODIFY `result` VARCHAR(50)");
            
            // Step 2: Map enum values back to boolean
            DB::table('tender_controles')->where('result', 'won')->update(['result' => '1']);
            DB::table('tender_controles')->where('result', 'lost')->update(['result' => '0']);
            DB::table('tender_controles')->where('result', 'didnt_participate')->update(['result' => null]);
            
            // Step 3: Rename and change to boolean
            DB::statement("ALTER TABLE `tender_controles` CHANGE `result` `won` TINYINT(1) NULL");
        }

        // Revert result_explanation back to won_explanation
        if (Schema::hasColumn('tender_controles', 'result_explanation')) {
            Schema::table('tender_controles', function (Blueprint $table) {
                $table->renameColumn('result_explanation', 'won_explanation');
            });
        }
    }
};
