<?php

namespace App\Models;

use App\Http\Controllers\Admin\Daily\DailyInputMaterialController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyReport extends Model
{
      protected $fillable = [
        'report_date',
    ];

    /**
     * Relations
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function personnels()
    {
        return $this->hasMany(DailyPersonnel::class);
    }

    public function foods()
    {
        return $this->hasMany(DailyFood::class);
    }

    public function inventories()
    {
        return $this->hasMany(DailyInventory::class);
    }

    public function dailyInputMaterials()
    {
        return $this->hasMany(DailyInputMaterial::class);
    }
    public function compressorTankerPerformances()
    {
        return $this->hasMany(CompressorTankerPerformance::class);
    }
    public function concreteSales()
    {
        return $this->hasMany(DailyConcreteSale::class);
    }

    public function machineries()
    {
        return $this->hasMany(DailyMachinery::class);
    }

     public function breakdowns()
    {
        return $this->hasMany(DailyMachineryBreakdown::class);
    }
}
