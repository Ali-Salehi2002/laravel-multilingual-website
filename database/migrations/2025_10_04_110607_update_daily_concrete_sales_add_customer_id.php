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
            // Drop old column
            $table->dropColumn('customer_name');

            // Add new foreign key column
            $table->foreignId('customer_id')
                ->constrained('daily_customers')
                ->onDelete('cascade')
                ->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('daily_concrete_sales', function (Blueprint $table) {
            // Rollback: drop customer_id and restore customer_name
            $table->dropForeign(['customer_id']);
            $table->dropColumn('customer_id');

            $table->string('customer_name')->after('user_id');
        });
    }
};
