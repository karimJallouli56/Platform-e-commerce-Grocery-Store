<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

use Carbon\Carbon;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = session()->get('cart', []);
        $totals = self::getCartTotals();
        $user = Auth::user();
        // dd($user, $user->toArray());
        return view('cart.index', compact('cartItems', 'cartItems', 'totals'));
    }

    public function add(Request $request)
    {
        $productId = $request->input('product_id');
        $variant = $request->input('variant', '');
        $quantity = $request->input('quantity', 1);

        $product = Product::findOrFail($productId);
        $cart = session()->get('cart', []);

        $cartKey = $productId;

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                'id' => $productId,
                'name' => $product->name,
                'price' => $product->price,
                'original_price' => $product->old_price ?? $product->price,
                'image' => $product->images->first()->image ?? 'default.jpg',
                'quantity' => $quantity,
                'variant' => $variant,
                'stock' => $product->stock,
            ];
        }
        session()->put('cart', $cart);

        // Detect if AJAX request and return JSON
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Product added to cart!',
                'count' => count($cart)
            ]);
        }

        // Otherwise redirect as normal
        return redirect()->route('cart.index')->with('success', 'Product added to cart!');
    }

    public function update(Request $request)
    {
        $key = $request->input('key');
        $quantity = (int) $request->input('quantity');
        $cart = session()->get('cart', []);

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] = $quantity;
            session()->put('cart', $cart);

            return response()->json(['success' => true, 'count' => count($cart)]);
        }

        return response()->json(['success' => false, 'message' => 'Product not found.', 'count' => count($cart)]);
    }

    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);
        $key = $request->input('key');

        if (isset($cart[$key])) {
            unset($cart[$key]);
            session()->put('cart', $cart);
            return response()->json(['success' => true, 'count' => count($cart)]);
        }

        return response()->json(['success' => false, 'message' => 'Item not found.', 'count' => count($cart)]);
    }


    public static function getCartQuantity($productId)
    {
        $cart = session('cart', []);
        $total = 0;

        foreach ($cart as $key => $item) {
            [$id, $variant] = explode(':', $key, 2);
            if ($id == $productId) {
                $total += $item['quantity'];
            }
        }

        return $total;
    }
    public static function getCartTotals()
    {
        $cart = session('cart', []);
        $subtotal = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $serviceFee = $subtotal > 0 ? 3.00 : 0;
        $shippingFee = $subtotal > 0 ? 10.00 : 0;
        $total = $subtotal + $serviceFee + $shippingFee;

        return [
            'subtotal' => $subtotal,
            'service_fee' => $serviceFee,
            'shipping_fee' => $shippingFee,
            'total' => $total
        ];
    }
    public function totals()
    {
        $totals = self::getCartTotals();

        return response()->json([
            'success' => true,
            'totals' => [
                'subtotal' => number_format($totals['subtotal'], 2),
                'service_fee' => number_format($totals['service_fee'], 2),
                'shipping_fee' => number_format($totals['shipping_fee'], 2),
                'total' => number_format($totals['total'], 2),
            ]
        ]);
    }



    public function placeOrder(Request $request)
    {
        $cart = session()->get('cart', []);
        $totals = self::getCartTotals();

        if (empty($cart)) {
            return redirect()->back()->with('error', 'Your cart is empty.');
        }

        $request->validate([
            'payment_method' => 'required|in:card,paypal,cod',
        ]);

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please log in to place your order.');
        }

        // Create Order
        $order = Order::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'subtotal' => $totals['subtotal'],
            'service_fee' => $totals['service_fee'],
            'shipping_id' => $request->shipping_id,
            'total' => $request->total,
            'payment_method' => $request->payment_method,
            'created_at' => now(),
        ]);


        // Loop through cart and create order items
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
            // Update product stock and qty_vendu
            $product = Product::find($item['id']);
            if ($product) {
                $product->stock = max(0, $product->stock - $item['quantity']);
                $product->qty_vendu += $item['quantity'];
                $product->save();
            }
        }

        // Clear cart
        session()->forget('cart');

        return redirect()->route('checkout.success')->with('success', 'Order placed successfully!');



    }
}