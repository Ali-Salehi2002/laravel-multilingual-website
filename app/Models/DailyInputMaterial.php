<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyInputMaterial extends Model
{ 
    use HasFactory;

     protected $fillable = [
        'daily_report_id',
        'user_id',
        'supplier_id',
        'unit',
        'service_1',
        'nakhl_taqi_1',
        'shirino_1',
    ];

    public function dailyReport()
    {
        return $this->belongsTo(DailyReport::class);
    }

    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
