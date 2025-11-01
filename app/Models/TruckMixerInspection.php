<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TruckMixerInspection extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'machinery_id',
        'inspection_date',
        'user_id',
    ]; 

    public function items()
{
    return $this->hasMany(InspectionItemResponse::class);
} 

public function machinery()
{
    return $this->belongsTo(Machinery::class);
}

public function user()
{
    return $this->belongsTo(User::class);
}

}
