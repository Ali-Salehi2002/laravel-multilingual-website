<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyReport extends Model
{
      protected $fillable = [
        'report_date',
        'day_of_week',
        'weather',
        'worksite_status',
        'working_hours',
        'start_pouring_asaluyeh',
        'start_pouring_nakhl_taqi',
        'user_id',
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

    public function inputIngredients()
    {
        return $this->hasMany(DailyInputIngredient::class);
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
