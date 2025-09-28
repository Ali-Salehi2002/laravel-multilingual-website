<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyMachinery extends Model
{
     use HasFactory;

    protected $fillable = [
        'daily_report_id',
        'user_id',
        'machine_name',
        'unit',
        'count',
        'active',
        'inactive',
        'location',
        'owner',
        'notes',
    ];

    // Relations
    public function dailyReport()
    {
        return $this->belongsTo(DailyReport::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function breakdowns()
    {
        return $this->hasMany(DailyMachineryBreakdown::class);
    }
}
