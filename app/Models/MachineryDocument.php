<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MachineryDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'machinery_id',
        'document_name',
        'document_place_id',
        'notes',
    ];

    /**
     * Get the machinery that owns this document.
     */
    public function machinery()
    {
        return $this->belongsTo(Machinery::class);
    }

    /**
     * Get the place where this document is stored.
     */
    public function documentPlace()
    {
        return $this->belongsTo(DocumentPlace::class);
    }

    /**
     * Get all custody records for this document.
     */
    public function custodyRecords()
    {
        return $this->hasMany(DocumentCustodyRecord::class);
    }

    /**
     * Get the latest custody record for this document.
     */
    public function latestCustodyRecord()
    {
        return $this->hasOne(DocumentCustodyRecord::class)->latestOfMany('delivery_date');
    }

    /**
     * Check if document is currently in custody (not returned).
     */
    public function isInCustody()
    {
        $latest = $this->latestCustodyRecord;
        return $latest && $latest->status === 'تحویل شده';
    }
}
