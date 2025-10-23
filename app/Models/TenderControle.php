<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenderControle extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'tender_id',
        'documents_sent',
        'documents_explanation',
        'won',
        'won_explanation',
        'status',
    ];

    public function tender()
    {
        return $this->belongsTo(Tender::class);
    }
}
