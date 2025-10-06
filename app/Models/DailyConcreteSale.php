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
        'customer_id',
        'product',
        'sale',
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
       public function customer()
    {
        return $this->belongsTo(DailyCustomer::class, 'customer_id');
    }
}
