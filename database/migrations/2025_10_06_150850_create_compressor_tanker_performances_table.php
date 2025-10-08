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
          Schema::create('compressor_tanker_performances', function (Blueprint $table) {
            $table->id();

            // Link directly to the main daily report
            $table->foreignId('daily_report_id')->constrained()->onDelete('cascade');

            // Performance columns
            $table->string('compressor_tanker')->nullable(); // کمپرسور و تانکر (string)
            $table->decimal('service_2', 10, 2)->default(0); // سرویس 2 (decimal)$table->decimal('quantity', 10, 2)->default(0);           // مقدار
            $table->decimal('quantity', 10, 2)->default(0);
            $table->decimal('nakhl_taqi_2', 10, 2)->default(0);       // نخل تقی (again)
            $table->decimal('shirino_2', 10, 2)->default(0);         // شیرینو (again)

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compressor_tanker_performances');
    }
};
