<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientOrder extends Model
{
    use HasFactory;
      protected $fillable = [
        'name',
        'company_name',
        'phone_number',
        'product_name',
        'volume',
        'description',
    ];
}
