<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyMachineryBreakdown extends Model
{
  use HasFactory;

    protected $fillable = [
        'daily_machinery_id',
        'user_id',
        'machine_name',
        'plate_number',
        'driver',
        'breakdown_reason',
    ];

    // Relations
    public function dailyMachinery()
    {
        return $this->belongsTo(DailyMachinery::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
