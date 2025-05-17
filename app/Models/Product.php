<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\productAttributeValue;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'mainimg',
        'dmainimg',
        'description',
        'usage',
        'value',
        'howto',
        'benefits',
        'safety',
        'bag',
        'environment',
        'exprationtime',
        'view_count',
        'recyclebin',
        'recyclebincountdown',
        'preview',
        'metadesc',
        'topsale',
    ];

    public function categories(){
        return $this->belongsToMany(Category::class);
    }
    
    public function attributes(){
        return $this->belongsToMany(Attribute::class)->using(productAttributeValue::class)->withPivot(['value_id']);
    }
}
