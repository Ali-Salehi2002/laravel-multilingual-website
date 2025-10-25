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
        Schema::table('inspection_item_responses', function (Blueprint $table) {
            $table->foreign('inspection_checklist_item_id')
                  ->references('id')
                  ->on('inspection_checklist_items')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inspection_item_responses', function (Blueprint $table) {
            $table->dropForeign(['inspection_checklist_item_id']);
        });
    }
};
