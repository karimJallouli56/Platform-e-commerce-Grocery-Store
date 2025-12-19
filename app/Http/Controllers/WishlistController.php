<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlist = session()->get('wishlist', []);
        return view('wishlist.index', compact('wishlist'));
    }

    public function add(Request $request)
    {
        $productId = $request->input('product_id');
        $product = Product::findOrFail($productId);

        $wishlist = session()->get('wishlist', []);

        // Use only product ID as the unique key
        if (!isset($wishlist[$productId])) {
            $wishlist[$productId] = [
                'id' => $productId,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->images->first()->image ?? 'default.jpg',
            ];

            session()->put('wishlist', $wishlist);

            return response()->json([
                'success' => true,
                'message' => 'Added to wishlist!',
                'count' => count($wishlist)
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Already in wishlist.',
            'count' => count($wishlist)
        ]);
    }

    public function remove(Request $request)
    {
        $productId = $request->input('product_id');
        $wishlist = session()->get('wishlist', []);

        if (isset($wishlist[$productId])) {
            unset($wishlist[$productId]);
            session()->put('wishlist', $wishlist);

            return response()->json([
                'success' => true,
                'message' => 'Product removed from wishlist!',
                'count' => count($wishlist),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Item not found.',
            'count' => count($wishlist),
        ]);
    }


    public static function isInWishlist($productId)
    {
        $wishlist = session('wishlist', []);
        foreach (array_keys($wishlist) as $key) {
            if (strpos($key, $productId . ':') === 0) {
                return true;
            }
        }
        return false;
    }
}
