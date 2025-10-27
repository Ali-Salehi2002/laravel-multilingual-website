<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InspectionItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'truck_mixer_inspection_id',
        'item_number',
        'item_title',
        'is_checked',
        'description',
    ];

    protected $casts = [
        'is_checked' => 'boolean',
    ];

    public function truckMixerInspection()
    {
        return $this->belongsTo(TruckMixerInspection::class);
    }
}
