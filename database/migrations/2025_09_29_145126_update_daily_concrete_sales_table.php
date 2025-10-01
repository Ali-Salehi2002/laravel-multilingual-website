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
          Schema::table('daily_concrete_sales', function (Blueprint $table) {
            // Drop old columns
            $table->dropColumn([
                'prev_day_plan',
                'prev_day_sales',
                'deduction',
                'today_plan',
                'description'
            ]);

            // Add new columns
            $table->string('product');
            $table->decimal('sale', 10, 2)->default(0);
        });
    } 

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('daily_concrete_sales', function (Blueprint $table) {
            // Remove new columns
            $table->dropColumn(['product', 'sale']);

            // Re-add old columns
            $table->decimal('prev_day_plan', 10, 2)->default(0);
            $table->decimal('prev_day_sales', 10, 2)->default(0);
            $table->decimal('deduction', 10, 2)->default(0);
            $table->decimal('today_plan', 10, 2)->default(0);
            $table->text('description')->nullable();
        });
    }
};
