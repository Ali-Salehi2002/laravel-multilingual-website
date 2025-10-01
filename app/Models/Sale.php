<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'address',
        'negotiation_start',
        'main_negotiation',
        'negotiation_date',
        'next_negotiation_date',
        'reason',
        'final_result',
        'total_price',
    ];

    public function products()
    {
        return $this->hasMany(SaleProduct::class);
    }

    public function followups()
    {
        return $this->hasMany(SaleFollowup::class);
    }
      public function user()
    {
        return $this->belongsTo(User::class);
    }
     public function responsibles()
    {
        return $this->hasMany(SaleResponsible::class);
    }

    // Sale.php
    public function getNextActionDateAttribute()
    {
        $latestFollowupDate = $this->followUps->max('next_followup_date');

        return $latestFollowupDate ?? $this->next_negotiation_date;
    }

    public function scopeDashboardOrder($query, $finalResult = null)
    {
        $query->with(['products', 'followUps'])
            ->withMax('followUps', 'next_followup_date');

        if ($finalResult) {
            $query->where('final_result', $finalResult);
        } else {
            $query->whereNull('final_result');
        }

        $query->orderByRaw('COALESCE(follow_ups_max_next_followup_date, next_negotiation_date) ASC');

        return $query;
    }

}
