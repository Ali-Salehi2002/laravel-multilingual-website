<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleFollowup extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'followup_text',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
}
