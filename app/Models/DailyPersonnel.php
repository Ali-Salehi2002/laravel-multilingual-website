<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyPersonnel extends Model
{
    use HasFactory;

    protected $fillable = [
        'daily_report_id',
        'user_id',
        'position',
        'count_present',
        'count_absent',
        'count_mission_leave',
    ];

    /**
     * Relations
     */
    public function dailyReport()
    {
        return $this->belongsTo(DailyReport::class, 'daily_report_id');
    } 

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
