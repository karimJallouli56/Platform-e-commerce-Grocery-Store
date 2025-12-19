<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ["user_id", "product_id", "rating", "title", "comment"];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function getIsVerifiedAttribute()
    {
        return Order::where('user_id', $this->user_id)
            ->whereHas('items', function ($q) {
                $q->where('product_id', $this->product_id);
            })->exists();
    }
}
