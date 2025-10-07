<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyCustomer extends Model
{
    use HasFactory;
    protected $fillable = ['id','company_name', 'name', 'phone'];

    public $incrementing = false;
    protected $keyType = 'int';

    public function concreteSales()
    {
        return $this->hasMany(DailyConcreteSale::class, 'customer_id');
    }
}
