<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('machine_services', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('machinery_id')->constrained()->onDelete('cascade');

            $table->date('previous_date')->nullable();
            $table->date('next_date');

            $table->integer('previous_km')->nullable();
            $table->integer('next_km');

            $table->boolean('oil_filter_change')->default(false);
            $table->boolean('oil_change')->default(false);
            $table->boolean('fuel_filter_check')->default(false);
            $table->boolean('fuel_filter_change')->default(false);
            $table->boolean('gearbox_oil_check')->default(false);
            $table->boolean('gearbox_oil_change')->default(false);
            $table->boolean('differential_oil_check')->default(false);
            $table->boolean('differential_oil_change')->default(false);
            $table->boolean('belt_check')->default(false);
            $table->boolean('belt_change')->default(false);
            $table->boolean('brake_oil_check')->default(false);
            $table->boolean('steering_oil_check')->default(false);
            $table->boolean('steering_oil_change')->default(false);
            $table->boolean('water')->default(false);
            $table->boolean('antifreeze')->default(false);
            $table->boolean('air_filter_housing_change')->default(false);
            $table->boolean('engine_air_filter_change')->default(false);
            $table->boolean('air_filter_check')->default(false);
            $table->boolean('greasing')->default(false);
            $table->boolean('tire_pressure')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('machine_services');
    }
};
