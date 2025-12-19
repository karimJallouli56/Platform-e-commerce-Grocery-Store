<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = [
            ['title' => 'Snack & Munchies', 'image' => 'images/categories/snack.png'],
            ['title' => 'Bakery & Biscuits', 'image' => 'images/categories/bakery.png'],
            ['title' => 'Instant Food', 'image' => 'images/categories/instant-food.png'],
            ['title' => 'Tea, Coffee & Drinks', 'image' => 'images/categories/tea-coffee.png'],
            ['title' => 'Atta, Rice & Dal', 'image' => 'images/categories/rice-dal.png'],
            ['title' => 'Baby Care', 'image' => 'images/categories/baby-care.png'],
            ['title' => 'Snack & Munchies', 'image' => 'images/categories/snack.png'],
            ['title' => 'Bakery & Biscuits', 'image' => 'images/categories/bakery.png'],
            ['title' => 'Instant Food', 'image' => 'images/categories/instant-food.png'],
            ['title' => 'Tea, Coffee & Drinks', 'image' => 'images/categories/tea-coffee.png'],
            ['title' => 'Atta, Rice & Dal', 'image' => 'images/categories/rice-dal.png'],
            ['title' => 'Baby Care', 'image' => 'images/categories/baby-care.png'],
        ];

        return view('dashboard', compact('categories'));
    }
    public function showDailyDeals()
    {
        $products = [
            [
                'name' => "Roast Ground Coffee",
                'image' => 'assets/images/products/product-img-11.jpg',
                'category' => "Tea, Coffee & Drinks",
                'price' => 13,
                'old_price' => 18,
                'rating' => 4.5,
            ],
            [
                'name' => "Crushed Tomatoes",
                'image' => 'assets/images/products/product-img-12.jpg',
                'category' => "Fruits & Vegetables",
                'price' => 13,
                'old_price' => 18,
                'rating' => 4.5,
            ],
            [
                'name' => "Golden Pineapple",
                'image' => 'assets/images/products/product-img-13.jpg',
                'category' => "Fruits & Vegetables",
                'price' => 13,
                'old_price' => 18,
                'rating' => 4.5,
            ],
        ];

        return view('home', compact('products'));
    }
}
