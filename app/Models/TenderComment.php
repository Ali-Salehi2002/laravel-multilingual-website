<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenderComment extends Model
{
    use HasFactory;

    protected $table = 'tender_comments';

    protected $fillable = ['tender_id', 'user_id', 'approved', 'explanation'];

    public function tender()
    {
        return $this->belongsTo(Tender::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
