<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MachineryAdditionalInfo extends Model
{
    use HasFactory;

    protected $fillable = [
        'machinery_id',
        'system',
        'model',
        'capacity',
        'fuel_type',
        'city_plate',
        'serial_plate',
        'engine_number',
        'chassis_number',
        'vin',
        'car_color',
    ];

    public function machinery()
    {
        return $this->belongsTo(Machinery::class);
    }
}
