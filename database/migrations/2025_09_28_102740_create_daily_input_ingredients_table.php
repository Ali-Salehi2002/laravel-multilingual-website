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
        Schema::create('daily_input_ingredients', function (Blueprint $table) {
             $table->id();

            // Link to main report
            $table->foreignId('daily_report_id')->constrained()->onDelete('cascade');

            // Link to user who added this entry
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Ingredient details
            $table->string('item_name');
            $table->string('unit');
            $table->decimal('quantity', 10, 2)->default(0);

            // Specific quantities for locations
            $table->decimal('nakhl_taqi_qty', 10, 2)->default(0);
            $table->decimal('shirino_qty', 10, 2)->default(0);
            $table->decimal('tanker_usage', 10, 2)->default(0);

            // Transport percentages
            $table->decimal('transport_percent_company', 5, 2)->nullable(); // e.g., 30.50%
            $table->decimal('transport_percent_customer', 5, 2)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_input_ingredients');
    }
};
