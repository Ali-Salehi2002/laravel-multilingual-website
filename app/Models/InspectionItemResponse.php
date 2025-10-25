<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InspectionItemResponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'truck_mixer_inspection_id',
        'inspection_checklist_item_id',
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

    public function checklistItem()
    {
        return $this->belongsTo(InspectionChecklistItem::class, 'inspection_checklist_item_id');
    }
}

