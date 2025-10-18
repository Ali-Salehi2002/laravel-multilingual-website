<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MachineService extends Model
{
    use HasFactory;

     protected $fillable = [
        'machinery_id',
        'previous_date',
        'next_date',
        'previous_km',
        'next_km',
        'oil_filter_change',
        'oil_change',
        'fuel_filter_check',
        'fuel_filter_change',
        'gearbox_oil_check',
        'gearbox_oil_change',
        'differential_oil_check',
        'differential_oil_change',
        'belt_check',
        'belt_change',
        'brake_oil_check',
        'steering_oil_check',
        'steering_oil_change',
        'water',
        'antifreeze',
        'air_filter_housing_change',
        'engine_air_filter_change',
        'air_filter_check',
        'greasing',
        'tire_pressure',
    ];

    public function machinery()
    {
        return $this->belongsTo(Machinery::class);
    }
}
