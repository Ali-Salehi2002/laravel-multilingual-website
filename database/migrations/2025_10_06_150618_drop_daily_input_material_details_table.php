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
        Schema::dropIfExists('daily_input_material_details');
    }

    public function down(): void
    {
        Schema::create('daily_input_material_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daily_input_material_id')->constrained('daily_input_materials')->onDelete('cascade');
            $table->decimal('compressor_tanker', 10, 2)->default(0);
            $table->string('service_2')->nullable();
            $table->decimal('quantity', 10, 2)->default(0);
            $table->decimal('nakhl_taqi_2', 10, 2)->default(0);
            $table->decimal('shirino_2', 10, 2)->default(0);
            $table->timestamps();
        });
    }
};
