<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyInputIngredient extends Model
{
     use HasFactory;

     protected $fillable = [
        'daily_report_id',
        'item_name',
        'user_id',
        'unit',
        'quantity',
        'nakhl_taqi_qty',
        'shirino_qty',
        'tanker_usage',
        'transport_percent_company',
        'transport_percent_customer',
    ];

    // Relation to the main report
    public function dailyReport()
    {
        return $this->belongsTo(DailyReport::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
