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
           Schema::table('users', function (Blueprint $table) {
            // Remove old is_admin column
            $table->dropColumn('is_admin');

            // Add new columns
            $table->boolean('is_superuser')->default(0);
            $table->boolean('is_staff')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
            Schema::table('users', function (Blueprint $table) {
            // Rollback changes
            $table->boolean('is_admin')->default(0);
            $table->dropColumn(['is_superuser', 'is_staff']);
        });
    }
};
