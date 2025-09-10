<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductForSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
    ];
}
