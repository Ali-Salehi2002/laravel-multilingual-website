<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('vehicle_insurances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('machinery_id')
                ->constrained('machineries')
                ->onDelete('cascade'); // delete insurance records if machinery deleted

            $table->string('insurance_number')->nullable();   // شماره بیمه نامه
            $table->string('insurer')->nullable();           // بیمه گذار
            $table->date('start_date')->nullable();          // تاریخ شروع
            $table->date('end_date')->nullable();            // تاریخ پایان

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_insurances');
    }

};
