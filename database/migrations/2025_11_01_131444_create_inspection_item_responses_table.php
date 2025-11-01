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

        Schema::disableForeignKeyConstraints();

        Schema::dropIfExists('inspection_item_responses');

        Schema::enableForeignKeyConstraints();

        Schema::create('inspection_item_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('truck_mixer_inspection_id')
                ->constrained('truck_mixer_inspections')
                ->onDelete('cascade');
            $table->foreignId('inspection_checklist_item_id')
                ->constrained('inspection_checklist_items')
                ->onDelete('cascade');
            $table->boolean('is_checked')->default(false); // pass/fail
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inspection_item_responses');
    }
};
