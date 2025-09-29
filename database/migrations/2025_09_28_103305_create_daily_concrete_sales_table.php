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
        Schema::create('daily_concrete_sales', function (Blueprint $table) {
            $table->id();

            // Link to main report
            $table->foreignId('daily_report_id')->constrained()->onDelete('cascade');

            // Link to user
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Sale details
            $table->string('customer_name');
            $table->decimal('prev_day_plan', 10, 2)->default(0);
            $table->decimal('prev_day_sales', 10, 2)->default(0);
            $table->decimal('deduction', 10, 2)->default(0);
            $table->decimal('today_plan', 10, 2)->default(0);
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_concrete_sales');
    }
};
