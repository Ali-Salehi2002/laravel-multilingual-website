<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleResponsible extends Model
{
    protected $fillable = [
        'sale_id',
        'responsible_name',
        'phone',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
}
