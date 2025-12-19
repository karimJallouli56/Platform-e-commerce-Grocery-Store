<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipping;

class ShippingController extends Controller
{
    public function index()
    {
        $shippings = Shipping::paginate(10);
        return view("admin.shipping.index", compact("shippings"));
    }

    public function create()
    {
        return view('admin.shipping.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'method' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string|max:255',
        ]);

        Shipping::create($request->all());

        return redirect()->route('admin.shipping.index')->with('success', 'Méthode de livraison ajoutée.');
    }
    public function edit($id)
    {
        $shipping = Shipping::findOrFail($id);
        return view('admin.shipping.edit', compact('shipping'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'method' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string|max:255',
        ]);

        $shipping = Shipping::findOrFail($id);
        $shipping->update($request->only('method', 'price', 'description'));

        return redirect()->route('admin.shipping.index')->with('success', 'Shipping method updated.');
    }

    public function destroy($id)
    {
        $shipping = Shipping::findOrFail($id);
        $shipping->delete();

        return back()->with('success', 'Méthode supprimée.');
    }
    public function showCheckout()
    {
        $shippings = Shipping::all();
        return view('checkout', compact('shippings'));
    }
    // public function userIndex()
    // {
    //     $shippings = Shipping::all();
    //     return view("checkout.index", compact("shippings"));
    // }
}
