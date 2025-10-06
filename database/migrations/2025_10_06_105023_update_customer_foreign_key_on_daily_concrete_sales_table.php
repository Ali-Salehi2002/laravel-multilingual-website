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
            // Drop the old foreign key first
            $table->dropForeign(['customer_id']);

            // Add new foreign key with cascading updates
            $table->foreign('customer_id')
                  ->references('id')->on('daily_customers')
                  ->onUpdate('cascade')
                  ->onDelete('restrict'); // prevents deleting if sales exist
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('daily_concrete_sales', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);

            // Revert back to default behavior
            $table->foreign('customer_id')
                  ->references('id')->on('daily_customers')
                  ->onUpdate('restrict')
                  ->onDelete('restrict');
        });
    }
};
