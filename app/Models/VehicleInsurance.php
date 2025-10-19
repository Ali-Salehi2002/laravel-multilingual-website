<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleInsurance  extends Model
{
    use HasFactory;

    protected $fillable = [
        'machinery_id',
        'insurance_number',
        'insurer',
        'start_date',
        'end_date',
    ];

    // Relationship to machinery
    public function machinery()
    {
        return $this->belongsTo(Machinery::class);
    }
}
