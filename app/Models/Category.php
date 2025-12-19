<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'path',
        'parent_id',
    ];
    public function products()
    {
        return $this->hasMany(Product::class);
    }
    // Parent category
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Child categories
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }
    // Attributes assigned to this (sub)category
    public function attributes()
    {
        return $this->hasMany(Attribute::class);
    }

}

