<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyConcreteSale extends Model
{
    use HasFactory;

    protected $fillable = ['daily_report_id', 'customer_name', 'product', 'sale', 'user_id'];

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
