<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyConcreteSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'daily_report_id',
        'user_id',
        'customer_name',
        'prev_day_plan',
        'prev_day_sales',
        'deduction',
        'today_plan',
        'description',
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
}
