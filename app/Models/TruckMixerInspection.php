<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TruckMixerInspection extends Model
{
    use HasFactory;

    protected $fillable = [
        'machinery_id',
        'company_name',
        'inspection_location',
        'inspection_date',
        'user_id',
    ];

    protected $casts = [
        'inspection_date' => 'date',
    ];

    public function inspectionItemResponses()
    {
        return $this->hasMany(InspectionItemResponse::class);
    }
    
    // Keep old relationship name for backwards compatibility (can be removed later)
    public function inspectionItems()
    {
        return $this->inspectionItemResponses();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function machinery()
    {
        return $this->belongsTo(Machinery::class);
    }
}
