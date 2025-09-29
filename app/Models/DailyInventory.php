<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyInventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'daily_report_id',
        'user_id',
        'item_name',
        'unit',
        'nakhl_taqi_qty',
        'shirino_1_qty',
        'shirino_1_5_qty',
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
