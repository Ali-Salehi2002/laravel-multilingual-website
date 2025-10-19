<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::table('machinery_additional_infos', function (Blueprint $table) {
            $table->string('city_plate')->nullable()->after('fuel_type');        // شهر پلاک
            $table->string('serial_plate')->nullable()->after('city_plate');     // سریال پلاک
            $table->string('engine_number')->nullable()->after('serial_plate');  // شماره موتور
            $table->string('chassis_number')->nullable()->after('engine_number'); // شماره شاسی
            $table->string('vin')->nullable()->after('chassis_number');           // VIN
            $table->string('car_color')->nullable()->after('vin');                // رنگ خودرو
        });
    }

    public function down(): void
    {
        Schema::table('machinery_additional_infos', function (Blueprint $table) {
            $table->dropColumn([
                'city_plate',
                'serial_plate',
                'engine_number',
                'chassis_number',
                'vin',
                'car_color',
            ]);
        });
    }

};
