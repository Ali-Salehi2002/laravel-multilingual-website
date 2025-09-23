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
        Schema::create('client_orders', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // client's name
            $table->string('company_name')->nullable();
            $table->string('phone_number');
            $table->string('product_name'); // product being ordered
            $table->string('volume')->nullable(); // quantity/volume, optional
            $table->text('description')->nullable(); // replaces request
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_orders');
    }
};
