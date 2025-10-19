<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleInspection extends Model
{
    use HasFactory;
     
    protected $fillable = [
        'machinery_id',
        'valid_until',
    ];

    // Optional: define the relationship to Machinery
    public function machinery()
    {
        return $this->belongsTo(Machinery::class);
    }
}
