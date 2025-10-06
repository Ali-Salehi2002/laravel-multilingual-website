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
            Schema::create('daily_input_materials', function (Blueprint $table) {
            $table->id();

            // Link to main report
            $table->foreignId('daily_report_id')->constrained()->onDelete('cascade');

            // Link to user who added this entry
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Link to supplier
            $table->foreignId('supplier_id')->constrained()->onDelete('cascade');

            // Basic columns
            $table->string('unit')->nullable();
            $table->string('service_1')->nullable();
            $table->decimal('nakhl_taqi_1', 10, 2)->default(0);
            $table->decimal('shirino_1', 10, 2)->default(0);
            $table->decimal('total_1', 10, 2)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_input_materials');
    }
};
