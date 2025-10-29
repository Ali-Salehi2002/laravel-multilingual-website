<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentCustodyRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'machinery_document_id',
        'delivered_to',
        'delivery_date',
        'return_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'delivery_date' => 'date',
        'return_date' => 'date',
    ];

    /**
     * Get the machinery document this custody record belongs to.
     */
    public function machineryDocument()
    {
        return $this->belongsTo(MachineryDocument::class);
    }

    /**
     * Mark the document as returned.
     */
    public function markAsReturned($returnDate = null)
    {
        $this->update([
            'return_date' => $returnDate ?? now(),
            'status' => 'برگشت داده شده',
        ]);
    }

    /**
     * Check if document has been returned.
     */
    public function isReturned()
    {
        return $this->status === 'برگشت داده شده';
    }
}
