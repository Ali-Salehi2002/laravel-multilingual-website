<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenderControle extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'tender_id',
        'status',
        'documents_explanation',
        'result',
        'result_explanation',
        'assigned_inspectors',
    ];

    protected $casts = [
        'status' => 'string',
        'result' => 'string',
        'assigned_inspectors' => 'array',
    ];

    public function tender()
    {
        return $this->belongsTo(Tender::class);
    }
}
