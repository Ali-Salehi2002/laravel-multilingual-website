<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenderControle extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'tender_id',
        'documents_status',
        'documents_status_explanation',
        'participation_status',
        'participation_status_explanation',
        'final_result',
        'final_result_explanation',
    ];

    public function tender()
    {
        return $this->belongsTo(Tender::class);
    }
}
