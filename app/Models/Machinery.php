<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Machinery extends Model
{
    use HasFactory;
     protected $fillable = [
        'type',
        'name',
        'plate',
    ];

    public function services()
    {
        return $this->hasMany(MachineService::class);
    }

    /**
    * Get the latest (most recent) service for this machinery.
    */
    public function latestService()
    {
        return $this->hasOne(MachineService::class)->latestOfMany('next_date');
    }

    public function additionalInfo()
    {
        return $this->hasOne(MachineryAdditionalInfo::class);
    }

    public function VehicleInsurance()
    {
        return $this->hasMany(VehicleInsurance::class);
    }

}
