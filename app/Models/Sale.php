<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'responsible_name',
        'address',
        'phone',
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
}
