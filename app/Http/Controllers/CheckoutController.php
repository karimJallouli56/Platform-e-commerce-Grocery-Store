<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Shipping;

class CheckoutController extends Controller
{
    public function showCheckout()
    {
        $cart = session('cart', []);
        $totals = CartController::getCartTotals();
        $shippings = Shipping::all();
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('checkout.index', compact('cart', 'totals', 'shippings'));
    }
    public function successfulOrder(Request $request)
    {
        // Optionnel : tu peux récupérer la dernière commande de l'utilisateur
        $order = Order::where('user_id', auth()->id())
            ->latest()
            ->first();

        return view('checkout.success', compact('order'));
    }
}
