<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = ['name', 'label', 'parent_id' ,'url','icon','color'];

    public function parent() {
        return $this->belongsTo(Permission::class, 'parent_id');
    }

    public function children() {
        return $this->hasMany(Permission::class, 'parent_id');
    }

    public function users() {
        return $this->belongsToMany(User::class);
    }

    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }

}
