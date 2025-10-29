<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentPlace extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Get all machinery documents stored in this place.
     */
    public function machineryDocuments()
    {
        return $this->hasMany(MachineryDocument::class);
    }
}
