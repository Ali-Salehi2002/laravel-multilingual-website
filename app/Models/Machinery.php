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

    public function latestInsurance()
    {
        // Your VehicleInsurance model uses 'start_date'
        return $this->hasOne(VehicleInsurance::class)->latestOfMany('start_date');
    }

    /**
     * Latest inspection for this machinery.
     */
    public function latestInspection()
    {
        // Your VehicleInspection model uses 'valid_until'
        return $this->hasOne(VehicleInspection::class)->latestOfMany('valid_until');
    }

    /**
     * Truck mixer inspections for this machinery.
     */
    public function truckMixerInspections()
    {
        return $this->hasMany(TruckMixerInspection::class);
    }

    /**
     * Latest truck mixer inspection for this machinery.
     */
    public function latestTruckMixerInspection()
    {
        return $this->hasOne(TruckMixerInspection::class)->latestOfMany('inspection_date');
    }

    /**
     * Get all documents for this machinery.
     */
    public function documents()
    {
        return $this->hasMany(MachineryDocument::class);
    }

    /**
     * Get all custody records for this machinery's documents.
     */
    public function custodyRecords()
    {
        return $this->hasManyThrough(DocumentCustodyRecord::class, MachineryDocument::class);
    }
}
