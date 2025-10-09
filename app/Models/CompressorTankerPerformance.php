<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompressorTankerPerformance extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     *
     * @var array
     */
    protected $fillable = [
        'daily_report_id',
        'compressor_tanker',
        'service_2',
        'quantity',
        'nakhl_taqi_2',
        'shirino_2',
    ];

    /* -------------------------
       Relationships
       ------------------------- */

    /**
     * The daily report this performance belongs to.
     */
    public function dailyReport()
    {
        return $this->belongsTo(DailyReport::class);
    }

}
