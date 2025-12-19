<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'old_price',
        'sku',
        'stock',
        'category_id',
        'subcategory_id',
        'qty_vendu',
        'supplier_id',
        'description',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function attributeValues()
    {
        return $this->hasMany(AttributeValue::class);
    }
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
    public function subcategory()
    {
        return $this->belongsTo(Category::class, 'subcategory_id');
    }
    public function suppliers()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    //reviews

    // Average rating
    public function averageRating(): float
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    // Total number of ratings
    public function ratingCount(): int
    {
        return $this->reviews()->count();
    }

    // Count per star
    public function ratingCounts(): array
    {
        $ratings = $this->reviews()->pluck('rating');
        $counts = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];

        foreach ($ratings as $rating) {
            $counts[$rating]++;
        }

        return $counts;
    }

    // Rating percentages
    public function ratingPercentages(): array
    {
        $counts = $this->ratingCounts();
        $total = array_sum($counts);
        $percentages = [];

        foreach ($counts as $star => $count) {
            $percentages[$star] = $total > 0 ? round(($count / $total) * 100) : 0;
        }

        return $percentages;
    }

}