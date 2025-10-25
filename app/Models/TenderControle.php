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
        'won',
        'won_explanation',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function tender()
    {
        return $this->belongsTo(Tender::class);
    }
}
