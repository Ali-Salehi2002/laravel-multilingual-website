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
        Schema::create('daily_machinery_breakdowns', function (Blueprint $table) {
            $table->id();

            // Link to machinery
            $table->foreignId('daily_machinery_id')->constrained()->onDelete('cascade');

            // Link to user who reported the breakdown
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Breakdown details
            $table->string('machine_name');
            $table->string('plate_number');
            $table->string('driver')->nullable();
            $table->text('breakdown_reason');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_machinery_breakdowns');
    }
};
