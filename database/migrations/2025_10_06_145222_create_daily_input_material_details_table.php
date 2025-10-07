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
        Schema::create('daily_input_material_details', function (Blueprint $table) {
            $table->id();

            // Link to daily input material
            $table->foreignId('daily_input_material_id')->constrained()->onDelete('cascade');

            $table->decimal('compressor_tanker', 10, 2)->default(0); // کمپرسور و تانکر
            $table->string('service_2')->nullable(); // سرویس (again)
            $table->decimal('quantity', 10, 2)->default(0); // مقدار
            $table->decimal('nakhl_taqi_2', 10, 2)->default(0); // نخل تقی (again)
            $table->decimal('shirino_2', 10, 2)->default(0); // شیرینو (again)

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_input_material_details');
    }
};
