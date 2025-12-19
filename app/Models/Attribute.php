<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attribute extends Model
{
    protected $fillable = ['name', 'value_type', 'category_id',];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
