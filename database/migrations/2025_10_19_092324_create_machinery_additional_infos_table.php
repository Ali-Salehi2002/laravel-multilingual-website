<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('machinery_additional_infos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('machinery_id')
                  ->constrained('machineries')
                  ->onDelete('cascade');
            $table->string('system')->nullable();       // سیستم
            $table->string('model')->nullable();        // مدل
            $table->string('capacity')->nullable();     // ظرفیت
            $table->string('fuel_type')->nullable();    // نوع سوخت
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('machinery_additional_infos');
    }
};
