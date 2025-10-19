<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MachineryAdditionalInfo extends Model
{
    use HasFactory;

    protected $fillable = [
        'machinery_id',
        'system',
        'model',
        'capacity',
        'fuel_type',
    ];

    public function machinery()
    {
        return $this->belongsTo(Machinery::class);
    }
}
