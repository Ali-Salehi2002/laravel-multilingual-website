<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Projects extends Model
{
    protected $fillable = [
        'title',
        'active',
        'waiting',
        'mainimg',
        'secondimg',
        'thirdimg',
        'forthimg',
        'description',
        'pin',
        'client',
        'month',
        'year',
        'category',
        'status',
        'recyclebin',
        'recyclebincountdown',
        'preview',
        'metadesc',
    ];

    public function images()
    {
        return $this->hasMany(ProjectImage::class, 'project_id')->orderBy('sort_order');
    }
}
