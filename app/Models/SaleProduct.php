<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'requested_product',
        'estimated_volume',
        'client_volume',
        'unit_price',
        'user_id',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
    public function product()
{
    return $this->belongsTo(ProductForSale::class, 'requested_product');
}

}
