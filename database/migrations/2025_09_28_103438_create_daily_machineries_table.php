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
        Schema::create('daily_machineries', function (Blueprint $table) {
            $table->id();

            // Link to main report
            $table->foreignId('daily_report_id')->constrained()->onDelete('cascade');

            // Link to user
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Machinery details
            $table->string('machine_name');
            $table->string('unit');
            $table->integer('count')->default(0);
            $table->integer('active')->default(0);   // فعال
            $table->integer('inactive')->default(0); // غیر فعال
            $table->string('location');
            $table->string('owner');
            $table->text('notes')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_machineries');
    }
};
